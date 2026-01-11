<?php
session_start();
include "connect.php";

$vardas_p = $_POST["prisijungimo_vardas"];
$slaptazodis_p = $_POST["ivestas_slaptazodis"];

$sql = "SELECT * FROM users WHERE vardas = '".$vardas_p."'";
$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) == 0) {
    $message = "Tokio vartotojo nėra";
} else {
    $row = mysqli_fetch_assoc($res);

    if (password_verify($slaptazodis_p, $row["slaptazodis"])) {
        $_SESSION['user_name'] = $row['vardas'];
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Blogas slaptažodis.";
    }
}
?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Prisijungimo rezultatas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="col-md-5">

        <div class="card shadow-sm">
            <div class="card-body text-center">

                <h4 class="mb-3">Prisijungimas</h4>

                <div class="alert alert-danger">
                    <?php print($message); ?>
                </div>

                <a href="index.html" class="btn btn-primary">
                    Grįžti į prisijungimą
                </a>

            </div>
        </div>

    </div>
</div>

</body>
</html>