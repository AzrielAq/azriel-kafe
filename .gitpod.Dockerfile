FROM gitpod/workspace-php:latest

USER root

# Install PHP extensions yang dibutuhkan Laravel
RUN apt-get update -qq && \
    DEBIAN_FRONTEND=noninteractive apt-get install -yq \
        php-mbstring php-xml php-curl php-zip php-sqlite3 php-gd php-bcmath php-intl unzip && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

USER gitpod
