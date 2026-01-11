<?php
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
    <title>Administratoriaus panelė</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .admin-btn {
            min-height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-4">
        <h1>Sveiki, <?php echo ($_SESSION['user_name']); ?>!</h1>
        <p class="lead">Pasirinkite veiksmą:</p>
    </div>

    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <a href="settings_edit.php" class="btn btn-primary w-100 admin-btn">Pagrindinių parametrų redagavimas</a>
        </div>
        <div class="col-md-4">
            <a href="parduotuve.php" class="btn btn-success w-100 admin-btn">Parduotuvės prekių redagavimas</a>
        </div>
        <div class="col-md-4">
            <a href="sąrašas_tekstas.php" class="btn btn-warning w-100 admin-btn">Naudotojų formos žinutės</a>
        </div>
		<div class="col-md-4">
            <a href="register.html" class="btn btn-secondary w-100 admin-btn">CMS naudotojo paskyros kūrimas</a>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="logout.php" class="btn btn-danger btn-lg">Atsijungti</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
