<?php
// Simulation der Benutzerdaten aus der Session/Datenbank
$is_creator = false; // Auf false setzen, um die Ansicht für normale User zu sehen
$user_name = "Max Mustermann";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lookder.com | Mein Bereich</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-900 font-sans min-h-screen flex flex-col">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-6">
                    <span class="text-2xl font-bold text-blue-600">lookder</span>
                    <div class="hidden md:flex space-x-6">
                        <a href="userpanel.php" class="text-sm font-bold text-blue-600 border-b-2 border-blue-600 pb-5 mt-5">Übersicht</a>
                        <a href="explore.php" class="text-sm font-medium text-gray-500 hover:text-blue-600 transition pb-5 mt-5">Entdecken</a>
                        
                        <?php if($is_creator): ?>
                            <a href="creator_dashboard.php" class="text-sm font-bold text-purple-600 hover:text-purple-700 transition pb-5 mt-5">
                                <i class="fas fa-bolt mr-1"></i> Creator Studio
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="p-2 text-gray-400 hover:text-blue-600 transition"><i class="far fa-envelope text-xl"></i></button>
                    <div class="flex items-center space-x-3 bg-gray-50 px-3 py-1.5 rounded-2xl border border-gray-100">
                        <span class="text-xs font-bold hidden sm:block"><?php echo $user_name; ?></span>
                        <img src="https://i.pravatar.cc/100?img=12" class="w-8 h-8 rounded-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            
            <div class="bg-white rounded-[2rem] p-8 border <?php echo $is_creator ? 'border-purple-100' : 'border-blue-100'; ?> shadow-sm mb-10 flex flex-col md:flex-row justify-between items-center relative overflow-hidden">
                <div class="relative z-10 text-center md:text-left">
                    <?php if($is_creator): ?>
                        <h2 class="text-2xl font-black text-gray-900 mb-2">Willkommen zurück, Creator!</h2>
                        <p class="text-gray-500 text-sm">Verwalte deine Inhalte und sieh dir deine Statistiken an.</p>
                    <?php else: ?>
                        <h2 class="text-2xl font-black text-gray-900 mb-2">Bereit für deine eigenen Fans?</h2>
                        <p class="text-gray-500 text-sm">Lade Content hoch und starte dein eigenes Business auf lookder.</p>
                    <?php endif; ?>
                </div>

                <?php if($is_creator): ?>
                    <a href="creator_dashboard.php" class="mt-6 md:mt-0 relative z-10 bg-purple-600 text-white px-8 py-3.5 rounded-2xl font-bold hover:bg-purple-700 transition-all shadow-lg shadow-purple-200 flex items-center">
                        <i class="fas fa-tachometer-alt mr-2"></i> Zum Creator Studio
                    </a>
                <?php else: ?>
                    <a href="become_creator.php" class="mt-6 md:mt-0 relative z-10 bg-blue-600 text-white px-8 py-3.5 rounded-2xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center">
                        <i class="fas fa-rocket mr-2"></i> Creator-Profil erstellen
                    </a>
                <?php endif; ?>

                <div class="absolute right-0 top-0 opacity-5 pointer-events-none">
                    <i class="fas <?php echo $is_creator ? 'fa-chart-line' : 'fa-rocket'; ?> text-[120px] -rotate-12 translate-x-10"></i>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                
                <div class="lg:col-span-3 space-y-1">
                    <a href="userpanel.php" class="flex items-center space-x-3 px-5 py-3.5 bg-blue-50 text-blue-600 rounded-2xl font-bold">
                        <i class="fas fa-home"></i> <span>Dashboard</span>
                    </a>
                    <a href="abos.php" class="flex items-center space-x-3 px-5 py-3.5 text-gray-500 hover:bg-white rounded-2xl transition">
                        <i class="fas fa-users"></i> <span>Abos</span>
                    </a>
                    <a href="purchases.php" class="flex items-center space-x-3 px-5 py-3.5 text-gray-500 hover:bg-white rounded-2xl transition">
                        <i class="fas fa-play-circle"></i> <span>Meine Käufe</span>
                    </a>
                    
                    <?php if($is_creator): ?>
                        <div class="my-4 border-t border-gray-100 pt-4">
                            <p class="px-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Creator Tools</p>
                            <a href="creator_settings.php" class="flex items-center space-x-3 px-5 py-3.5 text-purple-600 hover:bg-purple-50 rounded-2xl transition font-medium">
                                <i class="fas fa-cog"></i> <span>Creator Einstellungen</span>
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="my-4 border-t border-gray-200 pt-4"></div>
                    <a href="settings.php" class="flex items-center space-x-3 px-5 py-3.5 text-gray-500 hover:bg-white rounded-2xl transition">
                        <i class="fas fa-user-circle"></i> <span>Profil Einstellungen</span>
                    </a>
                    <a href="logout.php" class="flex items-center space-x-3 px-5 py-3.5 text-red-500 hover:bg-red-50 rounded-2xl transition">
                        <i class="fas fa-sign-out-alt"></i> <span>Abmelden</span>
                    </a>
                </div>

                <div class="lg:col-span-9 space-y-8">
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white p-6 rounded-[1.5rem] border border-gray-100 shadow-sm">
                            <div class="text-blue-500 mb-2"><i class="fas fa-star text-xl"></i></div>
                            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Aktive Abos</p>
                            <p class="text-3xl font-black mt-1">4</p>
                        </div>
                        <div class="bg-white p-6 rounded-[1.5rem] border border-gray-100 shadow-sm">
                            <div class="text-purple-500 mb-2"><i class="fas fa-unlock-alt text-xl"></i></div>
                            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Freigeschaltet</p>
                            <p class="text-3xl font-black mt-1">28</p>
                        </div>
                        <div class="bg-white p-6 rounded-[1.5rem] border border-gray-100 shadow-sm">
                            <div class="text-green-500 mb-2"><i class="fas fa-check-circle text-xl"></i></div>
                            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Status</p>
                            <p class="text-xl font-black mt-1 flex items-center">Verifiziert</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
                        <div class="px-8 py-6 border-b border-gray-50 flex justify-between items-center">
                            <h3 class="font-bold text-lg">Zuletzt freigeschaltet</h3>
                            <a href="purchases.php" class="text-blue-600 text-sm font-bold hover:underline">Mediathek öffnen</a>
                        </div>
                        <div class="p-8">
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                <div class="aspect-square bg-gray-200 rounded-2xl overflow-hidden group relative cursor-pointer">
                                    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=300" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition"></div>
                                </div>
                                <div class="aspect-square bg-gray-200 rounded-2xl overflow-hidden group relative cursor-pointer">
                                    <img src="https://images.unsplash.com/photo-1529139513055-07f902440b6c?auto=format&fit=crop&w=300" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                </div>
                                <div class="aspect-square bg-gray-200 rounded-2xl overflow-hidden group relative cursor-pointer">
                                    <img src="https://images.unsplash.com/photo-1481349518771-20055b2a7b24?auto=format&fit=crop&w=300" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                </div>
                                <div class="aspect-square border-2 border-dashed border-gray-200 rounded-2xl flex items-center justify-center text-gray-300 hover:border-blue-200 hover:text-blue-200 cursor-pointer transition">
                                    <i class="fas fa-plus text-2xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-400 text-xs">
            &copy; 2026 lookder.com — Unified Panel
        </div>
    </footer>

</body>
</html>