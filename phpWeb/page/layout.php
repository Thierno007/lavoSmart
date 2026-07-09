<?php
/**
 * @var string $pageTitle
 * @var string $contenu
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'LavoSmart') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="index.php?action=dashboard" class="text-xl font-semibold text-brand-700">LavoSmart</a>
            <nav class="flex gap-6 text-sm font-medium">
                <a href="index.php?action=dashboard" class="hover:text-brand-600">Tableau de bord</a>
                <a href="index.php?action=commandes" class="hover:text-brand-600">Commandes</a>
                <a href="index.php?action=nouvelle-commande" class="hover:text-brand-600">Nouvelle commande</a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-8">
        <?= $contenu ?>
    </main>
</body>
</html>
