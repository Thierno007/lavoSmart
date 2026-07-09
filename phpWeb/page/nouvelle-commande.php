<?php
/** @var array $viewData */
$prestations = $viewData['prestations'] ?? [];
ob_start();
?>
<h1 class="text-2xl font-semibold mb-6">Nouvelle commande</h1>

<form method="post" action="index.php?action=creer-commande" class="bg-white rounded-lg border border-slate-200 p-6 max-w-2xl space-y-6">
    <div>
        <h2 class="font-medium mb-3">Client</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm text-slate-600 mb-1">Telephone</label>
                <input type="text" name="telephone" required
                       class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-sm text-slate-600 mb-1">Nom (si nouveau client)</label>
                <input type="text" name="nom"
                       class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-sm text-slate-600 mb-1">Prenom (si nouveau client)</label>
                <input type="text" name="prenom"
                       class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
        </div>
    </div>

    <div>
        <h2 class="font-medium mb-3">Services</h2>
        <div id="services-list" class="space-y-3">
            <div class="flex gap-3 items-end service-row">
                <div class="flex-1">
                    <label class="block text-sm text-slate-600 mb-1">Prestation</label>
                    <select name="prestation[]" required class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                        <?php foreach ($prestations as $p): ?>
                            <option value="<?= htmlspecialchars($p->value) ?>"><?= htmlspecialchars($p->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="w-32">
                    <label class="block text-sm text-slate-600 mb-1">Quantite</label>
                    <input type="number" name="qte[]" step="0.1" min="0.1" required
                           class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                </div>
            </div>
        </div>
        <button type="button" id="add-service" class="mt-3 text-sm text-brand-600 hover:underline">
            + Ajouter un service
        </button>
    </div>

    <div>
        <button type="submit" class="bg-brand-600 text-white px-5 py-2.5 rounded-md text-sm font-medium hover:bg-brand-700">
            Creer la commande
        </button>
    </div>
</form>

<script>
document.getElementById('add-service').addEventListener('click', function () {
    var list = document.getElementById('services-list');
    var row = list.querySelector('.service-row').cloneNode(true);
    row.querySelectorAll('input').forEach(function (i) { i.value = ''; });
    list.appendChild(row);
});
</script>
<?php
$contenu = ob_get_clean();
$pageTitle = 'LavoSmart - Nouvelle commande';
require __DIR__ . '/layout.php';
