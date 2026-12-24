<?php
require __DIR__ . '/database.php';


$sql = 'SELECT * FROM categorie';

$categories = $pdo->query($sql)->fetchAll();


?>





<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Catégories | ShopManager</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="stylesheet" href="style.css">
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<div class="md:flex md:min-h-screen">
<aside class="bg-slate-900 p-4 text-white md:w-60">
  <p class="mb-4 text-xl font-bold">ShopManager</p>
  <nav class="flex flex-wrap gap-1 text-sm md:flex-col"><a href="admin-produits.html" class="rounded-lg px-3 py-2 hover:bg-slate-800">Produits</a><a href="admin-categories.html" class="rounded-lg px-3 py-2 bg-indigo-600">Catégories</a><a href="admin-tags.html" class="rounded-lg px-3 py-2 hover:bg-slate-800">Tags</a><a href="index.html" class="rounded-lg px-3 py-2 hover:bg-slate-800">Voir la boutique</a></nav>
</aside>
<main class="min-w-0 flex-1 p-4 md:p-8">
<h1 class="mb-6 text-2xl font-bold">Catégories</h1>
<div class="max-w-2xl">
<form id="form" action="categorie.php" method="POST" class="mb-6 rounded-2xl border border-slate-200 bg-white p-4">
  <h2 class="mb-3 text-lg font-bold">Ajouter une catégorie</h2>
  <div class="flex flex-wrap gap-3">
    <input name="nom" maxlength="100" required placeholder="Nom de la catégorie" aria-label="Nom" class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">+ Ajouter</button>
  </div>
</form>
<div class="rounded-2xl border border-slate-200 bg-white overflow-x-auto">
<table class="w-full text-left text-sm">
  <thead class="bg-slate-100"><tr><th class="px-4 py-3">ID</th><th class="px-4 py-3">Nom</th><th class="px-4 py-3">Actions</th></tr>
</thead>
<tbody class="divide-y divide-slate-200">

<?php foreach($categories as $categorie): ?>
    



   <tr>
        <td class="px-4 py-3"><?= htmlspecialchars($categorie['id']) ?></td>
        <td class="px-4 py-3 font-medium"><?= htmlspecialchars($categorie['nom']) ?></td>
        <td class="whitespace-nowrap px-4 py-3">
            <a href="modifiercategorie.php?id=<?= $categorie['id'] ?>" class="mr-3 font-semibold text-indigo-600">Modifier</a>
             <form method="POST" action="supprimercategorie.php">
                <input type="hidden" name="id" value="<?= (int)$categorie['id'] ?>">
                <button class="font-semibold text-red-600" type="submit">Supprimer</button>
            </form>
        </td>
</tr>

<?php endforeach;?>





 
<!-- <tr>
    <td class="px-4 py-3">2</td>
    <td class="px-4 py-3 font-medium">Mobilier</td>
    <td class="whitespace-nowrap px-4 py-3">
        <a href="#form" class="mr-3 font-semibold text-indigo-600">Modifier</a>
        <button class="font-semibold text-red-600">Supprimer</button>
    </td>
</tr>
<tr>
    <td class="px-4 py-3">3</td>
    <td class="px-4 py-3 font-medium">Fournitures</td>
    <td class="whitespace-nowrap px-4 py-3">
        <a href="#form" class="mr-3 font-semibold text-indigo-600">Modifier</a>
        <button class="font-semibold text-red-600">Supprimer</button>
    </td>
</tr>
<tr>
    <td class="px-4 py-3">4</td>
    <td class="px-4 py-3 font-medium">Electronique</td>
    <td class="whitespace-nowrap px-4 py-3">
        <a href="#form" class="mr-3 font-semibold text-indigo-600">Modifier</a>
        <button class="font-semibold text-red-600">Supprimer</button>
    </td>
</tr>
<tr>
    <td class="px-4 py-3">5</td>
    <td class="px-4 py-3 font-medium">Reseau</td>
    <td class="whitespace-nowrap px-4 py-3">
        <a href="#form" class="mr-3 font-semibold text-indigo-600">Modifier</a>
        <button class="font-semibold text-red-600">Supprimer</button>
    </td>
</tr> -->
</tbody>
</table></div></div>
</main>
</div>
</body>
</html>