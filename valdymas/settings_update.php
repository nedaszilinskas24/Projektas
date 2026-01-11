<?php
session_start();
if (empty($_SESSION['user_name'])) {
    header("Location: index.html");
    exit;
}
include "connect.php";
if (!empty($_POST['settings'])) {
    foreach ($_POST['settings'] as $id => $value) {
        $stmt = mysqli_prepare($conn, "UPDATE settings SET reiksme=? WHERE ID=?");
        mysqli_stmt_bind_param($stmt, "si", $value, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

header("Location: settings_edit.php?success=1");
exit;
