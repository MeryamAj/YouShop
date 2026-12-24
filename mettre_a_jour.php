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
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) exit('Identifiant invalide');
[$nom] = validercategorie();
$check = $pdo->prepare('SELECT id FROM categorie WHERE id = ?');
$check->execute([$id]);
if (!$check->fetch()) exit('categorie introuvable');

$sql = 'UPDATE  categorie SET nom = ? WHERE id = ?';
$stmt = $pdo->prepare($sql);
$stmt->execute([$nom, $id]);
header('Location: affichercategorie.php');
exit;