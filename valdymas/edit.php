<?php
session_start();

// Jei vartotojas neprisijungęs, nukreipiame į index.html
if (empty($_SESSION['user_name'])) {
    header("Location: index.html");
    exit;
}
include "connect.php";

$ID=$_GET["ID"];
$sql="SELECT * FROM parduotuve where ID=$ID";
$res=mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redaguoti prekę</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">

    <div class="text-center mb-4">
        <a href="list.php" class="btn btn-secondary">Grįžti į sąrašą</a>
    </div>

    <?php
    if ($res && mysqli_num_rows($res) > 0) {
        while ($newArray=mysqli_fetch_array($res, MYSQLI_ASSOC)){
            $ID=$newArray['ID'];
            $pavadinimas=$newArray['pavadinimas'];
            $aprasas=$newArray['aprasas'];
            $kaina=$newArray['kaina'];
    ?>

    <form method="POST" enctype="multipart/form-data" action="update.php" class="mx-auto" style="max-width:600px;">
        <input type="hidden" name="ID" value="<?php echo $ID; ?>">

        <div class="mb-3">
            <label for="pavadinimas" class="form-label">Prekės pavadinimas</label>
            <input type="text" class="form-control" id="pavadinimas" name="pavadinimas" value="<?php echo $pavadinimas; ?>">
        </div>

        <div class="mb-3">
            <label for="aprasas" class="form-label">Aprašas</label>
            <input type="text" class="form-control" id="aprasas" name="aprasas" value="<?php echo $aprasas; ?>">
        </div>

        <div class="mb-3">
            <label for="kaina" class="form-label">Kaina</label>
            <input type="number" min="0" step="0.01" class="form-control" id="kaina" name="kaina" value="<?php echo $kaina; ?>">
        </div>

        <div class="mb-3">
            <label for="uploaded_file" class="form-label">Nuotrauka</label>
            <input type="file" class="form-control" id="uploaded_file" name="uploaded_file">
        </div>

        <div class="d-flex gap-2 justify-content-center">
            <input type="submit" class="btn btn-primary" value="pateikti">
            <input type="reset" class="btn btn-secondary" value="ištrinti">
        </div>
    </form>

    <?php
        }
    } else {
        echo '<div class="alert alert-warning text-center">No row</div>';
    }
    ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
