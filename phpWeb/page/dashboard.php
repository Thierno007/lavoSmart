<?php
/** @var array $viewData */
ob_start();
?>
<h1 class="text-2xl font-semibold mb-6">Tableau de bord</h1>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-white rounded-lg border border-slate-200 p-5">
        <p class="text-sm text-slate-500">Total commandes</p>
        <p class="text-3xl font-semibold mt-1"><?= (int) $viewData['totalCommandes'] ?></p>
    </div>
    <div class="bg-white rounded-lg border border-slate-200 p-5">
        <p class="text-sm text-slate-500">En cours</p>
        <p class="text-3xl font-semibold mt-1 text-amber-600"><?= (int) $viewData['nbEnCours'] ?></p>
    </div>
    <div class="bg-white rounded-lg border border-slate-200 p-5">
        <p class="text-sm text-slate-500">Pretes</p>
        <p class="text-3xl font-semibold mt-1 text-brand-600"><?= (int) $viewData['nbPretes'] ?></p>
    </div>
</div>

<div class="mt-8">
    <a href="index.php?action=nouvelle-commande" class="inline-block bg-brand-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-brand-700">
        + Nouvelle commande
    </a>
</div>
<?php
$contenu = ob_get_clean();
$pageTitle = 'LavoSmart - Tableau de bord';
require __DIR__ . '/layout.php';
