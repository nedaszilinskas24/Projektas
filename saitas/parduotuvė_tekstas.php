<?php
include 'connect.php';

// tekstai iš book lentelės
$sql = "SELECT kintamasis, tekstas FROM book WHERE puslapis='visi' OR puslapis='parduotuvė'";
$result = $conn->query($sql);

$content = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $content[$row['kintamasis']] = $row['tekstas'];
    }
}

$sql3 = "SELECT raktas, reiksme FROM settings";
$result3 = $conn->query($sql3);

if ($result3 && $result3->num_rows > 0) {
    while ($row = $result3->fetch_assoc()) {
        $content[$row['raktas']] = $row['reiksme'];
    }
}

// Prekės iš parduotuve lentelės
$sql2 = "SELECT * FROM parduotuve";
$result2 = $conn->query($sql2);

$prekes_html = '';
if ($result2 && $result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {

        $imgPath = '/CMS/valdymas/uploads/no-image.webp';

$extensions = ['jpg','jpeg','png','webp','bmp','avif'];

foreach ($extensions as $ext) {
    $serverFile = $_SERVER['DOCUMENT_ROOT'] . '/CMS/valdymas/uploads/' . $row['ID'] . '.' . $ext;
    if (file_exists($serverFile)) {
        $imgPath = '/CMS/valdymas/uploads/' . $row['ID'] . '.' . $ext;
        break;
    }
}

        $prekes_html .= '
<div class="col-md-4">
	<div class="card h-100">
		<img src="'.$imgPath.'" class="card-img-top"
			style="max-height:180px; width:100%; object-fit:contain; padding:20px; object-position:center; margin-top:10px;"
			alt="">
				<div class="card-body text-center">
					<h5 class="card-title">'.$row['pavadinimas'].'</h5>
					<p class="card-text">'.$row['aprasas'].'</p>
					<p class="fw-bold">'.$content['valiuta'].$row['kaina'].'</p>
					<a href="#" class="btn btn-primary">'.$content['mygtukai'].'</a>
</div>
</div>
</div>';
    }
} else {
    $prekes_html = '<p class="text-center">Prekių nėra</p>';
}


$conn->close();

// Nuskaitome HTML sablona
$template = file_get_contents('parduotuvė.html');

// pakeiciame zimes duomenimis iš book lenteles
foreach ($content as $key => $value) {
    $template = str_replace('{{'.$key.'}}', $value, $template);
}

// iterpiame prekes vietoje {{prekes}}
$template = str_replace('{{prekes}}', $prekes_html, $template);

// atvaizduojame rezultata
echo $template;
?>
