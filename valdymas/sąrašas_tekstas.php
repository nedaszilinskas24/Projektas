<?php
session_start();
if (empty($_SESSION['user_name'])) {
    header("Location: index.html");
    exit;
}
include 'connect.php';

$data = [
    'title' => 'žinutės iš  DB',
    'subtitle' => 'Čia matomos visos gautos žinutės.',
	'subtitle2' => 'Eiti į parinktis'
	];


// Nuskaityti visas žinutes iš 'forma' lentelės
$result = $conn->query("SELECT id, vardas, el_pastas, tema, zinute FROM forma ORDER BY id DESC");
//pagal ID žinutės bus rodomos nuo aukščiausio (naujausio) iki mažiausio (seniausio)

$table_rows = "";
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $table_rows .= "<tr> 
		<td> {$row['id']} </td>
        <td> {$row['vardas']} </td>
		<td> {$row['el_pastas']} </td>
        <td> {$row['tema']} </td>
        <td> {$row['zinute']} </td>
        </tr>";
    }
} else {
    $table_rows = "<tr><td colspan='5' class='text-center'>Žinučių nėra</td></tr>";
}

$template = file_get_contents('sąrašas.html');

$template = str_replace("{{table_rows}}", $table_rows, $template);

foreach ($data as $key => $value) {
    $template = str_replace("{{" . $key . "}}", $value, $template);
}

// Išvesti HTML
echo $template;
?>