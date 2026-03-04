<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lookder.com | Account erstellen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .auth-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .bg-pattern {
            background-color: #f8fafc;
            background-image: radial-gradient(#3b82f6 0.5px, transparent 0.5px), radial-gradient(#3b82f6 0.5px, #f8fafc 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            opacity: 0.1;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans min-h-screen flex flex-col">

    <div class="fixed inset-0 bg-pattern -z-10"></div>

    <header class="p-6 text-center">
        <a href="index.html" class="text-3xl font-extrabold text-blue-600 tracking-tight">lookder<span class="text-gray-900">.com</span></a>
    </header>

    <main class="flex-grow flex items-center justify-center px-4 pb-12">
        <div class="max-w-md w-full">
            
            <div class="auth-card p-8 rounded-[2.5rem] shadow-2xl border border-white">
                
                <div class="flex justify-center mb-8 bg-gray-100 p-1.5 rounded-2xl">
                    <button class="flex-1 py-2 text-sm font-bold rounded-xl bg-white shadow-sm text-blue-600">Registrieren</button>
                    <button onclick="window.location.href='#login'" class="flex-1 py-2 text-sm font-bold text-gray-500 hover:text-gray-700 transition">Login</button>
                </div>

                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-900">Erstelle dein Konto</h1>
                    <p class="text-gray-500 text-sm mt-2">Werde Teil der exklusiven Creator-Community.</p>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-8">
                    <button class="flex items-center justify-center py-3 border border-gray-200 rounded-2xl hover:bg-gray-50 transition text-sm font-medium">
                        <img src="https://www.svgrepo.com/show/355037/google.svg" class="w-5 h-5 mr-2"> Google
                    </button>
                    <button class="flex items-center justify-center py-3 border border-gray-200 rounded-2xl hover:bg-gray-50 transition text-sm font-medium">
                        <i class="fab fa-twitter text-blue-400 text-lg mr-2"></i> Twitter
                    </button>
                </div>

                <div class="relative flex py-5 items-center">
                    <div class="flex-grow border-t border-gray-200"></div>
                    <span class="flex-shrink mx-4 text-gray-400 text-xs uppercase tracking-widest">Oder per E-Mail</span>
                    <div class="flex-grow border-t border-gray-200"></div>
                </div>

                <form action="#" class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Benutzername</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 text-sm">@</span>
                            <input type="text" placeholder="deinname" class="w-full pl-8 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">E-Mail Adresse</label>
                        <input type="email" placeholder="name@beispiel.de" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Passwort</label>
                        <div class="relative">
                            <input type="password" placeholder="••••••••" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-sm">
                            <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-blue-600">
                                <i class="far fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-start mt-2">
                        <div class="flex items-center h-5">
                            <input type="checkbox" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </div>
                        <label class="ml-3 text-xs text-gray-500 leading-normal">
                            Ich akzeptiere die <a href="#" class="text-blue-600 font-bold hover:underline">AGB</a> und die <a href="#" class="text-blue-600 font-bold hover:underline">Datenschutzerklärung</a>.
                        </label>
                    </div>

                    <button class="w-full py-4 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 shadow-xl shadow-blue-200 transition-all transform hover:-translate-y-0.5 mt-2">
                        Kostenlos Registrieren
                    </button>
                </form>

                <p class="text-center text-sm text-gray-600 mt-8">
                    Du hast schon ein Konto? <a href="#login" class="text-blue-600 font-bold hover:underline">Hier anmelden</a>
                </p>
            </div>

            <div class="text-center mt-6">
                <a href="#forgot" class="text-sm text-gray-500 hover:text-blue-600 transition">Passwort vergessen?</a>
            </div>

        </div>
    </main>

    <footer class="p-6 text-center text-gray-400 text-xs">
        <div class="flex justify-center space-x-4 mb-2">
            <a href="#" class="hover:text-gray-600">Hilfe</a>
            <a href="#" class="hover:text-gray-600">Impressum</a>
            <a href="#" class="hover:text-gray-600">Datenschutz</a>
        </div>
        &copy; 2026 lookder.com
    </footer>

</body>
</html>