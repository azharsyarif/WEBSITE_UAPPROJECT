<?php

class Database {
    public static function connect() {
        $conn = pg_connect("
            host=localhost
            port=5432
            dbname=pfb_pr
            user=postgres
            password=220202
        ");

        if (!$conn) {
            throw new Exception("Database connection failed");
        }

        return $conn;
    }
}
