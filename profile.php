<?php
// Simulation der Creator-Profil-Daten
$creator = [
    'name' => 'Julia Bloom',
    'username' => 'juliabloom_official',
    'bio' => 'Willkommen in meiner privaten Welt! 🌸 Exklusive Einblicke, die du nirgendwo sonst siehst.',
    'likes' => '42.5k',
];

// Die Tarife
$plans = [
    ['months' => 1, 'price' => '9,90', 'total' => '9,90', 'discount' => '0'],
    ['months' => 6, 'price' => '3,98', 'total' => '23,90', 'discount' => '60'],
    ['months' => 12, 'price' => '6,66', 'total' => '80,00', 'discount' => '33']
];

// Wunschliste (Amazon-Links etc.)
$wishlist = [
    ['name' => 'Vlog Kamera 4K', 'url' => 'https://amazon.de/...', 'icon' => 'fa-camera'],
    ['name' => 'Studio Licht-Set', 'url' => 'https://amazon.de/...', 'icon' => 'fa-lightbulb'],
    ['name' => 'Designer Kleid (Rot)', 'url' => 'https://shop.de/...', 'icon' => 'fa-shirt']
];

// Beispiel-Posts
$posts = [
    ['id' => 1, 'type' => 'Abo', 'price' => null, 'img' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=800'],
    ['id' => 2, 'type' => 'Einzelkauf', 'price' => '14,99', 'img' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=800']
];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $creator['name']; ?> | Profil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .blur-media { filter: blur(35px) brightness(0.6); }
        .modal-active { display: flex !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .animate-pop { animation: pop 0.3s ease-out; }
        @keyframes pop { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    </style>
</head>
<body class="bg-white text-slate-900 font-sans flex flex-col min-h-screen">

    <nav class="bg-white/90 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-black text-blue-600 italic tracking-tighter">lookder</a>
            <div class="flex items-center space-x-4">
                <a href="login.php" class="text-sm font-bold text-gray-400">Login</a>
                <a href="register.php" class="bg-blue-600 text-white px-5 py-2 rounded-full font-bold text-sm shadow-lg shadow-blue-100">Registrieren</a>
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        <div class="relative w-full h-[350px] bg-slate-200">
            <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600" class="w-full h-full object-cover">
            <div class="absolute top-6 right-6 bg-black/20 backdrop-blur-xl px-4 py-2 rounded-2xl border border-white/20 text-white">
                <p class="text-[10px] font-black uppercase tracking-widest opacity-80">Gesamt Likes</p>
                <p class="text-xl font-black italic"><i class="fas fa-heart mr-1 text-red-500"></i> <?php echo $creator['likes']; ?></p>
            </div>
        </div>

        <div class="max-w-6xl mx-auto px-4">
            <div class="relative flex flex-col items-center -mt-24 mb-12">
                <div class="w-44 h-44 rounded-[3.5rem] p-1.5 bg-white shadow-2xl">
                    <img src="https://i.pravatar.cc/300?img=5" class="w-full h-full rounded-[3.2rem] object-cover border-4 border-white">
                </div>
                <div class="text-center mt-6">
                    <h1 class="text-4xl font-black italic uppercase tracking-tighter"><?php echo $creator['name']; ?> <i class="fas fa-check-circle text-blue-500 text-xl ml-1"></i></h1>
                    <p class="text-blue-600 font-black tracking-[0.2em] text-[10px] uppercase italic">@<?php echo $creator['username']; ?></p>
                    <p class="max-w-xl text-slate-500 mt-4 font-medium italic">"<?php echo $creator['bio']; ?>"</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 pb-20">
                
                <div class="lg:col-span-8 space-y-8">
                    <div class="flex space-x-8 border-b border-gray-100 mb-8">
                        <button class="pb-4 border-b-2 border-blue-600 font-black italic text-sm">POSTS</button>
                        <button class="pb-4 text-gray-400 font-bold text-sm hover:text-blue-600 transition">MEDIA</button>
                    </div>

                    <?php foreach($posts as $post): ?>
                    <div class="bg-white rounded-[3rem] border border-gray-100 shadow-sm overflow-hidden">
                        <div class="relative aspect-video">
                            <img src="<?php echo $post['img']; ?>" class="w-full h-full object-cover blur-media">
                            <div class="absolute inset-0 flex flex-col items-center justify-center bg-black/40 text-white p-6 text-center">
                                <i class="fas fa-lock text-3xl mb-4 opacity-50"></i>
                                
                                <?php if($post['type'] == 'Abo'): ?>
                                    <h4 class="text-lg font-black italic mb-4 uppercase tracking-tight">Abonnieren zum Sehen</h4>
                                    <button onclick="openSubModal()" class="bg-blue-600 px-10 py-4 rounded-2xl font-black shadow-xl hover:scale-105 transition">
                                        ABONNIEREN
                                    </button>
                                <?php else: ?>
                                    <h4 class="text-lg font-black italic mb-4 uppercase tracking-tight">Post freischalten</h4>
                                    <button class="bg-white text-slate-900 px-10 py-4 rounded-2xl font-black shadow-xl hover:scale-105 transition uppercase">
                                        Freischalten für <?php echo $post['price']; ?>€
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="lg:col-span-4 space-y-6">
                    
                    <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-2xl sticky top-24">
                        <h3 class="text-xl font-black italic mb-6 uppercase tracking-tight text-blue-400">Monthly Access</h3>
                        <div class="space-y-3">
                            <?php foreach($plans as $plan): ?>
                            <button onclick="openSubModal()" class="w-full flex items-center justify-between p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition group">
                                <div class="text-left">
                                    <p class="text-xs font-bold"><?php echo $plan['months']; ?> Monat<?php echo $plan['months'] > 1 ? 'e' : ''; ?></p>
                                    <p class="text-lg font-black"><?php echo $plan['total']; ?> €</p>
                                </div>
                                <?php if($plan['discount'] > 0): ?>
                                    <span class="bg-green-500 text-[10px] font-black px-2 py-1 rounded-lg uppercase">-<?php echo $plan['discount']; ?>%</span>
                                <?php endif; ?>
                            </button>
                            <?php endforeach; ?>
                        </div>

                        <div class="mt-10 pt-8 border-t border-white/10">
                            <div class="flex items-center justify-between mb-6">
                                <h4 class="text-pink-500 font-black text-xs uppercase tracking-[0.2em]">Support my Dreams</h4>
                                <i class="fas fa-gift text-pink-500/50"></i>
                            </div>
                            <div class="space-y-3">
                                <?php foreach($wishlist as $item): ?>
                                <a href="<?php echo $item['url']; ?>" target="_blank" class="flex items-center justify-between p-4 bg-white/5 rounded-2xl border border-white/10 hover:bg-pink-500/10 hover:border-pink-500/30 transition group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-pink-500/10 rounded-lg flex items-center justify-center text-pink-500 text-xs">
                                            <i class="fas <?php echo $item['icon']; ?>"></i>
                                        </div>
                                        <span class="text-xs font-bold group-hover:text-pink-400 transition"><?php echo $item['name']; ?></span>
                                    </div>
                                    <i class="fas fa-external-link-alt text-[10px] opacity-20 group-hover:opacity-100 transition"></i>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <p class="text-center text-[10px] text-gray-500 font-bold uppercase mt-8 tracking-widest italic opacity-40 italic">Abrechnung via lookder Secure</p>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <div id="subModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-lg" onclick="closeSubModal()"></div>
        <div class="relative bg-white w-full max-w-lg rounded-[3.5rem] p-10 md:p-14 shadow-2xl animate-pop">
            <button onclick="closeSubModal()" class="absolute top-10 right-10 text-slate-300 hover:text-slate-900 transition"><i class="fas fa-times text-2xl"></i></button>
            
            <div class="text-center mb-10">
                <h3 class="text-3xl font-black italic uppercase tracking-tighter">Wähle dein Paket</h3>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mt-2">Exklusiver Zugang zu <?php echo $creator['name']; ?></p>
            </div>

            <div class="space-y-4">
                <?php foreach($plans as $plan): ?>
                <label class="relative flex items-center justify-between p-6 bg-slate-50 border-2 border-transparent rounded-[2.5rem] cursor-pointer hover:border-blue-200 transition has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                    <input type="radio" name="plan_select" class="absolute opacity-0">
                    <div class="flex items-center space-x-5">
                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-sm text-blue-600 text-xl font-black">
                            <?php echo $plan['months']; ?>
                        </div>
                        <div>
                            <p class="font-black italic text-lg"><?php echo $plan['months']; ?> Monat<?php echo $plan['months'] > 1 ? 'e' : ''; ?></p>
                            <p class="text-xs text-slate-400 font-bold uppercase tracking-widest"><?php echo $plan['total']; ?> € einmalig</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-black text-blue-600 text-xl"><?php echo $plan['price']; ?>€</p>
                        <p class="text-[10px] font-bold text-slate-300 uppercase">Pro Monat</p>
                    </div>
                </label>
                <?php endforeach; ?>
            </div>

            <button class="w-full mt-10 py-6 bg-blue-600 text-white rounded-[2.5rem] font-black text-xl shadow-2xl shadow-blue-200 hover:bg-blue-700 transition transform hover:-translate-y-1">
                JETZT BEZAHLEN
            </button>
        </div>
    </div>

    <footer class="bg-slate-900 text-gray-500 py-12 text-center text-[10px] font-bold uppercase tracking-[0.5em]">
        © 2026 lookder.com — Empowering Creators
    </footer>

    <script>
        function openSubModal() {
            document.getElementById('subModal').classList.add('modal-active');
            document.body.style.overflow = 'hidden';
        }
        function closeSubModal() {
            document.getElementById('subModal').classList.remove('modal-active');
            document.body.style.overflow = 'auto';
        }
    </script>

</body>
</html>