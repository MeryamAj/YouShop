<?php
function validercategorie(): array {
$nom = trim($_POST['nom'] ?? '');

if ($nom === '') {
http_response_code(400);
exit('Donnees invalides. Retourne au formulaire.');
}
return [$nom];
}