<?php
session_start();
// Jei vartotojas neprisijungęs, nukreipiame į index.html
if (empty($_SESSION['user_name'])) {
    header("Location: index.html");
    exit;
}
include "connect.php";

$pavadinimas = $_POST["pavadinimas"];
$aprasas = $_POST["aprasas"];
$kaina = $_POST["kaina"];

$sql = "INSERT INTO parduotuve (pavadinimas, aprasas, kaina) VALUES ('$pavadinimas', '$aprasas', '$kaina')";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prekės įkėlimas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="text-center">
        <?php
        if ($res) {
            $ID = mysqli_insert_id($conn);

            if (!empty($_FILES["uploaded_file"]["name"])) {
                $upload_dir = "uploads/";
                $ext = strtolower(pathinfo($_FILES["uploaded_file"]["name"], PATHINFO_EXTENSION));

                $allowed_ext = ['jpg','jpeg','bmp','png','tif','webp','avif'];

                if (in_array($ext, $allowed_ext)) {
                    $newName = $ID . "." . $ext;
                    $path = $upload_dir . $newName;
                    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], $path);

                    echo '<div class="alert alert-success" role="alert">';
                    echo "Prekė sėkmingai išsaugota!";
                    echo '</div>';
                } else {
                    echo '<div class="alert alert-warning" role="alert">';
                    echo "Failo formatas netinkamas!";
                    echo '</div>';
                }
            } else {
                echo '<div class="alert alert-danger" role="alert">';
                echo "Failo klaida! Nuotrauka neįkelta.";
                echo '</div>';
            }
        } else {
            echo '<div class="alert alert-danger" role="alert">';
            echo "Prekės įrašyti nepavyko!";
            echo '</div>';
        }
        ?>
        <a href="list.php" class="btn btn-primary mt-3">Grįžti į sąrašą</a>
        <a href="parduotuve.php" class="btn btn-secondary mt-3 ms-2">Įkelti dar vieną prekę</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
