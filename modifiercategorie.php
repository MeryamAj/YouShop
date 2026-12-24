<?php
require __DIR__ . '/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
http_response_code(400);
exit('Identifiant invalide');
}
$stmt = $pdo->prepare('SELECT * FROM categorie WHERE id = ?');
$stmt->execute([$id]);
$categorie = $stmt->fetch();
if (!$categorie) {
http_response_code(404);
exit('categorir introuvable');
}
?>






<form method="POST" action="mettre_a_jour.php">
<input type="hidden" name="id" value="<?= (int)$id ?>">
<input name="nom" value="<?= htmlspecialchars($categorie['nom']) ?>">



<button>Enregistrer</button>
</form>


