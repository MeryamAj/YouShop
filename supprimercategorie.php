<?php
require __DIR__ . '/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) exit('Identifiant invalide');
$stmt = $pdo->prepare('DELETE FROM categorie WHERE id = ?');
$stmt->execute([$id]);
if ($stmt->rowCount() === 0) {
http_response_code(404);
exit('categorie introuvable');
}
header('Location: affichercategorie.php');
exit;