<?php

include 'config.php';

// Sukuriame prisijungima prie duomenu bazes
$conn = new mysqli($servername, $username, $password, $dbname);

// Patikriname, ar prisijungimas sekmingas
if ($conn->connect_error) {
    die("Prisijungti nepavyko: " . $conn->connect_error);
}

?>