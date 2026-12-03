<?php
require_once '../config/database.php';

// 1. Chargement des ports et des types (passagers / véhicules) depuis la BDD
$ports = $pdo->query("SELECT id, nom FROM port ORDER BY nom")->fetchAll();
$typesPassagers = $pdo->query("SELECT num, libelle FROM type WHERE lettre_cat = 'A' ORDER BY num")->fetchAll();
$typesVehicules = $pdo->query("SELECT num, libelle FROM type WHERE lettre_cat != 'A' ORDER BY lettre_cat, num")->fetchAll();

// Récupération des critères de recherche (GET)
$depart       = $_GET['depart'] ?? '';
$arrivee      = $_GET['arrivee'] ?? '';
$date         = $_GET['date'] ?? '';
$qtePassagers = $_GET['qte'] ?? [];
$vehicule     = $_GET['vehicule'] ?? '';

$traversees = [];
$message = '';
$erreur  = '';

// 2. Recherche des traversées disponibles
if ($depart !== '' && $arrivee !== '' && $date !== '') {
    $stmt = $pdo->prepare("
        SELECT t.num, t.date, t.heure, t.code_liaison, pd.nom AS depart, pa.nom AS arrivee, b.nom AS bateau
        FROM traversee t
        JOIN liaison l ON t.code_liaison = l.code
        JOIN port pd ON l.id_port_depart = pd.id
        JOIN port pa ON l.id_port_arrivee = pa.id
        JOIN bateau b ON t.id_bateau = b.id
        WHERE l.id_port_depart = ? AND l.id_port_arrivee = ? AND t.date >= ?
        ORDER BY t.date, t.heure
    ");
    $stmt->execute([$depart, $arrivee, $date]);
    $traversees = $stmt->fetchAll();

    // Calcul du tarif total pour chaque traversée trouvée via la table `tarif`
    $stmtTarif = $pdo->prepare("
        SELECT num_type, tarif
        FROM tarif
        WHERE code_liaison = ? AND ? BETWEEN dateDeb AND dateFin
    ");

    foreach ($traversees as &$t) {
        $stmtTarif->execute([$t['code_liaison'], $t['date']]);
        $tarifs = $stmtTarif->fetchAll(PDO::FETCH_KEY_PAIR); // [num_type => tarif]

        $total = 0;
        foreach ($qtePassagers as $numType => $qte) {
            $total += max(0, (int)$qte) * (float)($tarifs[$numType] ?? 0);
        }
        if ($vehicule !== '') {
            $total += (float)($tarifs[$vehicule] ?? 0);
        }
        $t['total'] = $total;
    }
    unset($t);
}

// 3. Enregistrement de la réservation (POST) dans `reservation`, `reserver` et `enregistrer`
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['num_traversee'])) {
    try {
        $pdo->beginTransaction();

        // A. Insertion dans `reservation`
        $stmtRes = $pdo->prepare("INSERT INTO reservation (nom, adr, cp, ville) VALUES (?, ?, ?, ?)");
        $stmtRes->execute([
            trim($_POST['nom']),
            trim($_POST['adr']),
            trim($_POST['cp']),
            trim($_POST['ville'])
        ]);
        $numReservation = (int)$pdo->lastInsertId();

        // B. Lien traversée <-> réservation dans `reserver`
        $stmtLien = $pdo->prepare("INSERT INTO reserver (num_traversee, num_reservation) VALUES (?, ?)");
        $stmtLien->execute([(int)$_POST['num_traversee'], $numReservation]);

        // C. Détail des places et du véhicule dans `enregistrer`
        $stmtEnreg = $pdo->prepare("INSERT INTO enregistrer (num_reservation, num_type, quantite) VALUES (?, ?, ?)");

        foreach (($_POST['qte'] ?? []) as $numType => $qte) {
            if ((int)$qte > 0) {
                $stmtEnreg->execute([$numReservation, (int)$numType, (int)$qte]);
            }
        }
        if (!empty($_POST['vehicule'])) {
            $stmtEnreg->execute([$numReservation, (int)$_POST['vehicule'], 1]);
        }

        $pdo->commit();
        $message = "Réservation n° $numReservation enregistrée avec succès !";
    } catch (Exception $e) {
        $pdo->rollBack();
        $erreur = "Erreur lors de l'enregistrement : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations Maritimes</title>

    <!-- Tailwind + config + feuille de style -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/js/config/tailwind.config.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="min-h-screen relative text-white">

    <!-- Arrière-plan animé (vagues bleues) -->
    <canvas id="bg-canvas"></canvas>

    <!-- Contenu au-dessus du canvas -->
    <div class="relative z-10 max-w-6xl mx-auto px-6 py-8">

        <button class="btn-retour mb-6" onclick="history.back()">
            ← Retour
        </button>

        <h1 class="text-3xl font-bold mb-8">Réservations</h1>

        <?php if ($message): ?>
            <p class="mb-6 p-4 rounded-lg bg-emerald-900/80 border border-emerald-500">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <?php if ($erreur): ?>
            <p class="mb-6 p-4 rounded-lg bg-red-900/80 border border-red-500">
                <?= htmlspecialchars($erreur) ?>
            </p>
        <?php endif; ?>

        <main class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- GAUCHE : Formulaire de recherche -->
            <form method="GET" class="lg:col-span-5 space-y-4">

                <div class="grid grid-cols-2 gap-3 items-center">
                    <label for="depart" class="pill-label">Port de départ</label>
                    <select id="depart" name="depart" class="pill-input" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($ports as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $depart == $p['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3 items-center">
                    <label for="arrivee" class="pill-label">Port d'arrivée</label>
                    <select id="arrivee" name="arrivee" class="pill-input" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($ports as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $arrivee == $p['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <hr class="border-ocean-700/40">

                <!-- Types de passagers chargés depuis `type` (lettre_cat = 'A') -->
                <?php foreach ($typesPassagers as $index => $tp):
                    $val = isset($qtePassagers[$tp['num']])
                        ? max(0, (int)$qtePassagers[$tp['num']])
                        : ($index === 0 ? 1 : 0);
                ?>
                    <div class="grid grid-cols-2 gap-3 items-center">
                        <label for="qte_<?= $tp['num'] ?>" class="pill-label">
                            <?= htmlspecialchars($tp['libelle']) ?>
                        </label>
                        <input
                            type="number"
                            id="qte_<?= $tp['num'] ?>"
                            name="qte[<?= $tp['num'] ?>]"
                            min="0"
                            max="10"
                            value="<?= $val ?>"
                            class="pill-input"
                        >
                    </div>
                <?php endforeach; ?>

                <hr class="border-ocean-700/40">

                <!-- Types de véhicules chargés depuis `type` (lettre_cat != 'A') -->
                <div class="grid grid-cols-2 gap-3 items-center">
                    <label for="vehicule" class="pill-label">Type véhicule</label>
                    <select id="vehicule" name="vehicule" class="pill-input">
                        <option value="">Aucun véhicule</option>
                        <?php foreach ($typesVehicules as $tv): ?>
                            <option value="<?= $tv['num'] ?>" <?= $vehicule == $tv['num'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tv['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3 items-center">
                    <label for="date" class="pill-label">Date</label>
                    <input type="date" id="date" name="date" value="<?= htmlspecialchars($date) ?>" class="pill-input" required>
                </div>

                <div class="pt-4 text-center">
                    <button type="submit" class="pill-button px-8">Valider</button>
                </div>
            </form>

            <!-- DROITE : Résultats et confirmation -->
            <section class="lg:col-span-7 results-panel p-6 min-h-[450px]">
                <h2 class="text-xl font-bold italic text-center pb-4 mb-6 border-b border-ocean-600/50">
                    Présentation des réservations possibles
                </h2>

                <?php if ($depart === ''): ?>
                    <p class="text-center text-ocean-200 mt-16">
                        Choisissez un port de départ, un port d'arrivée et une date, puis cliquez sur <strong>Valider</strong>.
                    </p>

                <?php elseif (empty($traversees)): ?>
                    <p class="text-center text-ocean-200 mt-16">
                        Aucune traversée trouvée pour ces critères.
                    </p>

                <?php else: ?>
                    <form method="POST" class="space-y-4">
                        <?php foreach ($qtePassagers as $numType => $qte): ?>
                            <?php if ((int)$qte > 0): ?>
                                <input type="hidden" name="qte[<?= (int)$numType ?>]" value="<?= (int)$qte ?>">
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if ($vehicule !== ''): ?>
                            <input type="hidden" name="vehicule" value="<?= (int)$vehicule ?>">
                        <?php endif; ?>

                        <?php foreach ($traversees as $i => $t): ?>
                            <label class="flex items-center justify-between gap-4 p-4 rounded-lg bg-ocean-950/70 border border-ocean-600/40 cursor-pointer">
                                <div>
                                    <input type="radio" name="num_traversee" value="<?= $t['num'] ?>" <?= $i === 0 ? 'checked' : '' ?> required>
                                    <strong class="ml-2"><?= htmlspecialchars($t['depart']) ?> ➔ <?= htmlspecialchars($t['arrivee']) ?></strong>
                                    — <?= htmlspecialchars($t['bateau']) ?>
                                    <span class="block text-sm text-ocean-300 ml-6">
                                        Le <?= date('d/m/Y', strtotime($t['date'])) ?> à <?= substr($t['heure'], 0, 5) ?>
                                    </span>
                                </div>
                                <strong class="text-sky-300 whitespace-nowrap">
                                    <?= number_format($t['total'], 2, ',', ' ') ?> €
                                </strong>
                            </label>
                        <?php endforeach; ?>

                        <hr class="border-ocean-600/40 my-4">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="nom" placeholder="Nom complet" class="pill-input" required>
                            <input type="text" name="adr" placeholder="Adresse" class="pill-input" required>
                            <input type="text" name="cp" placeholder="Code postal" class="pill-input" required>
                            <input type="text" name="ville" placeholder="Ville" class="pill-input" required>
                        </div>

                        <div class="pt-4 text-center">
                            <button type="submit" class="pill-button px-8">Valider la réservation</button>
                        </div>
                    </form>
                <?php endif; ?>
            </section>

        </main>
    </div>

    <!-- Script des vagues animées en arrière-plan -->
    <script type="module">
        import { BookingView } from './assets/js/view/BookingView.js';

        document.addEventListener('DOMContentLoaded', () => {
            const view = new BookingView();
            view.initCanvasAnimation();
        });
    </script>
</body>
</html>