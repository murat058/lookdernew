<?php
// Simulation der Creator-Daten
$revenue_today = "142,50€";
$revenue_month = "1.240,00€";
$active_subs = 84;
$new_messages = 12;

// Letzte Transaktionen
$recent_sales = [
    ['user' => 'Fan_99', 'item' => 'Monats-Abo', 'amount' => '9,99€', 'date' => 'Vor 5 Min'],
    ['user' => 'VideoLover', 'item' => 'Beach Video Set', 'amount' => '15,00€', 'date' => 'Vor 1 Std'],
    ['user' => 'SuperFan', 'item' => 'Trinkgeld', 'amount' => '50,00€', 'date' => 'Vor 3 Std'],
];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lookder.com | Creator Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-900 font-sans min-h-screen">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span class="text-2xl font-black text-blue-600 tracking-tighter">lookder</span>
                <span class="text-xs font-bold px-2 py-1 bg-purple-100 text-purple-600 rounded-lg uppercase">Studio</span>
            </div>
            <div class="flex items-center space-x-6">
                <a href="userpanel.php" class="text-sm font-bold text-gray-400 hover:text-blue-600 transition">Zum User-Bereich</a>
                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-500 to-purple-500 p-0.5">
                    <img src="https://i.pravatar.cc/100?img=5" class="w-full h-full rounded-full border-2 border-white object-cover">
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-10">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
            <div>
                <h1 class="text-3xl font-black italic">Willkommen zurück, <span class="text-blue-600">Julia!</span></h1>
                <p class="text-gray-500 text-sm">Deine Fans warten auf neuen Content.</p>
            </div>
            <button class="w-full md:w-auto px-8 py-4 bg-gray-900 text-white rounded-2xl font-black text-lg shadow-xl hover:bg-black transition transform hover:scale-105">
                <i class="fas fa-plus-circle mr-2"></i> NEUER POST
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Heute verdient</p>
                <p class="text-3xl font-black text-green-600"><?php echo $revenue_today; ?></p>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Diesen Monat</p>
                <p class="text-3xl font-black"><?php echo $revenue_month; ?></p>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Aktive Abos</p>
                <p class="text-3xl font-black text-blue-600"><?php echo $active_subs; ?></p>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nachrichten</p>
                <p class="text-3xl font-black text-purple-600"><?php echo $new_messages; ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-8 py-6 border-b border-gray-50 flex justify-between items-center">
                        <h3 class="font-black text-lg uppercase tracking-tight">Letzte Verkäufe</h3>
                        <i class="fas fa-history text-gray-200"></i>
                    </div>
                    <div class="divide-y divide-gray-50">
                        <?php foreach($recent_sales as $sale): ?>
                        <div class="px-8 py-5 flex items-center justify-between hover:bg-gray-50/50 transition">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 font-bold">
                                    <?php echo substr($sale['user'], 0, 1); ?>
                                </div>
                                <div>
                                    <p class="font-bold text-sm"><?php echo $sale['user']; ?></p>
                                    <p class="text-[10px] text-gray-400 uppercase font-black"><?php echo $sale['item']; ?></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-black text-green-600">+<?php echo $sale['amount']; ?></p>
                                <p class="text-[10px] text-gray-400"><?php echo $sale['date']; ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="#" class="block text-center py-4 text-xs font-bold text-gray-400 hover:text-blue-600 transition border-t border-gray-50">
                        Alle Transaktionen anzeigen
                    </a>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-[2.5rem] p-8 text-white shadow-xl">
                    <h3 class="font-bold text-xl mb-4 text-blue-400">Nächste Auszahlung</h3>
                    <p class="text-4xl font-black mb-2">845,20€</p>
                    <p class="text-xs text-gray-400 mb-6 italic">Geplante Auszahlung am 01.04.2026</p>
                    <button class="w-full py-3 bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl text-sm font-bold transition">
                        Auszahlung anfordern
                    </button>
                </div>

                <div class="bg-white rounded-[2.5rem] border border-gray-100 p-8">
                    <h3 class="font-bold mb-4">Creator Tipps</h3>
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="text-yellow-500 mt-1"><i class="fas fa-lightbulb"></i></div>
                            <p class="text-xs text-gray-600 leading-relaxed">Posts mit Videos erzielen im Durchschnitt **40% mehr Einnahmen** als reine Bilder.</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="text-blue-500 mt-1"><i class="fas fa-comment-alt"></i></div>
                            <p class="text-xs text-gray-600 leading-relaxed">Antworte auf private Nachrichten, um treue Abonnenten zu gewinnen.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="py-12 text-center text-gray-300 text-[10px] uppercase tracking-widest">
        lookder.com — Creator Professional Backend
    </footer>

</body>
</html>