<?php
/** @var array $viewData */
$commandes = $viewData['commandes'] ?? [];
ob_start();
?>
<h1 class="text-2xl font-semibold mb-6">Commandes</h1>

<?php if (empty($commandes)): ?>
    <p class="text-slate-500">Aucune commande disponible.</p>
<?php else: ?>
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Montant</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td class="px-4 py-3"><?= (int) $commande->getId() ?></td>
                        <td class="px-4 py-3"><?= htmlspecialchars($commande->getDate()->format('d/m/Y H:i')) ?></td>
                        <td class="px-4 py-3">
                            <?php $statut = $commande->getStatut(); ?>
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                <?= $statut === \App\Entity\StatutEnum::EN_COURS ? 'bg-amber-100 text-amber-700' : '' ?>
                                <?= $statut === \App\Entity\StatutEnum::PRET ? 'bg-brand-100 text-brand-700' : '' ?>
                                <?= $statut === \App\Entity\StatutEnum::PAYEE ? 'bg-emerald-100 text-emerald-700' : '' ?>">
                                <?= htmlspecialchars($statut->value) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3"><?= number_format($commande->getMontantTotal(), 0, ',', ' ') ?> FCFA</td>
                        <td class="px-4 py-3 flex gap-2">
                            <?php if ($statut === \App\Entity\StatutEnum::EN_COURS): ?>
                                <form method="post" action="index.php?action=traiter-commande">
                                    <input type="hidden" name="id" value="<?= (int) $commande->getId() ?>">
                                    <button type="submit" class="text-brand-600 hover:underline">Marquer prete</button>
                                </form>
                            <?php elseif ($statut === \App\Entity\StatutEnum::PRET): ?>
                                <form method="post" action="index.php?action=payer-commande">
                                    <input type="hidden" name="id" value="<?= (int) $commande->getId() ?>">
                                    <button type="submit" class="text-emerald-600 hover:underline">Marquer payee</button>
                                </form>
                            <?php else: ?>
                                <span class="text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php
$contenu = ob_get_clean();
$pageTitle = 'LavoSmart - Commandes';
require __DIR__ . '/layout.php';
