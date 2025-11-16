<?php
$motdepasse = "admin123";

if (!isset($_POST["mdp"])) {
    echo '
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Admin Login</title>
        <style>
            body { font-family: Arial; background:#f0f2f5; }
            .login { width: 350px; margin: 100px auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 0 20px rgba(0,0,0,0.15); text-align:center;}
            input { width: 90%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ccc; }
            button { padding:10px 20px; border:none; border-radius:8px; background:#007bff; color:white; cursor:pointer; transition:0.3s; }
            button:hover { background:#0056b3; }
        </style>
    </head>
    <body>
        <div class="login">
            <h2>Connexion Admin</h2>
            <form method="POST">
                <input type="password" name="mdp" placeholder="Mot de passe"><br>
                <button type="submit">Entrer</button>
            </form>
        </div>
    </body>
    </html>';
    exit;
}

if ($_POST["mdp"] !== $motdepasse) {
    echo "<p style='text-align:center; color:red; margin-top:50px;'>Mot de passe incorrect.</p>";
    exit;
}

// Affichage des données
$donnees = file_get_contents("donnees.txt");
$donnees = nl2br($donnees); // pour les sauts de ligne

echo '
<html>
<head>
    <meta charset="UTF-8">
    <title>Panneau Admin</title>
    <style>
        body { font-family: Arial; background:#f0f2f5; }
        .container { width: 600px; margin:50px auto; background:white; padding:25px; border-radius:12px; box-shadow: 0 0 20px rgba(0,0,0,0.15);}
        h2 { text-align:center; color:#333; }
        pre { background:#eee; padding:15px; border-radius:10px; overflow:auto; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Données Enregistrées</h2>
        <pre>' . $donnees . '</pre>
    </div>
</body>
</html>';
?>
