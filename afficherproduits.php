<?php
require __DIR__ . '/database.php';


$sql = 'SELECT produite.*, categorie.nom AS categorie,
    GROUP_CONCAT(tag.nom) AS tagse FROM produite INNER JOIN categorie
    ON produite.categorie_id = categorie.id
    LEFT JOIN produit_tag ON produite.id = produit_tag.produit_id LEFT JOIN tag 
    ON produit_tag.tag_id = tag.id GROUP BY produite.id';

$produites = $pdo->query($sql)->fetchAll();


?>



<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Produits | ShopManager</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="style.css">
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">
  <div class="md:flex md:min-h-screen">
    <aside class="bg-slate-900 p-4 text-white md:w-60">
      <p class="mb-4 text-xl font-bold">ShopManager</p>
      <nav class="flex flex-wrap gap-1 text-sm md:flex-col"><a href="admin-produits.html"
          class="rounded-lg px-3 py-2 bg-indigo-600">Produits</a><a href="admin-categories.html"
          class="rounded-lg px-3 py-2 hover:bg-slate-800">Catégories</a><a href="admin-tags.html"
          class="rounded-lg px-3 py-2 hover:bg-slate-800">Tags</a><a href="index.html"
          class="rounded-lg px-3 py-2 hover:bg-slate-800">Voir la boutique</a></nav>
    </aside>
    <main class="min-w-0 flex-1 p-4 md:p-8">
      <h1 class="mb-6 text-2xl font-bold">Produits</h1>
      <p role="status"
        class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">Produit
        enregistré avec succès.</p><a href="admin-produit-form.html"
        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 mb-4 inline-block">+
        Ajouter un produit</a>
      <div class="rounded-2xl border border-slate-200 bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-slate-100">
            <tr>
              <th class="px-4 py-3">Image</th>
              <th class="px-4 py-3">Nom</th>
              <th class="px-4 py-3">Catégorie</th>
              <th class="px-4 py-3">Tags</th>
              <th class="px-4 py-3">Prix</th>
              <th class="px-4 py-3">Stock</th>
              <th class="px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
           

            <?php foreach($produites as $produite): ?>
                 <tr>
              <td class="px-4 py-3"><img
                  src="https://images.unsplash.com/photo-1600194990375-5d1d0b28781c?auto=format&fit=crop&w=800&q=70"
                  alt="" class="h-12 w-12 rounded-lg object-cover"></td>
              <td class="px-4 py-3 font-medium"><?= htmlspecialchars($produite['nom']) ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($produite['categorie']) ?></td>
              <td class="px-4 py-3">
                <div class="flex gap-1">
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs"><?= htmlspecialchars($produite['tagse']) ?></span>
                    
                </div>
              </td>
              <td class="px-4 py-3 whitespace-nowrap"><?= htmlspecialchars($produite['prix']) ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($produite['quantite']) ?></td>
              <td class="whitespace-nowrap px-4 py-3"><a href="admin-produit-form.html"
                  class="mr-3 font-semibold text-indigo-600">Modifier</a><button
                  class="font-semibold text-red-600">Supprimer</button></td>
            </tr>
                
                <?php endforeach;?>


          </tbody>
        </table>
      </div>
    </main>
  </div>
</body>

</html>

