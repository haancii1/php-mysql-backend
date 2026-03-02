<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "php_mysql_backend";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Konekcija nije uspjela: " . $conn->connect_error);
}
?>