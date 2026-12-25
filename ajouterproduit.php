<?php
function validerProduit(): array {
$nom = trim($_POST['nom'] ?? '');
$prix = filter_var($_POST['prix'] ?? '', FILTER_VALIDATE_FLOAT);
$quantite = filter_var($_POST['quantite'] ?? '', FILTER_VALIDATE_INT);
$categorie = filter_var($_POST['categorie_id'] ?? '', FILTER_VALIDATE_INT);
$descriptione = trim($_POST['descriptione'] ?? '');
$tags = $_POST['tags'] ?? [];
$image = $_FILES['imagee'] ?? null;


if ($nom === '' || mb_strlen($nom) > 100 ||
$prix === false || $prix <= 0 || $prix > 99999999.99 ||
$quantite === false || $quantite < 0 || $quantite > 2147483647 ||
$categorie === false || $categorie <= 0 || $descriptione  === '' || $tags === '' || $image === '') {
http_response_code(400);
exit('Donnees invalides. Retourne au formulaire.');
}
return [$nom, $prix, $quantite, $categorie , $descriptione, $tags, $image];
}
require __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
exit;
}
[$nom, $prix, $quantite, $categorie, $descriptione,$tags , $image ] = validerProduit();
$sql = 'INSERT INTO produite (nom, prix, quantite, categorie_id, imagee, descriptione )
VALUES (?, ?, ?, ?, ?, ?)';
$stmt = $pdo->prepare($sql);
$stmt->execute([$nom, $prix, $quantite, $categorie, $descriptione , $image]);
$sqli = 'INSERT INTO tag(nom) VALUES(?)';
$stmi = $pdo->prepare($sqli);
$stmi->execute([$tags]);
header('Location: afficherproduits.php');
exit;

