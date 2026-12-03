<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traversées disponibles</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style_traversees.css">
</head>

<body class="min-h-screen flex flex-col justify-between relative selection:bg-ocean-300 selection:text-ocean-950">

    <canvas id="bg-canvas"></canvas>

    <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <button class="btn-retour" onclick="history.back()">
            ← Retour
        </button>

        <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-white drop-shadow-md mb-8">
            Traversées disponibles
        </h1>

        <table class="w-full text-left border-separate border-spacing-y-6">
            <thead>
                <tr>
                    <th class="w-[450px] pb-4 text-white">Illustration</th>
                    <th class="pb-4 text-white">Description</th>
                    <th class="pb-4 text-white">Détails</th>
                </tr>
            </thead>

            <tbody>
                <tr class="bg-white/90 rounded-lg shadow-md">
                    <td class="p-4 align-top">
                        <img src="asset/image/bat_1.jpg" alt="traversée" class="w-[450px] h-[280px] object-cover object-left rounded-lg">
                    </td>
                    <td class="p-4 align-top">
                        <h3 class="font-bold text-lg text-slate-900">Description</h3>
                        <p class="text-slate-700">Naviguer en mer avec ce super navire</p>
                    </td>
                    <td class="p-4 align-top text-slate-700">
                        <ul>
                            <li>300 m de longueur</li>
                        </ul>
                    </td>
                </tr>

                <tr class="bg-white/90 rounded-lg shadow-md">
                    <td class="p-4 align-top">
                        <img src="asset/image/bat_1.jpg" alt="traversée" class="w-[450px] h-[280px] object-cover object-left rounded-lg">
                    </td>
                    <td class="p-4 align-top">
                        <h3 class="font-bold text-lg text-slate-900">Description</h3>
                        <p class="text-slate-700">Naviguer en mer avec ce super navire</p>
                    </td>
                    <td class="p-4 align-top text-slate-700">
                        <ul>
                            <li>300 m de longueur</li>
                        </ul>
                    </td>
                </tr>

                <tr class="bg-white/90 rounded-lg shadow-md">
                    <td class="p-4 align-top">
                        <img src="asset/image/bat_1.jpg" alt="traversée" class="w-[450px] h-[280px] object-cover object-left rounded-lg">
                    </td>
                    <td class="p-4 align-top">
                        <h3 class="font-bold text-lg text-slate-900">Description</h3>
                        <p class="text-slate-700">Naviguer en mer avec ce super navire</p>
                    </td>
                    <td class="p-4 align-top text-slate-700">
                        <ul>
                            <li>300 m de longueur</li>
                        </ul>
                    </td>
                </tr>
            </tbody>
        </table>

    </div>

    <script type="module" src="script_traversees.js"></script>
</body>
</html>