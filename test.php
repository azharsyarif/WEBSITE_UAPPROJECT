<?php
$conn = pg_connect("host=localhost port=5432 dbname=pfb_pr user=postgres password=");
if ($conn) {
    echo "PGSQL CONNECTED";
} else {
    echo "FAILED";
}
