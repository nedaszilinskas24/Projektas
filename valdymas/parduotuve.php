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
    <title>Forma su nuotraukos įkėlimu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h1 class="text-center mb-4">Įrašykite prekės duomenis</h1>
    <p class="text-center mb-4">Įrašykite prekės duomenis ir įkelkite nuotrauką</p>
<a href="dashboard.php" class="btn btn-secondary mb-3">Eiti į parinktis</a>

    <form enctype="multipart/form-data" action="insert.php" method="POST" class="needs-validation" novalidate>
        <div class="mb-3">
            <label for="pavadinimas" class="form-label">Prekės pavadinimas</label>
            <input type="text" name="pavadinimas" id="pavadinimas" class="form-control" required>
            <div class="invalid-feedback">
                Prašome įvesti prekės pavadinimą.
            </div>
        </div>

        <div class="mb-3">
            <label for="aprasas" class="form-label">Prekės aprašas</label>
            <input type="text" name="aprasas" id="aprasas" class="form-control" required>
            <div class="invalid-feedback">
                Prašome įvesti prekės aprašą.
            </div>
        </div>

        <div class="mb-3">
            <label for="kaina" class="form-label">Prekės kaina</label>
            <input type="number" min="0" step="0.01" name="kaina" id="kaina" class="form-control" required>
            <div class="invalid-feedback">
                Prašome įvesti tinkamą kainą.
            </div>
        </div>

        <div class="mb-3">
            <label for="uploaded_file" class="form-label">Įkelkite savo nuotrauką</label>
            <input type="file" name="uploaded_file" id="uploaded_file" class="form-control" required>
            <div class="invalid-feedback">
                Prašome pasirinkti nuotrauką.
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Pateikti</button>
            <button type="reset" class="btn btn-secondary">Ištrinti</button>
            <a href="list.php" class="btn btn-link">Sąrašas</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Bootstrap form validation
(function () {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})();
</script>
</body>
</html>
