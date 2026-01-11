<?php

include 'connect.php';

// SQL uzklausa
$sql = "SELECT kintamasis, tekstas FROM book WHERE puslapis= 'visi' OR puslapis= 'pagrindinis'";
$result = $conn->query($sql);

$content = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $content[$row['kintamasis']] = $row['tekstas'];
    }
}

$sql2 = "SELECT raktas, reiksme FROM settings";
$result2 = $conn->query($sql2);

if ($result2 && $result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        $content[$row['raktas']] = $row['reiksme'];
    }
}

$conn->close();

// Nuskaitome HTML sablona
$template = file_get_contents('pagrindinis.html');

// Pakeiciame zimes duomenimis iš DB
foreach ($content as $key => $value) {
    $template = str_replace("{{".$key."}}", $value, $template);
}

// Atvaizduojame rezultata
echo $template;
?>