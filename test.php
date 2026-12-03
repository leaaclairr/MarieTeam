<?php
// Déclaration de variables
$nom = "Camille";
$age = 24;

// Condition simple
if ($age >= 18) {
    $statut = "majeur(e)";
} else {
    $statut = "mineur(e)";
}

// Fonction simple
function saluer(string $personne): string {
    return "Bonjour " . $personne . " !";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Page PHP de base</title>
</head>
<body>
    <h1><?= saluer($nom); ?></h1>
    <p>Vous avez <?= $age; ?> ans et vous êtes <?= $statut; ?>.</p>
</body>
</html>
