<?php
    function get_db_conn()
    {
        // Connect to Database
        $hostname = "localhost";
        $username = "ecpi_user";
        $password = "YOUR_DATABASE_PASSWORD";
        $dbname = "sdc310_wk4pa";
        return mysqli_connect($hostname, $username, $password, $dbname);
    }
?>