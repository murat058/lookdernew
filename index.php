<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lookder.com | Deine exklusive Creator-Plattform & Custom Content</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; scroll-behavior: smooth; }
        main { flex: 1; }
        .hero-gradient { background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); }
        .text-gradient { background: linear-gradient(to right, #2563eb, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="bg-white text-gray-900 font-sans">

    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="text-3xl font-extrabold text-blue-600 tracking-tight">lookder<span class="text-gray-900">.com</span></div>
                <div class="hidden md:flex space-x-8 items-center font-medium text-gray-600">
                    <a href="#features" class="hover:text-blue-600 transition">Features</a>
                    <a href="#how-it-works" class="hover:text-blue-600 transition">Ablauf</a>
                    <a href="#wishes" class="hover:text-blue-600 transition">Wunsch-Funktion</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="login.php" class="text-gray-600 font-medium hover:text-blue-600 px-4 py-2">Login</a>
                    <a href="register.php" class="bg-blue-600 text-white px-6 py-2.5 rounded-full font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-0.5">Jetzt starten</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero-gradient pt-20 pb-32 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-8 text-center lg:text-left">
                        <span class="inline-block px-4 py-1.5 bg-blue-100 text-blue-700 rounded-full text-xs font-black tracking-widest uppercase">
                            Premium Creator Experience
                        </span>
                        <h1 class="text-5xl md:text-7xl font-extrabold text-gray-900 leading-[1.1]">
                            Content nach <span class="text-gradient">deinen Regeln.</span>
                        </h1>
                        <p class="text-xl text-gray-600 max-w-lg mx-auto lg:mx-0 leading-relaxed">
                            Die Brücke zwischen Creator und Fan. Entdecke exklusive Abos, kaufe einzelne Highlights oder lass deine Träume durch unsere <strong>Wunsch-Funktion</strong> wahr werden.
                        </p>
                        <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                            <a href="register.php" class="px-8 py-4 bg-gray-900 text-white rounded-2xl font-bold text-lg hover:bg-black transition-all shadow-xl">Creator werden</a>
                            <a href="#wishes" class="px-8 py-4 bg-white text-gray-900 border border-gray-200 rounded-2xl font-bold text-lg hover:bg-gray-50 transition-all">Wünsche erfüllen</a>
                        </div>
                        <div class="flex items-center justify-center lg:justify-start space-x-4 text-sm text-gray-500">
                            <div class="flex -space-x-2">
                                <img src="https://i.pravatar.cc/100?img=1" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                                <img src="https://i.pravatar.cc/100?img=5" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                                <img src="https://i.pravatar.cc/100?img=9" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                            </div>
                            <p class="font-medium">Schließe dich der lookder Community an.</p>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <div class="absolute -top-10 -right-10 w-72 h-72 bg-blue-200 rounded-full blur-3xl opacity-30"></div>
                        <div class="bg-white p-4 rounded-[3rem] shadow-2xl border border-gray-50 transform -rotate-2 hover:rotate-0 transition-all duration-700">
                            <img src="https://images.unsplash.com/photo-1590650153855-d9e808231d41?auto=format&fit=crop&w=800&q=80" class="rounded-[2.5rem] shadow-inner" alt="Creator Interface">
                            <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-xl border border-gray-100 animate-bounce">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center">
                                        <i class="fas fa-magic"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold">Neuer Wunsch!</p>
                                        <p class="text-[10px] text-gray-400 italic">"Personalisiertes Video..."</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="py-24 bg-white border-y border-gray-50">
            <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-4 gap-8">
                <div class="text-center md:text-left space-y-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <h3 class="text-lg font-bold">Abo-Modelle</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Sichere dir monatlichen Zugriff auf den gesamten Content deines Lieblings-Creators.</p>
                </div>
                <div class="text-center md:text-left space-y-4">
                    <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3 class="text-lg font-bold">Einzelkäufe</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Keine Lust auf Abos? Kaufe einzelne Bilder oder Videos dauerhaft für deine Mediathek.</p>
                </div>
                <div class="text-center md:text-left space-y-4">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-wand-sparkles"></i>
                    </div>
                    <h3 class="text-lg font-bold italic">Wunsch-Funktion</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Stelle individuelle Anfragen. Du sagst was du willst, der Creator setzt es für dich um.</p>
                </div>
                <div class="text-center md:text-left space-y-4">
                    <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-shield-heart"></i>
                    </div>
                    <h3 class="text-lg font-bold">Diskreter Schutz</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Maximale Sicherheit für Creator und User durch verschlüsselte Daten & anonyme Zahlungen.</p>
                </div>
            </div>
        </section>
		
		<section id="wishlist" class="py-24 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            
            <div class="relative order-2 lg:order-1">
                <div class="absolute -inset-4 bg-pink-100/50 rounded-[3rem] blur-2xl"></div>
                <div class="relative bg-white border border-pink-100 rounded-[2.5rem] p-6 shadow-xl">
                    <h4 class="text-sm font-black text-pink-500 uppercase tracking-widest mb-6"><i class="fas fa-gift mr-2"></i> Julias Wunschliste</h4>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-100 group hover:border-pink-200 transition">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                    <i class="fas fa-camera-retro text-gray-400"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold">Vlog Kamera 4K</p>
                                    <p class="text-[10px] text-gray-400">Noch 1 Stück benötigt</p>
                                </div>
                            </div>
                            <button class="bg-pink-500 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-pink-600 shadow-md shadow-pink-100">Schenken</button>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-100 opacity-60">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm text-green-500">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold">Ringlicht Pro</p>
                                    <p class="text-[10px] text-green-500 font-bold uppercase">Bereits geschenkt!</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-gray-400 italic">von @Fan_Marc</span>
                        </div>
                    </div>
                </div>
                
                <i class="fas fa-heart text-pink-200 text-6xl absolute -top-10 -left-10 animate-pulse"></i>
            </div>

            <div class="space-y-8 order-1 lg:order-2">
                <span class="inline-block px-4 py-1.5 bg-pink-50 text-pink-600 rounded-full text-xs font-black tracking-widest uppercase">
                    Support mit Herz
                </span>
                <h2 class="text-4xl font-black leading-tight italic">Die <span class="text-pink-500 font-black">Wunschliste:</span> Schenken war nie einfacher.</h2>
                <p class="text-gray-600 text-lg leading-relaxed">
                    Creator können ihre persönlichen Favoriten – von Technik bis Fashion – direkt auf ihrem Profil listen. Fans können diese Wünsche erfüllen und dem Creator eine echte Freude bereiten.
                </p>
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-6 h-6 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center text-[10px]"><i class="fas fa-shield-alt"></i></div>
                        <p class="text-sm font-bold text-gray-700 uppercase tracking-wide">Anonym & Sicher: Keine privaten Adressen sichtbar</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-6 h-6 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center text-[10px]"><i class="fas fa-bolt"></i></div>
                        <p class="text-sm font-bold text-gray-700 uppercase tracking-wide">Direkte Benachrichtigung bei jedem Geschenk</p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

        <section id="wishes" class="py-24 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4">
                <div class="bg-white rounded-[4rem] border border-gray-100 shadow-2xl overflow-hidden flex flex-col lg:flex-row">
                    <div class="p-12 lg:p-20 lg:w-1/2 space-y-8">
                        <h2 class="text-4xl font-black italic tracking-tight">Deine Träume, <span class="text-purple-600">exklusiv realisiert.</span></h2>
                        <p class="text-gray-600 leading-relaxed">
                            Die Wunsch-Funktion ist das Herzstück der Interaktion auf lookder.com. User können personalisierte Anfragen senden – egal ob ein spezielles Foto, ein Video mit Namensnennung oder ein individuelles Thema.
                        </p>
                        <ul class="space-y-4">
                            <li class="flex items-center space-x-3 font-bold text-sm">
                                <i class="fas fa-check-circle text-green-500"></i>
                                <span>Direkter Dialog mit dem Creator</span>
                            </li>
                            <li class="flex items-center space-x-3 font-bold text-sm">
                                <i class="fas fa-check-circle text-green-500"></i>
                                <span>Sichere Zahlungsabwicklung nach Annahme</span>
                            </li>
                            <li class="flex items-center space-x-3 font-bold text-sm">
                                <i class="fas fa-check-circle text-green-500"></i>
                                <span>Individuelle Preise je nach Aufwand</span>
                            </li>
                        </ul>
                        <a href="register.php" class="inline-block px-8 py-4 bg-purple-600 text-white rounded-2xl font-bold hover:bg-purple-700 shadow-xl shadow-purple-100 transition-all">
                            Ersten Wunsch senden
                        </a>
                    </div>
                    <div class="lg:w-1/2 bg-purple-600 flex items-center justify-center p-12 relative overflow-hidden">
                        <div class="relative z-10 space-y-4 w-full max-w-sm">
                            <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/20 text-white transform -translate-x-6">
                                <p class="text-xs opacity-70">User @Fan123 fragt an:</p>
                                <p class="text-sm font-bold">"Kannst du ein Video in diesem Kleid machen?"</p>
                            </div>
                            <div class="bg-white/20 backdrop-blur-md p-4 rounded-2xl border border-white/20 text-white transform translate-x-6 text-right">
                                <p class="text-xs opacity-70">Creator Antwort:</p>
                                <p class="text-sm font-bold">"Klar! Kostet 45€ - Deal?"</p>
                            </div>
                            <div class="bg-green-500 p-4 rounded-2xl text-white font-bold text-center shadow-lg">
                                <i class="fas fa-check-circle mr-2"></i> Wunsch akzeptiert & bezahlt
                            </div>
                        </div>
                        <div class="absolute inset-0 opacity-20">
                            <i class="fas fa-star text-[300px] text-white absolute -bottom-20 -right-20"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24">
            <div class="max-w-4xl mx-auto px-4 text-center space-y-8">
                <h2 class="text-4xl font-extrabold">Werde Teil der <span class="text-blue-600 italic">neuen Ära</span> der Creator Economy.</h2>
                <p class="text-gray-500 text-lg italic leading-relaxed">Egal ob du deine Leidenschaft monetarisieren willst oder als Fan den direkten Draht suchst – lookder.com ist dein Zuhause.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <div class="p-6 bg-gray-50 rounded-[2rem] border border-gray-100 flex-1">
                        <h4 class="font-bold mb-2">Für Creator</h4>
                        <p class="text-xs text-gray-500 mb-4 italic">Behalte 80% deiner Einnahmen und wachse stetig.</p>
                        <a href="register.php" class="text-blue-600 font-black hover:underline">Jetzt Profil starten →</a>
                    </div>
                    <div class="p-6 bg-gray-50 rounded-[2rem] border border-gray-100 flex-1">
                        <h4 class="font-bold mb-2">Für Fans</h4>
                        <p class="text-xs text-gray-500 mb-4 italic">Exklusiver Content, den es nirgendwo sonst gibt.</p>
                        <a href="explore.php" class="text-blue-600 font-black hover:underline">Creator entdecken →</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-gray-900 text-gray-400 py-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-16 border-b border-gray-800 pb-16">
                <div class="col-span-1 md:col-span-1">
                    <div class="text-3xl font-extrabold text-white mb-6 tracking-tighter italic">lookder<span class="text-blue-500">.com</span></div>
                    <p class="text-sm leading-relaxed opacity-70 italic">Monetarisiere deine Kreativität und verbinde dich mit deinen treuesten Fans auf einer sichereren, diskreten Plattform.</p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-8 uppercase text-xs tracking-[0.2em]">Entdecken</h4>
                    <ul class="space-y-4 text-sm font-medium">
                        <li><a href="#" class="hover:text-white transition">Top Creator</a></li>
                        <li><a href="#" class="hover:text-white transition">Wunsch-Liste</a></li>
                        <li><a href="#" class="hover:text-white transition">Neuankömmlinge</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-8 uppercase text-xs tracking-[0.2em]">Support</h4>
                    <ul class="space-y-4 text-sm font-medium">
                        <li><a href="#" class="hover:text-white transition">Hilfe-Center</a></li>
                        <li><a href="#" class="hover:text-white transition">Sicherheitstipps</a></li>
                        <li><a href="#" class="hover:text-white transition">Kontakt</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-8 uppercase text-xs tracking-[0.2em]">Stay Connected</h4>
                    <div class="flex space-x-4 mb-8">
                        <a href="#" class="w-12 h-12 bg-gray-800 rounded-2xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-xl"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-12 h-12 bg-gray-800 rounded-2xl flex items-center justify-center hover:bg-pink-600 hover:text-white transition shadow-xl"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="pt-10 flex flex-col md:flex-row justify-between items-center text-[10px] font-bold uppercase tracking-widest">
                <p>© 2026 lookder.com - Built for the future of creator economy.</p>
                <div class="flex space-x-8 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition">Impressum</a>
                    <a href="#" class="hover:text-white transition">Datenschutz</a>
                    <a href="#" class="hover:text-white transition">AGB</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>