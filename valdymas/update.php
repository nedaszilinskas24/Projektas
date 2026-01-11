<?php
session_start();

if (empty($_SESSION['user_name'])) {
    header("Location: index.html");
    exit;
}

include "connect.php";

echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">';

$ID = $_POST["ID"];
$pavadinimas = $_POST['pavadinimas'];
$aprasas = $_POST['aprasas'];
$kaina = $_POST['kaina'];

$sql = "UPDATE parduotuve 
        SET pavadinimas='$pavadinimas', aprasas='$aprasas', kaina='$kaina' 
        WHERE ID=$ID";

$res = mysqli_query($conn, $sql);

// Nuotraukos įkėlimas
if (!empty($_FILES["uploaded_file"]["name"])) {

    $upload_dir = "uploads/";
    $ext = strtolower(pathinfo($_FILES["uploaded_file"]["name"], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','bmp','png','tif','webp','avif'];

    if (in_array($ext, $allowed)) {
        foreach ($allowed as $oldExt) {
            $oldFile = $upload_dir . $ID . "." . $oldExt;
            if (file_exists($oldFile)) {
                unlink($oldFile);
            }
        }

        $newName = $ID . "." . $ext;
        move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], $upload_dir . $newName);

    } else {
        echo '
        <div class="container mt-5">
            <div class="alert alert-danger">
                Netinkamas failo formatas.
                <div class="mt-3">
                    <a href="list.php" class="btn btn-secondary">Grįžti į sąrašą</a>
                </div>
            </div>
        </div>';
        exit;
    }
}

// Rezultato žinutė
if ($res) {
    echo '
    <div class="container mt-5">
        <div class="alert alert-success">
            Duomenys sėkmingai atnaujinti.
            <div class="mt-3">
                <a href="list.php" class="btn btn-primary">Grįžti į sąrašą</a>
            </div>
        </div>
    </div>';
} else {
    echo '
    <div class="container mt-5">
        <div class="alert alert-danger">
            Įvyko klaida atnaujinant duomenis.
            <div class="mt-3">
                <a href="list.php" class="btn btn-secondary">Grįžti į sąrašą</a>
            </div>
        </div>
    </div>';
}
?>