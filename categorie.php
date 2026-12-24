<?php
function validercategorie(): array {
$nom = trim($_POST['nom'] ?? '');

if ($nom === '') {
http_response_code(400);
exit('Donnees invalides. Retourne au formulaire.');
}
return [$nom];
}

require __DIR__ . '/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
exit;
}
[$nom] = validercategorie();
$check = $pdo->prepare('SELECT nom FROM categorie WHERE nom = ?');
$check->execute([$nom]);
if ($check->fetch()){
exit('Categorie existe deja');
}
$sql = 'INSERT INTO categorie (nom)
VALUES (?)';
$stmt = $pdo->prepare($sql);
$stmt->execute([$nom]);
header('Location: affichercategorie.php');
exit;
