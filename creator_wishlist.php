<?php
/**
 * lookder.com - Creator Wishlist Management
 * Erlaubt Creatoren, Shop-Links (Amazon etc.) zu ihrer Profil-Wunschliste hinzuzufügen.
 */

// Simulation der Authentifizierung & Daten (In Produktion aus DB laden)
$is_creator = true; 
$user_name = "Julia Bloom";

// Beispiel-Daten: Diese würden normalerweise aus einer Tabelle 'wishlists' kommen
$wishlist_links = [
    [
        'id' => 1,
        'product_name' => 'Sony Alpha 7 IV Kamera',
        'shop_url' => 'https://www.amazon.de/dp/B09J8T1K3F',
        'platform' => 'amazon'
    ],
    [
        'id' => 2,
        'product_name' => 'Ringlicht mit Stativ',
        'shop_url' => 'https://www.amazon.de/dp/B08L5T6NRT',
        'platform' => 'generic'
    ]
];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wunschliste verwalten | lookder.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .animate-pop { animation: popIn 0.3s cubic-bezier(0.26, 0.53, 0.74, 1.48); }
        @keyframes popIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        .modal-bg { background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); }
    </style>
</head>
<body class="bg-gray-50 text-slate-900 font-sans min-h-screen">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 h-16 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="creator_dashboard.php" class="text-2xl font-black text-blue-600 tracking-tighter hover:opacity-80 transition">lookder</a>
                <span class="text-gray-200">|</span>
                <span class="text-xs font-bold text-pink-500 uppercase tracking-widest">Wunschliste</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="userpanel.php" class="text-xs font-bold text-gray-400 hover:text-blue-600 transition">Abbrechen</a>
                <img src="https://i.pravatar.cc/100?img=5" class="w-8 h-8 rounded-full border border-gray-100">
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-12">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-6">
            <div>
                <h1 class="text-4xl font-black italic tracking-tight mb-2">Geschenke & <span class="text-pink-500">Wünsche</span></h1>
                <p class="text-slate-500 max-w-md">Fans lieben es, dir eine Freude zu machen. Füge Links zu Produkten hinzu, die du für deinen Content oder privat gebrauchen kannst.</p>
            </div>
            <button onclick="openModal()" class="w-full md:w-auto bg-pink-500 text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-pink-100 hover:bg-pink-600 transition transform hover:scale-[1.02] active:scale-95">
                <i class="fas fa-link mr-2"></i> NEUER LINK
            </button>
        </div>

        <div class="bg-blue-600 rounded-[2rem] p-8 text-white mb-10 relative overflow-hidden shadow-lg">
            <div class="relative z-10">
                <h3 class="font-bold text-lg mb-2">Wie funktioniert das?</h3>
                <p class="text-blue-100 text-sm leading-relaxed max-w-xl">
                    Kopiere einfach den Link (z.B. von Amazon) deines Wunschprodukts hier rein. Auf deinem Profil erscheint ein „Geschenk“-Button. Fans klicken darauf und kaufen das Produkt direkt im Shop für dich. **Deine private Adresse bleibt dabei für den Fan verborgen (via Amazon-Wunschliste).**
                </p>
            </div>
            <i class="fas fa-gift absolute -right-4 -bottom-4 text-[120px] text-white/10 -rotate-12"></i>
        </div>

        <div class="space-y-4">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-2 mb-4">Deine aktiven Wunsch-Links</h3>
            
            <?php if(empty($wishlist_links)): ?>
                <div class="bg-white border-2 border-dashed border-slate-200 rounded-[2.5rem] p-16 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-link text-slate-200 text-3xl"></i>
                    </div>
                    <p class="text-slate-400 font-bold italic">Noch keine Links hinzugefügt.</p>
                </div>
            <?php else: ?>
                <?php foreach($wishlist_links as $link): ?>
                    <div class="bg-white rounded-3xl border border-slate-100 p-5 shadow-sm flex flex-col md:flex-row items-center justify-between group hover:border-pink-200 transition-all duration-300">
                        <div class="flex items-center space-x-5 w-full md:w-auto">
                            <div class="w-14 h-14 bg-pink-50 rounded-2xl flex items-center justify-center text-pink-500 text-xl shadow-inner">
                                <?php if($link['platform'] == 'amazon'): ?>
                                    <i class="fab fa-amazon"></i>
                                <?php else: ?>
                                    <i class="fas fa-shopping-bag"></i>
                                <?php endif; ?>
                            </div>
                            <div class="truncate">
                                <h4 class="font-black text-slate-800 text-lg italic"><?php echo htmlspecialchars($link['product_name']); ?></h4>
                                <p class="text-[10px] text-slate-400 font-medium truncate max-w-[250px]"><?php echo htmlspecialchars($link['shop_url']); ?></p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3 mt-4 md:mt-0 w-full md:w-auto justify-end">
                            <a href="<?php echo $link['shop_url']; ?>" target="_blank" class="p-3 text-slate-400 hover:text-blue-500 transition" title="Link testen">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            <button class="p-3 text-slate-300 hover:text-red-500 transition" title="Löschen">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <div id="addModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 hidden">
        <div class="absolute inset-0 modal-bg" onclick="closeModal()"></div>
        <div class="relative bg-white w-full max-w-md rounded-[3rem] p-10 shadow-2xl animate-pop">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-pink-100 text-pink-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-plus text-2xl"></i>
                </div>
                <h3 class="text-2xl font-black italic tracking-tight">Neuer Wunsch-Link</h3>
                <p class="text-slate-400 text-sm mt-1 uppercase font-bold tracking-widest text-[10px]">Einfach kopieren & einfügen</p>
            </div>

            <form action="save_wish.php" method="POST" class="space-y-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Name des Geschenks</label>
                    <input type="text" name="product_name" placeholder="z.B. Neue Vlog Kamera" required 
                           class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-pink-100 focus:border-pink-500 transition">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Shop-Link (Amazon etc.)</label>
                    <input type="url" name="shop_url" placeholder="https://www.amazon.de/..." required 
                           class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-pink-100 focus:border-pink-500 transition">
                </div>

                <div class="flex flex-col gap-3 pt-4">
                    <button type="submit" class="w-full py-4 bg-pink-500 text-white rounded-2xl font-black shadow-xl shadow-pink-100 hover:bg-pink-600 transition">
                        SPEICHERN & VERÖFFENTLICHEN
                    </button>
                    <button type="button" onclick="closeModal()" class="w-full py-3 text-slate-400 font-bold hover:text-slate-600 transition text-sm">
                        Abbrechen
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('addModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Scrollen verhindern
        }

        function closeModal() {
            document.getElementById('addModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    </script>

    <footer class="py-12 mt-auto text-center">
        <p class="text-[10px] font-bold text-slate-300 uppercase tracking-[0.3em]">lookder.com Creator Professional Tool</p>
    </footer>

</body>
</html>