<?php
session_start();

// Jei vartotojas neprisijungęs, nukreipiame į index.html
if (empty($_SESSION['user_name'])) {
    header("Location: index.html");
    exit;
}

include "connect.php";

$ID = $_GET["ID"] ?? null;

$upload_dir = "uploads/";
$extensions = ['jpg','jpeg','bmp','png','tif','webp','avif'];
foreach ($extensions as $ext) {
    $file = $upload_dir . $ID . "." . $ext;
    if (file_exists($file)) {
        unlink($file);
    }
}
?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prekės šalinimas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="text-center">
        <?php
        if ($ID !== null) {
            $sql = "DELETE FROM parduotuve WHERE ID=$ID";
            $res = mysqli_query($conn, $sql);

            if ($res) {
                echo '<div class="alert alert-success" role="alert">';
                echo "Prekė su ID <strong>$ID</strong> sėkmingai panaikinta.";
                echo '</div>';
            } else {
                echo '<div class="alert alert-danger" role="alert">';
                echo "Prekės su ID <strong>$ID</strong> nepavyko panaikinti.";
                echo '</div>';
            }
        } else {
            echo '<div class="alert alert-warning" role="alert">';
            echo "ID nepasirinktas.";
            echo '</div>';
        }
        ?>
        <a href="list.php" class="btn btn-primary mt-3">Grįžti į prekių sąrašą</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
