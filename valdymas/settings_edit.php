<?php
session_start();
if (empty($_SESSION['user_name'])) {
    header("Location: index.html");
    exit;
}
include "connect.php";

$res = mysqli_query($conn, "SELECT ID, raktas, reiksme FROM settings ORDER BY ID");
$settings = [];
while ($row = mysqli_fetch_assoc($res)) {
    $settings[$row['ID']] = $row;
}
?>

<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Redaguoti parametrus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        textarea {
            resize: none;
            overflow: hidden;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <h2 class="text-center mb-4">Parametrų redagavimas</h2>

    <form method="POST" action="settings_update.php" class="mx-auto" style="max-width:600px;">
	<a href="dashboard.php" class="btn btn-secondary mb-3">Eiti į parinktis</a>
        <?php foreach ($settings as $row): ?>
            <div class="mb-3">
                <label class="form-label"><?php echo $row['raktas']; ?></label>
                <textarea class="form-control auto-grow" name="settings[<?php echo $row['ID']; ?>]"><?php echo $row['reiksme']; ?></textarea>
            </div>
        <?php endforeach; ?>

        <div class="d-flex gap-2 justify-content-center">
            <input type="submit" class="btn btn-primary" value="Išsaugoti">
            <input type="reset" class="btn btn-secondary" value="Išvalyti">
        </div>
    </form>
</div>

<script>
    // Automatinis textarea aukščio prisitaikymas
    function autoGrowTextarea(el) {
        el.style.height = "5px";
        el.style.height = (el.scrollHeight) + "px";
    }

    document.querySelectorAll('textarea.auto-grow').forEach(function(textarea) {
        autoGrowTextarea(textarea); 
        textarea.addEventListener('input', function() {
            autoGrowTextarea(textarea);
        });
    });
</script>
</body>
</html>
