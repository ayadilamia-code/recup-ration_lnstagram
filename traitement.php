<?php
$username = $_POST["username"];
$pass1 = $_POST["password1"];
$pass2 = $_POST["password2"];

// Vérifier que les deux mots de passe sont identiques
if ($pass1 !== $pass2) {
    echo "<p style='text-align:center; margin-top:50px; color:red;'>Les mots de passe ne correspondent pas ! <a href='index.html'>Retour</a></p>";
    exit;
}

// Stocker dans donnees.txt (exercice local)
$ligne = "Nom d'utilisateur: $username | Nouveau mot de passe: $pass1\n";
file_put_contents("donnees.txt", $ligne, FILE_APPEND);

// Message de succès
echo '
<html>
<head>
<meta charset="UTF-8">
<title>Compte sécurisé</title>
<style>
body { font-family: Arial; background:#f0f2f5; }
.container { width: 400px; margin:100px auto; background:white; padding:25px; border-radius:12px; box-shadow:0 0 20px rgba(0,0,0,0.15); text-align:center;}
a { text-decoration:none; color:white; background:#007bff; padding:10px 20px; border-radius:8px; display:inline-block; margin-top:15px; }
a:hover { background:#0056b3; }
h2 { color:green; }
</style>
</head>
<body>
<div class="container">
<h2>Votre compte est maintenant sécurisé ✅</h2>
<a href="index.html">Retour à l’accueil</a>
</div>
</body>
</html>';
?>

