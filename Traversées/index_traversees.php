<?php

?>


<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <button class="btn-retour" onclick="history.back()">
        ← Retour
    </button>

    <title>Travérsé</title>

    <!-- Framework Tailwind + Configuration depuis le dossier reservation -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="../reservation/assets/js/config/tailwind.config.js"></script>

    <!-- Police Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">

    <!-- Feuille de style située dans reservation/assets/css/ -->
    <link rel="stylesheet" href="../reservation/assets/css/style.css">
</head>

<body class="min-h-screen flex flex-col justify-between relative selection:bg-ocean-300 selection:text-ocean-950">

    <!-- Arrière-plan animé (vagues bleues) -->
    <canvas id="bg-canvas"></canvas>

    <!-- Conteneur placé au-dessus du canvas -->
    <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-white drop-shadow-md mb-8">
            Travérsés disponible
        </h1>



<table class="w-full text-left border-separate border-spacing-y-6">
    <thead>
        <tr>
            <th class="w-[450px] pb-4">Illustration</th>
            <th class="pb-4">Description</th>
            <th class="pb-4">Détails</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td class="pr-6 align-top">
                <img 
                    src="asset/image/bat_1.jpg" 
                    alt="traversée" 
                    class="w-[450px] h-[280px] object-cover object-left rounded-lg"
                >
            </td>

            <td class="pr-6 align-top">
                <h3 class="font-bold text-lg">Description</h3>
                <p>naviguer en mer avec se super Navire</p>
            </td>

            <td class="align-top">
                <ul>
                    <li>300 m de longeur</li>
                </ul>
            </td>
        </tr>
    </tbody>



    <tbody>
        <tr>
            <td class="pr-6 align-top">
                <img 
                    src="asset/image/bat_1.jpg" 
                    alt="traversée" 
                    class="w-[450px] h-[280px] object-cover object-left rounded-lg"
                >
            </td>

            <td class="pr-6 align-top">
                <h3 class="font-bold text-lg">Description</h3>
                <p>naviguer en mer avec se super Navire</p>
            </td>

            <td class="align-top">
                <ul>
                    <li>300 m de longeur</li>
                </ul>
            </td>
        </tr>
    </tbody>




    <tbody>
        <tr>
            <td class="pr-6 align-top">
                <img 
                    src="asset/image/bat_1.jpg" 
                    alt="traversée" 
                    class="w-[450px] h-[280px] object-cover object-left rounded-lg"
                >
            </td>

            <td class="pr-6 align-top">
                <h3 class="font-bold text-lg">Description</h3>
                <p>naviguer en mer avec se super Navire</p>
            </td>

            <td class="align-top">
                <ul>
                    <li>300 m de longeur</li>
                </ul>
            </td>
        </tr>
    </tbody>


</table>

<script type="module">
        import { BookingView } from '../reservation/assets/js/view/BookingView.js';

        document.addEventListener('DOMContentLoaded', () => {
            const view = new BookingView();
            view.initCanvasAnimation();
        });
    </script>

</body>
</html>