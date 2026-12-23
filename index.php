<?php
require __DIR__ . '/database.php';

$sql = 'SELECT produite.*, categorie.nom AS categorie,
    GROUP_CONCAT(tag.nom) AS tagse FROM produite INNER JOIN categorie
    ON produite.categorie_id = categorie.id
    LEFT JOIN produit_tag ON produite.id = produit_tag.produit_id LEFT JOIN tag 
    ON produit_tag.tag_id = tag.id GROUP BY produite.id';

$produits = $pdo->query($sql)->fetchAll();




?>





















<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Catalogue | ShopManager</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="stylesheet" href="style.css">
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<header class="sticky top-0 z-10 border-b border-slate-200 bg-white">
  <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
    <a href="index.html" class="text-xl font-bold text-indigo-600">ShopManager</a>
    <div class="flex items-center gap-4 text-sm font-medium">
      <a href="index.html">Catalogue</a>
      <a href="admin-produits.html">Admin</a>
      <a href="panier.html" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Panier <span class="ml-1 rounded-full bg-white px-2 text-indigo-700">3</span></a>
    </div>
  </nav>
</header>
<main class="mx-auto max-w-6xl px-4 py-8">
<h1 class="mb-1 text-3xl font-bold">Nos produits</h1>
<p class="mb-6 text-slate-500">Trouvez ce qu'il vous faut pour le bureau et la maison.</p>
<form method="get" class="rounded-2xl border border-slate-200 bg-white mb-8 grid gap-3 p-4 md:grid-cols-[2fr_1fr_1fr_auto]">
  <input type="search" name="q" placeholder="Rechercher par nom..." aria-label="Nom" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
  <select name="categorie_id" aria-label="Catégorie" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"><option value="">Toutes les catégories</option><option value="1">Informatique</option><option value="2">Mobilier</option><option value="3">Fournitures</option><option value="4">Electronique</option><option value="5">Reseau</option></select>
  <select name="tag_id" aria-label="Tag" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"><option value="">Tous les tags</option><option value="1">Nouveau</option><option value="2">Promo</option><option value="3">Bureau</option><option value="4">Sans fil</option></select>
  <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Filtrer</button>
</form>
<section class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">



<?php foreach($produits as $produit): ?>
    <article class="rounded-2xl border border-slate-200 bg-white card flex flex-col overflow-hidden">
  <a href="produit.html"><img src="https://images.unsplash.com/photo-1600194990375-5d1d0b28781c?auto=format&fit=crop&w=800&q=70" alt="Ordinateur portable HP" class="aspect-[4/3] w-full object-cover"></a>
  <div class="flex flex-1 flex-col gap-2 p-4">
    <p class="text-xs font-semibold uppercase text-indigo-600"><?= htmlspecialchars($produit['categorie']) ?></p>
    <h2 class="font-semibold"><a href="produit.html"><?= htmlspecialchars($produit['nom']) ?></a></h2>
    <div class="flex flex-wrap gap-1">
        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs"><?= htmlspecialchars($produit['tagse']) ?></span>
    
    </div>
    <div class="mt-auto flex items-center justify-between pt-2">
      <p class="text-lg font-bold"><?= htmlspecialchars($produit['prix']) ?> DH</p>
      <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Ajouter</button>
    </div>
  </div>
</article>




<?php endforeach;?>


<!-- <article class="rounded-2xl border border-slate-200 bg-white card flex flex-col overflow-hidden">
  <a href="produit.html"><img src="https://images.unsplash.com/photo-1688578735352-9a6f2ac3b70a?auto=format&fit=crop&w=800&q=70" alt="Chaise de bureau" class="aspect-[4/3] w-full object-cover"></a>
  <div class="flex flex-1 flex-col gap-2 p-4">
    <p class="text-xs font-semibold uppercase text-indigo-600">Mobilier</p>
    <h2 class="font-semibold"><a href="produit.html">Chaise de bureau</a></h2>
    <div class="flex flex-wrap gap-1"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs">Bureau</span><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs">Promo</span></div>
    <div class="mt-auto flex items-center justify-between pt-2">
      <p class="text-lg font-bold">850 DH</p>
      <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Ajouter</button>
    </div>
  </div>
</article>
<article class="rounded-2xl border border-slate-200 bg-white card flex flex-col overflow-hidden">
  <a href="produit.html"><img src="https://images.unsplash.com/photo-1611079830811-865ff4428d17?auto=format&fit=crop&w=800&q=70" alt="Cahier A4" class="aspect-[4/3] w-full object-cover"></a>
  <div class="flex flex-1 flex-col gap-2 p-4">
    <p class="text-xs font-semibold uppercase text-indigo-600">Fournitures</p>
    <h2 class="font-semibold"><a href="produit.html">Cahier A4</a></h2>
    <div class="flex flex-wrap gap-1"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs">Bureau</span></div>
    <div class="mt-auto flex items-center justify-between pt-2">
      <p class="text-lg font-bold">15 DH</p>
      <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Ajouter</button>
    </div>
  </div>
</article>
<article class="rounded-2xl border border-slate-200 bg-white card flex flex-col overflow-hidden">
  <a href="produit.html"><img src="https://images.unsplash.com/photo-1561580755-7ebd62dc260e?auto=format&fit=crop&w=800&q=70" alt="Casque audio" class="aspect-[4/3] w-full object-cover"></a>
  <div class="flex flex-1 flex-col gap-2 p-4">
    <p class="text-xs font-semibold uppercase text-indigo-600">Electronique</p>
    <h2 class="font-semibold"><a href="produit.html">Casque audio</a></h2>
    <div class="flex flex-wrap gap-1"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs">Promo</span></div>
    <div class="mt-auto flex items-center justify-between pt-2">
      <p class="text-lg font-bold">280 DH</p>
      <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Ajouter</button>
    </div>
  </div>
</article>
<article class="rounded-2xl border border-slate-200 bg-white card flex flex-col overflow-hidden">
  <a href="produit.html"><img src="https://images.unsplash.com/photo-1745847768408-b7b83796cae6?auto=format&fit=crop&w=800&q=70" alt="Routeur WiFi" class="aspect-[4/3] w-full object-cover"></a>
  <div class="flex flex-1 flex-col gap-2 p-4">
    <p class="text-xs font-semibold uppercase text-indigo-600">Reseau</p>
    <h2 class="font-semibold"><a href="produit.html">Routeur WiFi</a></h2>
    <div class="flex flex-wrap gap-1"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs">Sans fil</span><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs">Nouveau</span></div>
    <div class="mt-auto flex items-center justify-between pt-2">
      <p class="text-lg font-bold">450 DH</p>
      <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Ajouter</button>
    </div>
  </div>
</article> -->
</section>
</main>
</body>
</html>





