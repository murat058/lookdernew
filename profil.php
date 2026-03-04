<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lookder.com | Creator Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Footer Fix: Sorgt dafür, dass der Footer immer unten bleibt */
        body { display: flex; flex-direction: column; min-height: 100vh; }
        main { flex: 1; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="text-2xl font-bold text-blue-600">lookder<span class="text-gray-800">.com</span></div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#" class="text-gray-600 hover:text-blue-600">Entdecken</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600">Login</a>
                    <a href="#" class="bg-blue-600 text-white px-5 py-2 rounded-full font-medium hover:bg-blue-700 transition">Registrieren</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <div class="relative w-full h-64 md:h-80 bg-gray-300">
            <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600&q=80" alt="Banner" class="w-full h-full object-cover">
            
            <div class="absolute -bottom-16 left-1/2 transform -translate-x-1/2 md:left-auto md:translate-x-0 md:ml-20">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&h=200&q=80" 
                         class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-lg object-cover">
                    <span class="absolute bottom-2 right-2 bg-green-500 w-5 h-5 border-2 border-white rounded-full"></span>
                </div>
            </div>
        </div>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="space-y-6">
                    <div>
                        <h1 class="text-3xl font-bold">Julia Bloom <i class="fas fa-check-circle text-blue-500 text-xl"></i></h1>
                        <p class="text-gray-500">@juliabloom_official</p>
                    </div>

                    <div class="flex space-x-6 text-sm py-4 border-y border-gray-100">
                        <div class="text-center">
                            <span class="block font-bold text-lg">24.5k</span>
                            <span class="text-gray-500 uppercase text-xs">Likes</span>
                        </div>
                        <div class="text-center">
                            <span class="block font-bold text-lg">142</span>
                            <span class="text-gray-500 uppercase text-xs">Videos</span>
                        </div>
                        <div class="text-center">
                            <span class="block font-bold text-lg">560</span>
                            <span class="text-gray-500 uppercase text-xs">Fotos</span>
                        </div>
                    </div>

                    <p class="text-gray-700 leading-relaxed">
                        Willkommen auf meinem offiziellen Kanal! Hier teile ich exklusive Einblicke, Behind-the-Scenes Material und tägliche Updates, die du sonst nirgendwo findest. 
                    </p>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold mb-4">Abonnieren</h3>
                        <div class="space-y-3">
                            <button class="w-full py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700">
                                1 Monat - 9,99€
                            </button>
                            <button class="w-full py-3 border border-blue-600 text-blue-600 rounded-xl font-bold hover:bg-blue-50">
                                3 Monate - 24,99€ <span class="text-xs text-green-600">(-15%)</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-4 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=40&h=40&q=80" class="w-10 h-10 rounded-full object-cover">
                                <span class="font-bold">Julia Bloom</span>
                            </div>
                            <span class="text-gray-400 text-sm">Vor 2 Stunden</span>
                        </div>
                        
                        <div class="relative group cursor-pointer">
                            <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=80" class="w-full filter blur-md grayscale">
                            <div class="absolute inset-0 flex flex-col items-center justify-center bg-black/40 text-white p-4">
                                <i class="fas fa-lock text-4xl mb-2"></i>
                                <p class="font-bold">Inhalt für Abonnenten</p>
                                <p class="text-sm">Abonniere, um diesen Post zu sehen</p>
                            </div>
                        </div>

                        <div class="p-4 border-t border-gray-50">
                            <div class="flex space-x-6 mb-4">
                                <button class="hover:text-red-500 transition"><i class="far fa-heart mr-1"></i> 1.2k</button>
                                <button class="hover:text-blue-500 transition"><i class="far fa-comment mr-1"></i> 45</button>
                                <button class="hover:text-green-500 transition"><i class="fas fa-euro-sign mr-1"></i> Tippen</button>
                            </div>
                            <div class="space-y-3">
                                <div class="flex space-x-2 text-sm">
                                    <span class="font-bold">Max_Mustermann</span>
                                    <p class="text-gray-600">Mega cooles Bild! 😍</p>
                                </div>
                                <input type="text" placeholder="Kommentar schreiben..." class="w-full bg-gray-100 border-none rounded-full px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <footer class="bg-white border-t border-gray-200 mt-20 py-10">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0 text-gray-500 text-sm">
            <div>© 2026 lookder.com - Alle Rechte vorbehalten.</div>
            <div class="flex space-x-6">
                <a href="#" class="hover:text-blue-600">Impressum</a>
                <a href="#" class="hover:text-blue-600">Datenschutz</a>
                <a href="#" class="hover:text-blue-600">AGB</a>
                <a href="#" class="hover:text-blue-600">SEO Guide</a>
            </div>
        </div>
    </footer>

</body>
</html>