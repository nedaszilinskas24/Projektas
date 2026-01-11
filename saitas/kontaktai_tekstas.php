<?php
// DB prisijungimas
$mysqli = new mysqli("localhost", "root", "", "mt23");

// Formos apdorojimas
$form_message = ""
;
    $vardas = $_POST["vardas"]  ?? '';
    $el_pastas = $_POST["el_pastas"]  ?? '';
    $tema = $_POST["tema"]  ?? '';
    $zinute = $_POST["zinute"]  ?? '';
// su && (and) tikrina ar turi reikšmia, nes kitaip atidarius pūslapį ar jį perkrovus DB atsiranda tušti įrašai.
     if ($vardas && $el_pastas && $tema && $zinute) {
        $sql = "INSERT INTO forma (vardas, el_pastas, tema, zinute) VALUES ('$vardas','$el_pastas','$tema','$zinute')";
	
    if ($mysqli->query($sql)) {
        $form_message = "<div class='alert alert-success'>Žinutė išsaugota sėkmingai!</div>";
    } else {
        $form_message = "<div class='alert alert-danger'>Klaida: ".$mysqli->error."</div>";
    }
	}

// Nuskaitomas šablonas
$template = file_get_contents('kontaktai.html');

// Įdėti formos pranešimą
$template = str_replace("{{formos_zinute}}", $form_message, $template);

// Nuskaityti tekstus iš book lentelės
$result = $mysqli->query("SELECT kintamasis, tekstas FROM book WHERE puslapis='visi' OR puslapis='kontaktai'");
$content = [];
while($row = $result->fetch_assoc()) {
    $content[$row['kintamasis']] = $row['tekstas'];
}

$sql2 = "SELECT raktas, reiksme FROM settings";
$result2 = $mysqli->query($sql2);

if ($result2 && $result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        $content[$row['raktas']] = $row['reiksme'];
    }
}
//KONTAKTAI (tipas + reikšmė)
$kontaktai = [];

$kontaktai_result = $mysqli->query("
    SELECT raktas, reiksme 
    FROM settings 
    WHERE raktas LIKE 'kontipas%' OR raktas LIKE 'kontinf%'
");

while ($row = $kontaktai_result->fetch_assoc()) {
    $kontaktai[$row['raktas']] = $row['reiksme'];
}

$content['kontaktas1_tipas'] = $kontaktai['kontipas1'] ?? '';
$content['kontaktas1_reiksme'] = $kontaktai['kontinf1'] ?? '';

$content['kontaktas2_tipas'] = $kontaktai['kontipas2'] ?? '';
$content['kontaktas2_reiksme'] = $kontaktai['kontinf2'] ?? '';

$content['kontaktas3_tipas'] = $kontaktai['kontipas3'] ?? '';
$content['kontaktas3_reiksme'] = $kontaktai['kontinf3'] ?? '';

$content['kontaktas4_tipas'] = $kontaktai['kontipas4'] ?? '';
$content['kontaktas4_reiksme'] = $kontaktai['kontinf4'] ?? '';

// Pakeisti šablono kintamuosius
foreach($content as $key => $value) {
    $template = str_replace("{{".$key."}}", $value, $template);
}

// Išvesti HTML
echo $template;
?>