<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class CoreWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createCafe(int $vendorId): string
    {
        $cafeId = (string) Str::uuid();

        DB::table('cafe')->insert([
            'id'         => $cafeId,
            'vendor_id'  => $vendorId,
            'nama'       => 'Cafe Test',
            'status'     => 'approved',
            'is_open'    => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $cafeId;
    }

    private function createMenu(string $cafeId, float $harga = 50000, string $status = 'tersedia'): string
    {
        $menuId = (string) Str::uuid();

        DB::table('menu')->insert([
            'id'         => $menuId,
            'cafe_id'    => $cafeId,
            'nama_menu'  => 'Latte Test',
            'kategori'   => 'kopi',
            'harga'      => $harga,
            'status'     => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $menuId;
    }

    public function test_login_records_activity_without_class_resolution_error(): void
    {
        $user = User::factory()->create([
            'role'     => 'user',
            'status'   => 'active',
            'password' => Hash::make('Password1'),
        ]);

        $response = $this->post(route('login.post'), [
            'email'    => strtoupper($user->email),
            'password' => 'Password1',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action'  => 'login',
        ]);
    }

    public function test_checkout_rebuilds_cart_with_current_database_price_and_name(): void
    {
        $vendor = User::factory()->create(['role' => 'vendor', 'status' => 'active']);
        $customer = User::factory()->create(['role' => 'user', 'status' => 'active']);
        $cafeId = $this->createCafe($vendor->id);
        $menuId = $this->createMenu($cafeId, 30000);

        $response = $this->actingAs($customer)->withSession([
            "cart.{$cafeId}" => [
                $menuId => [
                    'menu_id'   => $menuId,
                    'nama_menu' => 'Nama Lama',
                    'harga'     => 1,
                    'jumlah'    => 2,
                ],
            ],
        ])->get(route('cart.checkout', ['cafe_id' => $cafeId]));

        $response->assertOk()
            ->assertSee('Latte Test')
            ->assertSee('Rp 60.000')
            ->assertDontSee('Nama Lama');
    }

    public function test_checkout_applies_voucher_and_records_usage(): void
    {
        $vendor = User::factory()->create(['role' => 'vendor', 'status' => 'active']);
        $customer = User::factory()->create(['role' => 'user', 'status' => 'active']);
        $cafeId = $this->createCafe($vendor->id);
        $menuId = $this->createMenu($cafeId, 50000);
        $voucher = Voucher::create([
            'kode'          => 'TEST10',
            'nama'          => 'Diskon Test',
            'tipe'          => 'persen',
            'nilai'         => 10,
            'min_transaksi' => 0,
            'max_diskon'    => null,
            'kuota'         => 10,
            'terpakai'      => 0,
            'is_active'     => true,
        ]);

        $response = $this->actingAs($customer)->withSession([
            "cart.{$cafeId}" => [
                $menuId => [
                    'menu_id'   => $menuId,
                    'nama_menu' => 'Latte Test',
                    'harga'     => 50000,
                    'jumlah'    => 1,
                ],
            ],
        ])->post(route('order.store'), [
            'cafe_id'            => $cafeId,
            'channel_pembayaran' => 'cash',
            'voucher_id'         => $voucher->id,
        ]);

        $response->assertRedirect();
        $transaction = DB::table('transaksi')->where('cust_id', $customer->id)->first();

        $this->assertNotNull($transaction);
        $this->assertSame($voucher->id, $transaction->voucher_id);
        $this->assertSame(45000.0, (float) $transaction->total_harga);
        $this->assertSame(5000.0, (float) $transaction->diskon);
        $this->assertDatabaseHas('voucher_usage', [
            'voucher_id'   => $voucher->id,
            'user_id'      => $customer->id,
            'transaksi_id' => $transaction->id,
        ]);
        $this->assertSame(1, (int) DB::table('vouchers')->where('id', $voucher->id)->value('terpakai'));
    }

    public function test_employee_can_open_order_detail_without_missing_users_phone_column(): void
    {
        $vendor = User::factory()->create(['role' => 'vendor', 'status' => 'active']);
        $employee = User::factory()->create(['role' => 'karyawan', 'status' => 'active']);
        $customer = User::factory()->create(['role' => 'user', 'status' => 'active']);
        $cafeId = $this->createCafe($vendor->id);
        $menuId = $this->createMenu($cafeId);
        $transactionId = (string) Str::uuid();

        $employee->update(['cafe_id' => $cafeId]);
        DB::table('transaksi')->insert([
            'id'                 => $transactionId,
            'order_code'         => 'TT01',
            'cafe_id'            => $cafeId,
            'cust_id'            => $customer->id,
            'channel_pembayaran' => 'cash',
            'tgl'                => now(),
            'status'             => 'Masuk',
            'total_harga'        => 50000,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);
        DB::table('transaksi_detail')->insert([
            'transaksi_id'         => $transactionId,
            'menu_id'              => $menuId,
            'jumlah'               => 1,
            'harga_saat_transaksi' => 50000,
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);

        $this->actingAs($employee)
            ->get(route('karyawan.pesanan.detail', $transactionId))
            ->assertOk()
            ->assertSee('TT01');
    }

    public function test_cash_order_cannot_be_marked_paid_by_qris_endpoint(): void
    {
        $vendor = User::factory()->create(['role' => 'vendor', 'status' => 'active']);
        $customer = User::factory()->create(['role' => 'user', 'status' => 'active']);
        $cafeId = $this->createCafe($vendor->id);
        $transactionId = (string) Str::uuid();

        DB::table('transaksi')->insert([
            'id'                 => $transactionId,
            'order_code'         => 'TT02',
            'cafe_id'            => $cafeId,
            'cust_id'            => $customer->id,
            'channel_pembayaran' => 'cash',
            'tgl'                => now(),
            'status'             => 'Masuk',
            'total_harga'        => 10000,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        $this->actingAs($customer)
            ->post(route('order.scan-qr', $transactionId))
            ->assertStatus(422);

        $this->assertDatabaseHas('transaksi', [
            'id'     => $transactionId,
            'status' => 'Masuk',
        ]);
    }

    public function test_qris_scan_updates_status_and_notifies_customer(): void
    {
        $vendor = User::factory()->create(['role' => 'vendor', 'status' => 'active']);
        $customer = User::factory()->create(['role' => 'user', 'status' => 'active']);
        $cafeId = $this->createCafe($vendor->id);
        $transactionId = (string) Str::uuid();

        DB::table('transaksi')->insert([
            'id'                 => $transactionId,
            'order_code'         => 'TT03',
            'cafe_id'            => $cafeId,
            'cust_id'            => $customer->id,
            'channel_pembayaran' => 'qris',
            'tgl'                => now(),
            'status'             => 'Masuk',
            'total_harga'        => 10000,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        $this->actingAs($customer)
            ->post(route('order.scan-qr', $transactionId))
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('transaksi', [
            'id'     => $transactionId,
            'status' => 'Dibayar',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $customer->id,
            'tipe'    => 'pesanan',
        ]);
    }

    public function test_booking_creates_activity_log_and_pending_notification(): void
    {
        $vendor = User::factory()->create(['role' => 'vendor', 'status' => 'active']);
        $customer = User::factory()->create(['role' => 'user', 'status' => 'active']);
        $cafeId = $this->createCafe($vendor->id);
        $tableId = (string) Str::uuid();

        DB::table('cafe_table')->insert([
            'id'         => $tableId,
            'cafe_id'    => $cafeId,
            'no_table'   => 'T1',
            'max_person' => 4,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($customer)
            ->post(route('booking.store', $cafeId), [
                'nama'       => $customer->name,
                'email'      => $customer->email,
                'no_telp'    => '08123456789',
                'tgl'        => now()->addDay()->format('Y-m-d H:i:s'),
                'num_person' => 2,
                'table_id'   => $tableId,
                'catatan'    => 'Meeting test',
            ])
            ->assertRedirect();

        $booking = DB::table('booking')->where('cust_id', $customer->id)->first();
        $this->assertNotNull($booking);
        $this->assertSame('pending', $booking->status);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $customer->id,
            'action'  => 'create_booking',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $customer->id,
            'tipe'    => 'booking',
        ]);
    }

    public function test_admin_can_edit_voucher_without_changing_usage_counter(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $voucher = Voucher::create([
            'kode'       => 'OLD20',
            'nama'       => 'Voucher Lama',
            'tipe'       => 'nominal',
            'nilai'      => 20000,
            'kuota'      => 10,
            'terpakai'   => 3,
            'is_active'  => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.vouchers.index', ['edit' => $voucher->id]))
            ->assertOk()
            ->assertSee('Edit Voucher')
            ->assertSee('Simpan Perubahan');

        $this->actingAs($admin)
            ->put(route('admin.vouchers.update', $voucher->id), [
                'kode'          => 'new15',
                'nama'          => 'Voucher Baru',
                'tipe'          => 'persen',
                'nilai'         => 15,
                'min_transaksi' => 50000,
                'max_diskon'    => 10000,
                'kuota'         => 20,
                'is_active'     => 1,
            ])
            ->assertRedirect(route('admin.vouchers.index'));

        $this->assertDatabaseHas('vouchers', [
            'id'       => $voucher->id,
            'kode'     => 'NEW15',
            'nama'     => 'Voucher Baru',
            'terpakai' => 3,
        ]);
    }

    public function test_suspended_account_is_logged_out_before_accessing_authenticated_routes(): void
    {
        $user = User::factory()->create([
            'role'   => 'user',
            'status' => 'suspended',
        ]);

        $this->actingAs($user)
            ->get(route('profil.index'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_qris_status_endpoint_requires_authentication(): void
    {
        $this->get('/api/transaksi/' . Str::uuid() . '/status')
            ->assertUnauthorized();
    }
}
