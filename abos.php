<?php
// Beispiel-Daten für die Abos
$subscriptions = [
    [
        'creator_name' => 'Julia Bloom',
        'username' => 'juliabloom',
        'avatar' => 'https://i.pravatar.cc/100?img=5',
        'price' => '9,99€',
        'next_billing' => '12. April 2026',
        'status' => 'Aktiv'
    ],
    [
        'creator_name' => 'Fitness Marc',
        'username' => 'marc_fit',
        'avatar' => 'https://i.pravatar.cc/100?img=11',
        'price' => '14,99€',
        'next_billing' => '28. März 2026',
        'status' => 'Gekündigt' // Zeigt an, dass es zum Ende der Laufzeit ausläuft
    ]
];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lookder.com | Meine Abos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-900 font-sans min-h-screen">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <div class="flex items-center space-x-8">
                <a href="dashboard.php" class="text-2xl font-black text-blue-600">lookder</a>
                <div class="hidden md:flex space-x-6 text-sm font-medium">
                    <a href="dashboard.php" class="text-gray-500 hover:text-blue-600">Dashboard</a>
                    <a href="abos.php" class="text-blue-600 border-b-2 border-blue-600 pb-5 mt-5">Meine Abos</a>
                    <a href="purchases.php" class="text-gray-500 hover:text-blue-600">Einzelkäufe</a>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <img src="https://i.pravatar.cc/100?img=12" class="w-8 h-8 rounded-full border border-gray-200">
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-12">
        <header class="mb-10">
            <h1 class="text-3xl font-black mb-2">Deine Abonnements</h1>
            <p class="text-gray-500 text-sm">Verwalte deine aktiven Mitgliedschaften und Zahlungen.</p>
        </header>

        <div class="space-y-4">
            <?php foreach($subscriptions as $sub): ?>
                <div class="bg-white rounded-[2rem] border border-gray-100 p-6 shadow-sm hover:shadow-md transition duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        
                        <div class="flex items-center space-x-4">
                            <img src="<?php echo $sub['avatar']; ?>" class="w-16 h-16 rounded-2xl object-cover shadow-sm">
                            <div>
                                <h3 class="font-bold text-lg leading-tight"><?php echo $sub['creator_name']; ?></h3>
                                <p class="text-blue-600 text-xs font-medium italic">@<?php echo $sub['username']; ?></p>
                                <div class="mt-1 flex items-center">
                                    <?php if($sub['status'] == 'Aktiv'): ?>
                                        <span class="flex h-2 w-2 rounded-full bg-green-500 mr-2"></span>
                                        <span class="text-[10px] uppercase font-bold text-green-600 tracking-wider">Aktiv</span>
                                    <?php else: ?>
                                        <span class="flex h-2 w-2 rounded-full bg-orange-400 mr-2"></span>
                                        <span class="text-[10px] uppercase font-bold text-orange-500 tracking-wider">Läuft aus</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="flex-grow grid grid-cols-2 md:flex md:justify-around text-center md:text-left border-t md:border-t-0 pt-4 md:pt-0 border-gray-50">
                            <div>
                                <p class="text-[10px] uppercase font-bold text-gray-400 mb-1">Preis</p>
                                <p class="font-black text-gray-800"><?php echo $sub['price']; ?></p>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase font-bold text-gray-400 mb-1">Nächste Abrechnung</p>
                                <p class="font-bold text-gray-800 text-sm"><?php echo $sub['next_billing']; ?></p>
                            </div>
                        </div>

                        <div class="flex items-center justify-center space-x-3">
                            <a href="profile.php?u=<?php echo $sub['username']; ?>" class="p-3 bg-gray-50 text-gray-500 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition" title="Profil ansehen">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            
                            <?php if($sub['status'] == 'Aktiv'): ?>
                                <button onclick="confirmCancel('<?php echo $sub['creator_name']; ?>')" class="px-5 py-3 border border-red-100 text-red-500 rounded-xl text-sm font-bold hover:bg-red-50 transition">
                                    Kündigen
                                </button>
                            <?php else: ?>
                                <button class="px-5 py-3 bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 transition">
                                    Reaktivieren
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if(empty($subscriptions)): ?>
            <div class="text-center py-20 bg-white rounded-[3rem] border border-dashed border-gray-200">
                <i class="fas fa-ghost text-4xl text-gray-200 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-400">Keine aktiven Abos</h3>
                <p class="text-gray-400 text-sm mt-2">Entdecke Creator und finde exklusiven Content.</p>
                <a href="explore.php" class="inline-block mt-6 px-8 py-3 bg-blue-600 text-white rounded-2xl font-bold shadow-lg shadow-blue-100">Creator finden</a>
            </div>
        <?php endif; ?>

    </main>

    <footer class="mt-auto py-10 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-400 text-xs">
            © 2026 lookder.com — Deine Abonnements
        </div>
    </footer>

    <script>
        function confirmCancel(name) {
            if(confirm('Möchtest du das Abo von ' + name + ' wirklich kündigen? Du behältst den Zugriff bis zum Ende des Abrechnungszeitraums.')) {
                // Hier käme der AJAX Call zur Kündigung
                alert('Abo erfolgreich gekündigt.');
            }
        }
    </script>

</body>
</html>