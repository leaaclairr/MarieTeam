<?php
require_once '../config/database.php';

// Requête simple : récupère les traversées, les ports et le nom du bateau
$sql = "
    SELECT t.num, t.date, t.heure, pd.nom AS depart, pa.nom AS arrivee, b.nom AS bateau
    FROM traversee t
    JOIN liaison l ON t.code_liaison = l.code
    JOIN port pd ON l.id_port_depart = pd.id
    JOIN port pa ON l.id_port_arrivee = pa.id
    JOIN bateau b ON t.id_bateau = b.id
    ORDER BY t.date, t.heure
";
$traversees = $pdo->query($sql)->fetchAll();
?>


<!-- html -->
<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traversées disponibles</title>

    <!-- Tailwind + config + style du dossier reservation (pour le thème et le fond) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="../reservation/assets/js/config/tailwind.config.js"></script>
    <link rel="stylesheet" href="../reservation/assets/css/style.css">
</head>

<body class="min-h-screen relative text-white">

    <!-- Arrière-plan animé (vagues bleues) -->
    <canvas id="bg-canvas"></canvas>

    <!-- Contenu affiché au-dessus du fond -->
    <div class="relative z-10 max-w-6xl mx-auto px-6 py-8">

        <button class="btn-retour mb-6" onclick="history.back()">
            ← Retour
        </button>

        <h1 class="text-3xl font-bold mb-8">Traversées disponibles</h1>

        <table class="w-full text-left border-separate border-spacing-y-6">
            <thead>
                <tr>
                    <th class="w-[400px]">Illustration</th>
                    <th>Description</th>
                    <th>Détails</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($traversees as $t): ?>
                    <tr>
                        <td class="pr-6 align-top">
                            <img 
                                src="asset/image/bat_1.jpg" 
                                alt="Navire" 
                                class="w-[400px] h-[250px] object-cover rounded-lg"
                            >
                        </td>

                        <td class="pr-6 align-top">
                            <h3 class="font-bold text-lg">
                                <?= htmlspecialchars($t['depart']) ?> ➔ <?= htmlspecialchars($t['arrivee']) ?>
                            </h3>
                            <p class="mt-1">Navire : <?= htmlspecialchars($t['bateau']) ?></p>
                        </td>

                        <td class="align-top">
                            <ul>
                                <li>Traversée n° <?= htmlspecialchars($t['num']) ?></li>
                                <li>Date : <?= date('d/m/Y', strtotime($t['date'])) ?></li>
                                <li>Départ : <?= substr($t['heure'], 0, 5) ?></li>
                            </ul>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>

    <!-- Script des vagues animées -->
    <script type="module">
        import { BookingView } from '../reservation/assets/js/view/BookingView.js';

        document.addEventListener('DOMContentLoaded', () => {
            const view = new BookingView();
            view.initCanvasAnimation();
        });
    </script>

</body>
</html>