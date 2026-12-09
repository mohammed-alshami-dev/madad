#!/usr/bin/env bash
# Runs once when the MySQL container is first created: makes the database the tests use.
mysql --user=root --password="$MYSQL_ROOT_PASSWORD" <<-EOSQL
    CREATE DATABASE IF NOT EXISTS madad_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    GRANT ALL PRIVILEGES ON \`madad_test%\`.* TO '$MYSQL_USER'@'%';
EOSQL
