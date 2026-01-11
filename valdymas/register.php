<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<?php
session_start();

// Jei vartotojas neprisijungęs, nukreipiame į index.html
if (empty($_SESSION['user_name'])) {
    header("Location: index.html");
    exit;
}

include "connect.php";

	$vardas=$_POST["vardas"];
	$elpastas=$_POST["pastas"];
	$slaptazodis=$_POST["slaptazodis"];
	$hashed_password = password_hash($slaptazodis, PASSWORD_DEFAULT);
	
	
	$check = "SELECT * FROM users WHERE vardas='$vardas' OR pastas='$elpastas'";
$check_res = mysqli_query($conn, $check);

if (mysqli_num_rows($check_res) > 0) {
     echo '
    <div class="container mt-5">
        <div class="alert alert-danger">
            Vartotojo vardas arba el. paštas jau egzistuoja.
            <div class="mt-3">
                <a href="register.html" class="btn btn-secondary">
                    Grįžti į registraciją
                </a>
            </div>
        </div>
    </div>';
    exit;
}

$sql="INSERT INTO users (vardas, pastas, slaptazodis) VALUES ('".$vardas."','".$elpastas. "','".$hashed_password."')";
	$res=mysqli_query($conn, $sql);
	
		if ($res) 
		{
		echo '
    <div class="container mt-5">
        <div class="alert alert-success">
            Registracija sėkminga!
            <div class="mt-3">
                <a href="index.html" class="btn btn-primary">
                    Prisijungti
                </a>
                <a href="register.html" class="btn btn-outline-secondary ms-2">
                    Registruoti kitą
                </a>
            </div>
        </div>
    </div>';
} else {
    echo '<div class="alert alert-warning mt-3">
            Įvyko klaida.
          </div>';
}
?>