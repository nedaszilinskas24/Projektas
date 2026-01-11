<?php
include "connect.php";
session_start();

// Jei vartotojas neprisijungęs, nukreipiame į index.html
if (empty($_SESSION['user_name'])) {
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parduotuvė</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <!-- Nuorodos viršuje -->
    <div class="mb-4 text-start">
        <a href="dashboard.php" class="btn btn-secondary">Eiti į parinktis</a>
        <a href="parduotuve.php" class="btn btn-primary ms-2">Pridėti naują</a>
    </div>

    <?php
    print ("<div class='row g-4'>");

    $sql="SELECT * FROM parduotuve";
    $res=mysqli_query($conn, $sql);

    if ($res) {
        $eil_skaicius=mysqli_num_rows($res);
        printf("<p>Rasti: %d prekės(-ių)</p>", $eil_skaicius);

        // Išvedimas
        while ($newArray=mysqli_fetch_array($res, MYSQLI_ASSOC)) {
            $ID = $newArray['ID'];
            $pavadinimas = $newArray['pavadinimas'];
            $aprasas = $newArray['aprasas'];
            $kaina = $newArray['kaina'];

            $imgPath = "";
            $extensions = ['jpg', 'jpeg', 'bmp', 'png', 'tif', 'webp', 'avif'];
            foreach ($extensions as $ext) {
                if (file_exists("uploads/$ID.$ext")) {
                    $imgPath = "uploads/$ID.$ext";
                    break;
                }
            }
            if ($imgPath == "") {
                $imgPath = "uploads/no-image.webp"; // jeigu nuotraukos nėra
            }

            // Bootstrap kortelė
            print('
            <div class="col-md-4">
                <div class="card h-100">
                    <img src="'.$imgPath.'" class="card-img-top" style="max-height:180px; width:100%; object-fit:contain; padding:20px; object-position:center;" alt="Nuotrauka">
                    <div class="card-body text-center">
                        <h5 class="card-title">'.$pavadinimas.'</h5>
                        <p class="card-text">'.$aprasas.'</p>
                        <p class="fw-bold">'.$kaina.' €</p>
                        <a href="remove.php?ID='.$ID.'" class="btn btn-danger me-2">Panaikinti</a>
                        <a href="edit.php?ID='.$ID.'" class="btn btn-warning">Pakeisti</a>
                    </div>
                </div>
            </div>
            ');
        }
    } else {
        printf("<p>No row</p>");
    }

    print("</div>"); // row
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
