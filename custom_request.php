<?php
// Simulation der Daten
$creator_name = "Julia Bloom";
$creator_username = "juliabloom_official";
$min_price = 20.00; // Mindestpreis für individuelle Wünsche
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wunsch an <?php echo $creator_name; ?> senden | lookder.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); }
        .price-input:focus + .currency-label { color: #2563eb; }
    </style>
</head>
<body class="gradient-bg text-slate-900 font-sans min-h-screen">

    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="profile.php" class="text-sm font-bold text-gray-400 hover:text-blue-600 transition">
                <i class="fas fa-arrow-left mr-2"></i> Zurück zum Profil
            </a>
            <span class="text-2xl font-black text-blue-600 italic tracking-tighter">lookder</span>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto px-4 py-12">
        
        <div class="text-center mb-10">
            <div class="w-24 h-24 bg-purple-100 text-purple-600 rounded-[2rem] flex items-center justify-center mx-auto mb-6 shadow-lg shadow-purple-100">
                <i class="fas fa-wand-magic-sparkles text-3xl"></i>
            </div>
            <h1 class="text-3xl font-black italic tracking-tight uppercase">Individueller <span class="text-purple-600">Wunsch</span></h1>
            <p class="text-slate-500 mt-2">Sende eine persönliche Anfrage an <strong><?php echo $creator_name; ?></strong>.</p>
        </div>

        <div class="bg-white rounded-[3rem] p-8 md:p-12 shadow-2xl border border-white">
            <form action="send_request.php" method="POST" class="space-y-8">
                
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Was wünschst du dir?</label>
                    <textarea name="request_text" required placeholder="Beschreibe dein Wunsch-Video oder Foto so genau wie möglich (z.B. Outfit, Name nennen, Thema)..." 
                              class="w-full px-6 py-5 bg-slate-50 border border-slate-100 rounded-[2rem] outline-none focus:ring-4 focus:ring-purple-50 h-40 resize-none transition-all"></textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Dein Preis-Angebot (min. <?php echo number_format($min_price, 2); ?>€)</label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-400 currency-label transition-colors">€</span>
                        <input type="number" name="offer_price" min="<?php echo $min_price; ?>" step="1" placeholder="50" required
                               class="price-input w-full pl-12 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-2xl text-2xl font-black outline-none focus:ring-4 focus:ring-purple-50 transition-all">
                    </div>
                    <p class="text-[10px] text-slate-400 mt-3 italic ml-1">Hinweis: Der Betrag wird erst abgebucht, wenn der Creator deine Anfrage akzeptiert.</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="content_type" value="video" checked class="hidden peer">
                        <div class="p-4 bg-slate-50 border-2 border-transparent peer-checked:border-purple-600 peer-checked:bg-purple-50 rounded-2xl text-center transition">
                            <i class="fas fa-video mb-1 text-slate-400 peer-checked:text-purple-600"></i>
                            <p class="text-[10px] font-black uppercase">Video</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="content_type" value="photo" class="hidden peer">
                        <div class="p-4 bg-slate-50 border-2 border-transparent peer-checked:border-purple-600 peer-checked:bg-purple-50 rounded-2xl text-center transition">
                            <i class="fas fa-camera mb-1 text-slate-400 peer-checked:text-purple-600"></i>
                            <p class="text-[10px] font-black uppercase">Foto-Set</p>
                        </div>
                    </label>
                </div>

                <button type="submit" class="w-full py-6 bg-purple-600 text-white rounded-[2.5rem] font-black text-xl shadow-xl shadow-purple-200 hover:bg-purple-700 transition transform hover:-translate-y-1 active:scale-95">
                    ANFRAGE SENDEN
                </button>
            </form>
        </div>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex items-start space-x-4 p-4 bg-white/50 rounded-2xl border border-white">
                <i class="fas fa-shield-halved text-blue-500 mt-1"></i>
                <p class="text-xs text-slate-500 font-medium">Deine Zahlung ist sicher. Wir halten das Geld ein, bis der Wunsch erfüllt wurde.</p>
            </div>
            <div class="flex items-start space-x-4 p-4 bg-white/50 rounded-2xl border border-white">
                <i class="fas fa-clock text-orange-500 mt-1"></i>
                <p class="text-xs text-slate-500 font-medium">Creator haben in der Regel 48-72 Stunden Zeit, um auf deine Anfrage zu reagieren.</p>
            </div>
        </div>
    </main>

    <footer class="py-12 text-center text-[10px] font-bold text-slate-400 uppercase tracking-[0.4em]">
        lookder.com — Premium Custom Content
    </footer>

</body>
</html>