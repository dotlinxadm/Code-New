<?php
$host = "localhost";
$username = "root";
$password = "";
$db_name = "moviebazaar";
$conn = mysqli_connect($host, $username, $password, $db_name);

$tables_query = mysqli_query($conn, "SHOW TABLES");
while ($table_row = mysqli_fetch_row($tables_query)) {
    $table = $table_row[0];
    $columns_query = mysqli_query($conn, "SHOW COLUMNS FROM $table");
    while ($column_row = mysqli_fetch_assoc($columns_query)) {
        $column = $column_row['Field'];
        $search_query = mysqli_query($conn, "SELECT count(*) FROM $table WHERE `$column` LIKE '%my %'");
        $count = mysqli_fetch_row($search_query)[0];
        if ($count > 0) {
            echo "Found $count matches in $table.$column\n";
            $data_query = mysqli_query($conn, "SELECT `$column` FROM $table WHERE `$column` LIKE '%my %' LIMIT 5");
            while ($data_row = mysqli_fetch_row($data_query)) {
                echo "  Sample: $data_row[0]\n";
            }
        }
    }
}
