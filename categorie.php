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
$check = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
if (!$check->fetch()){
exit('Categorie inexistante');
}
$sql = 'INSERT INTO produits (nom)
VALUES (?)';
$stmt = $pdo->prepare($sql);
$stmt->execute([$nom]);
header('Location: index.php');
exit;
