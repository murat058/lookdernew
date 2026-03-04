<?php
// Beispiel-Daten für Einzelkäufe
$purchases = [
    ['id' => 1, 'type' => 'video', 'title' => 'Yoga Morning Routine', 'creator' => 'Julia Bloom', 'date' => '01.03.2026', 'price' => '4,99€', 'thumb' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=300'],
    ['id' => 2, 'type' => 'photo', 'title' => 'Beach Vibes Set', 'creator' => 'Marc Fit', 'date' => '25.02.2026', 'price' => '2,50€', 'thumb' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=300'],
    ['id' => 3, 'type' => 'video', 'title' => 'Behind the Scenes', 'creator' => 'Julia Bloom', 'date' => '15.02.2026', 'price' => '9,99€', 'thumb' => 'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=300'],
];

// Einfache Filter-Logik (Simulation)
$filter_type = $_GET['type'] ?? 'all';
$search_creator = $_GET['creator'] ?? '';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lookder.com | Meine Käufe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-900 font-sans min-h-screen">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="dashboard.php" class="text-2xl font-black text-blue-600">lookder</a>
            <div class="flex items-center space-x-4">
                <span class="text-sm font-bold text-gray-400">Einzelkäufe</span>
                <img src="https://i.pravatar.cc/100?img=12" class="w-8 h-8 rounded-full border">
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-10">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
                <h1 class="text-3xl font-black italic mb-2">Meine <span class="text-blue-600">Käufe</span></h1>
                <p class="text-gray-500 text-sm">Alle Medien, die du dauerhaft freigeschaltet hast.</p>
            </div>

            <form method="GET" class="flex flex-wrap gap-3">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-3.5 text-gray-400 text-sm"></i>
                    <input type="text" name="creator" placeholder="Creator suchen..." value="<?php echo htmlspecialchars($search_creator); ?>" 
                           class="pl-10 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition w-48">
                </div>
                
                <select name="type" onchange="this.form.submit()" class="px-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm font-bold focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer">
                    <option value="all" <?php if($filter_type == 'all') echo 'selected'; ?>>Alle Typen</option>
                    <option value="photo" <?php if($filter_type == 'photo') echo 'selected'; ?>>Fotos</option>
                    <option value="video" <?php if($filter_type == 'video') echo 'selected'; ?>>Videos</option>
                </select>

                <?php if($filter_type != 'all' || !empty($search_creator)): ?>
                    <a href="purchases.php" class="p-3 bg-red-50 text-red-500 rounded-2xl hover:bg-red-100 transition" title="Filter zurücksetzen">
                        <i class="fas fa-times"></i>
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach($purchases as $item): ?>
                <div class="group bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="relative aspect-[4/5] overflow-hidden bg-gray-200">
                        <img src="<?php echo $item['thumb']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        
                        <div class="absolute top-4 left-4 bg-black/50 backdrop-blur-md text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">
                            <?php if($item['type'] == 'video'): ?>
                                <i class="fas fa-play mr-1"></i> Video
                            <?php else: ?>
                                <i class="fas fa-camera mr-1"></i> Foto
                            <?php endif; ?>
                        </div>

                        <div class="absolute inset-0 bg-blue-600/20 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                            <button class="bg-white text-blue-600 w-12 h-12 rounded-full shadow-lg flex items-center justify-center transform scale-75 group-hover:scale-100 transition duration-300">
                                <i class="fas <?php echo $item['type'] == 'video' ? 'fa-play pl-1' : 'fa-expand'; ?> text-lg"></i>
                            </button>
                        </div>
                    </div>

                    <div class="p-5">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="font-bold text-gray-900 leading-tight group-hover:text-blue-600 transition"><?php echo $item['title']; ?></h3>
                                <p class="text-xs text-gray-400 mt-1">Gekauft am <?php echo $item['date']; ?></p>
                            </div>
                            <span class="text-xs font-black text-gray-300"><?php echo $item['price']; ?></span>
                        </div>
                        
                        <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-[10px] font-bold text-blue-600">
                                    <?php echo substr($item['creator'], 0, 1); ?>
                                </div>
                                <span class="text-xs font-bold text-gray-600"><?php echo $item['creator']; ?></span>
                            </div>
                            <button class="text-gray-400 hover:text-blue-600 transition text-sm">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if(empty($purchases)): ?>
            <div class="text-center py-32 bg-white rounded-[3rem] border border-dashed border-gray-200">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-folder-open text-3xl text-gray-200"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800">Noch keine Einzelkäufe</h2>
                <p class="text-gray-400 text-sm mt-2">Medien, die du außerhalb eines Abos kaufst, erscheinen hier.</p>
            </div>
        <?php endif; ?>

    </main>

    <footer class="py-10 text-center text-gray-300 text-[10px] uppercase tracking-widest">
        lookder.com — Secure Digital Assets
    </footer>

</body>
</html>