<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for all database work. Of course
    | you may use many connections at once using the Database library.
    |
    */

    'default' => env('DB_CONNECTION', 'mysql'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Here are each of the database connections setup for your application.
    | Of course, examples of configuring each database platform that is
    | supported by Laravel is shown below to make development simple.
    |
    |
    | All database work in Laravel is done through the PHP PDO facilities
    | so make sure you have the driver for your particular database of
    | choice installed on your machine before you begin development.
    |
    */

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DATABASE_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ],

        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3336'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
                PDO::ATTR_EMULATE_PREPARES => true,
            ]) : [],
        ],
        'oracle_radio' => [
            'driver' => 'oracle',
            'host' => env('DB_HOST2', '123.200.18.206'),
            'port' => env('DB_PORT2', '1522'),
            'database' => env('DB_DATABASE3', 'orcl2'),
            'username' => env('DB_USERNAME3', 'ops$comm'),
            'password' => env('DB_PASSWORD3', 'comm'),
            'unix_socket' => env('DB_SOCKET3', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],
        'oracle' => [
            'driver' => 'oracle',
            'host' => env('DB_HOST24', '123.200.11.74'),
            'port' => env('DB_PORT24', '1522'),
            'database' => env('DB_DATABASE24', 'orcl2'),
            'username' => env('DB_USERNAME24', 'ops$comm'),
            'password' => env('DB_PASSWORD24', 'comm'),
            'unix_socket' => env('DB_SOCKET24', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],
        'biostar' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST1', '123.200.11.74'),
            'port' => env('DB_PORT1', '8001'),
            'database' => env('DB_DATABASE2', 'biostar_tna'),
            'username' => env('DB_USERNAME2', 'dev'),
            'password' => env('DB_PASSWORD2', 'mBm@001$'),
            'unix_socket' => env('DB_SOCKET2', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],
        'hoface' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST13', '27.147.142.2'),
            'port' => env('DB_PORT13', '6306'),
            'database' => env('DB_DATABASE13', 'biotime'),
            'username' => env('DB_USERNAME13', 'attendance'),
            'password' => env('DB_PASSWORD13', 'M@bm123456'),
            'unix_socket' => env('DB_SOCKET13', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],
        'cewface' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST14', '27.147.146.67'),
            'port' => env('DB_PORT14', '6306'),
            'database' => env('DB_DATABASE14', 'biotime'),
            'username' => env('DB_USERNAME14', 'attendance'),
            'password' => env('DB_PASSWORD14', 'M@bm1983'),
            'unix_socket' => env('DB_SOCKET14', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],
        'mbmface' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST15', '123.200.11.74'),
            'port' => env('DB_PORT15', '6306'),
            'database' => env('DB_DATABASE15', 'biotime'),
            'username' => env('DB_USERNAME15', 'attendance'),
            'password' => env('DB_PASSWORD15', 'M@bm1983'),
            'unix_socket' => env('DB_SOCKET15', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],
        'mbmline' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST15', '123.200.11.74'),
            'port' => env('DB_PORT15', '3300'),
            'database' => env('DB_DATABASE15', 'biotime'),
            'username' => env('DB_USERNAME15', 'attendance'),
            'password' => env('DB_PASSWORD15', 'M@bm1983'),
            'unix_socket' => env('DB_SOCKET15', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],
        'ceilline' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST16', '27.147.146.69'),
            'port' => env('DB_PORT16', '6505'),
            'database' => env('DB_DATABASE16', 'biotime'),
            'username' => env('DB_USERNAME16', 'attendance'),
            'password' => env('DB_PASSWORD16', 'mBm@2006##'),
            'unix_socket' => env('DB_SOCKET16', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => false,
            'engine' => null,
        ],
        'mysql_store' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SECOND', '10.135.50.27'),
            'port' => env('DB_PORT_SECOND', '3336'),
            'database' => env('DB_DATABASE_SECOND', 'mbm_store'),
            'username' => env('DB_USERNAME_SECOND', 'dbadmin'),
            'password' => env('DB_PASSWORD_SECOND', '6QjYxHk4mkDpFngKmV'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
                PDO::ATTR_EMULATE_PREPARES => true,
            ]) : [],
        ],
        // PMS DB Connection
        'pms' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PMS', '10.135.50.27'),
            'port' => env('DB_PORT_PMS', '3336'),
            'database' => env('DB_DATABASE_PMS', 'pms'),
            'username' => env('DB_USERNAME_PMS', 'dbadmin'),
            'password' => env('DB_PASSWORD_PMS', '6QjYxHk4mkDpFngKmV'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
                PDO::ATTR_EMULATE_PREPARES => true,
            ]) : [],
        ],
        'mysql_commercial' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST10', '10.135.50.27'),
            'port' => env('DB_PORT10', '3336'),
            //  'host' => env('DB_HOST10', '172.16.101.72'),
            //  'port' => env('DB_PORT10', '3306'),

            'database' => env('DB_DATABASE10', 'mbmcomm'),
            'username' => env('DB_USERNAME10', 'dbadmin'),
            'password' => env('DB_PASSWORD10', '6QjYxHk4mkDpFngKmV'),
            //  'username' => env('DB_USERNAME10', 'root'),
            //  'password' => env('DB_PASSWORD10', 'Mbm_12345'),
            'unix_socket' => env('DB_SOCKET10', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
        ],
        'mysql_store_inventory' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST11', '10.135.50.27'),
            'port' => env('DB_PORT11', '3336'),
            // 'host' => env('DB_HOST11', '172.16.101.72'),
            // 'port' => env('DB_PORT11', '3306'),
            'database' => env('DB_DATABASE11', 'mbm_store_inventory'),
            'username' => env('DB_USERNAME11', 'dbadmin'),
            'password' => env('DB_PASSWORD11', '6QjYxHk4mkDpFngKmV'),
            // 'username' => env('DB_USERNAME11', 'root'),
            // 'password' => env('DB_PASSWORD11', 'Mbm_12345'),
            'unix_socket' => env('DB_SOCKET11', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
        ],
        'mysql_transport' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST11', '10.135.50.27'),
            'port' => env('DB_PORT11', '3336'),
            // 'host' => env('DB_HOST11', '172.16.101.72'),
            // 'port' => env('DB_PORT11', '3306'),
            'database' => env('DB_DATABASE11', 'mbm_transport'),
            'username' => env('DB_USERNAME11', 'dbadmin'),
            'password' => env('DB_PASSWORD11', '6QjYxHk4mkDpFngKmV'),
            // 'username' => env('DB_USERNAME11', 'root'),
            // 'password' => env('DB_PASSWORD11', 'Mbm_12345'),
            'unix_socket' => env('DB_SOCKET11', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
        ],
        'mysql_history' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST11', '10.135.50.27'),
            'port' => env('DB_PORT11', '3336'),
            // 'host' => env('DB_HOST11', '172.16.101.72'),
            // 'port' => env('DB_PORT11', '3306'),
            'database' => env('DB_DATABASE11', 'history'),
            'username' => env('DB_USERNAME11', 'dbadmin'),
            'password' => env('DB_PASSWORD11', '6QjYxHk4mkDpFngKmV'),
            // 'username' => env('DB_USERNAME11', 'root'),
            // 'password' => env('DB_PASSWORD11', 'Mbm_12345'),
            'unix_socket' => env('DB_SOCKET11', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
        ],
        'mysql_os' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST12', '10.135.50.27'),
            'port' => env('DB_PORT12', '3336'),
            // 'host' => env('DB_HOST12', '172.16.101.72'),
            // 'port' => env('DB_PORT12', '3306'),
            'database' => env('DB_DATABASE12', 'mbm_os'),
            'username' => env('DB_USERNAME12', 'dbadmin'),
            'password' => env('DB_PASSWORD12', '6QjYxHk4mkDpFngKmV'),
            // 'username' => env('DB_USERNAME12', 'root'),
            // 'password' => env('DB_PASSWORD12', 'Mbm_12345'),
            'unix_socket' => env('DB_SOCKET12', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
        ],
        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'schema' => 'public',
            'sslmode' => 'prefer',
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],

        'hrm' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST9', '148.72.209.1'),
            'port' => env('DB_PORT9', '3336'),
            'database' => env('DB_DATABASE9', 'suadmin_erp'),
            'username' => env('DB_USERNAME9', 'suadmin_erpdb'),
            'password' => env('DB_PASSWORD9', 'H7w@3R6!c0NtR0l'),
            'unix_socket' => env('DB_SOCKET9', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run in the database.
    |
    */

    'migrations' => 'migrations',

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as APC or Memcached. Laravel makes it easy to dig right in.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD', null),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD', null),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
        ],

    ],

];
