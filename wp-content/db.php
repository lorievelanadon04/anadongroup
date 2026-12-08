
<?php

class Aiven_SSL_WPDB extends wpdb {

    public function db_connect( $allow_bail = true ) {

        $this->is_mysql = true;

        mysqli_report( MYSQLI_REPORT_OFF );

        $this->dbh = mysqli_init();

        $host_data = $this->parse_db_host( $this->dbhost );

        if ( $host_data ) {
            list( $host, $port, $socket, $is_ipv6 ) = $host_data;
        } else {
            $host = $this->dbhost;
            $port = null;
            $socket = null;
        }

        mysqli_ssl_set(
            $this->dbh,
            null,
            null,
            ABSPATH . 'ca.pem',
            null,
            null
        );

        mysqli_real_connect(
            $this->dbh,
            $host,
            $this->dbuser,
            $this->dbpassword,
            null,
            $port,
            $socket,
            MYSQLI_CLIENT_SSL
        );

        if ( $this->dbh->connect_errno ) {
            $this->dbh = null;
        }

        if ( ! $this->dbh ) {
            if ( $allow_bail ) {
                wp_load_translations_early();
                $this->bail(
                    '<h1>Error connecting to Aiven MySQL using SSL.</h1>',
                    'db_connect_fail'
                );
            }

            return false;
        }

        if ( ! $this->has_connected ) {
            $this->init_charset();
        }

        $this->has_connected = true;
        $this->set_charset( $this->dbh );
        $this->ready = true;
        $this->set_sql_mode();
        $this->select( $this->dbname, $this->dbh );

        return true;
    }
}

global $wpdb;

$wpdb = new Aiven_SSL_WPDB(
    DB_USER,
    DB_PASSWORD,
    DB_NAME,
    DB_HOST
);
