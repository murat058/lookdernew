<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lookder.com | Creator Onboarding</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .animate-fade { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans min-h-screen">

    <main class="max-w-3xl mx-auto px-4 py-12">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-black italic tracking-tight">Creator <span class="text-blue-600">Onboarding</span></h1>
            <p class="text-gray-500 mt-2 italic text-sm">Vervollständige deine Daten, um Auszahlungen zu erhalten.</p>
        </div>

        <form action="process_creator.php" method="POST" class="space-y-6">
            
            <section class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-8">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-user-shield text-blue-500"></i>
                    <h2 class="font-bold text-sm uppercase tracking-wider text-gray-700">Persönliche Informationen</h2>
                </div>
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r-xl">
                    <p class="text-xs text-blue-700 leading-relaxed">
                        <i class="fas fa-info-circle mr-1"></i> 
                        <strong>Datenschutz-Hinweis:</strong> Diese Informationen werden <strong>nicht veröffentlicht</strong>. Sie dienen ausschließlich der Identitätsprüfung und der rechtlich korrekten Abwicklung deiner Auszahlungen.
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Vorname</label>
                        <input type="text" name="firstname" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Nachname</label>
                        <input type="text" name="lastname" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Vollständige Adresse</label>
                        <input type="text" name="address" placeholder="Straße, Hausnummer, PLZ, Ort" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-8">
                <h2 class="font-bold text-sm uppercase tracking-wider text-gray-700 mb-6">Auszahlungsweg</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="payout_method" value="bank" checked onclick="switchPayout('bank')" class="hidden peer">
                        <div class="p-4 border-2 border-gray-100 rounded-2xl peer-checked:border-blue-600 peer-checked:bg-blue-50 text-center transition">
                            <i class="fas fa-university mb-2 text-gray-400 peer-checked:text-blue-600"></i>
                            <p class="font-bold text-xs uppercase">Bank / IBAN</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="payout_method" value="paypal" onclick="switchPayout('paypal')" class="hidden peer">
                        <div class="p-4 border-2 border-gray-100 rounded-2xl peer-checked:border-blue-600 peer-checked:bg-blue-50 text-center transition">
                            <i class="fab fa-paypal mb-2 text-gray-400 peer-checked:text-blue-600"></i>
                            <p class="font-bold text-xs uppercase">PayPal</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="payout_method" value="other" onclick="switchPayout('other')" class="hidden peer">
                        <div class="p-4 border-2 border-gray-100 rounded-2xl peer-checked:border-blue-600 peer-checked:bg-blue-50 text-center transition">
                            <i class="fas fa-wallet mb-2 text-gray-400 peer-checked:text-blue-600"></i>
                            <p class="font-bold text-xs uppercase">Andere</p>
                        </div>
                    </label>
                </div>

                <div id="payout_container" class="space-y-4 animate-fade">
                    <div id="fields_bank" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">IBAN</label>
                            <input type="text" name="iban" placeholder="DE00 0000 0000 0000 0000 00" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">BIC (SWIFT)</label>
                            <input type="text" name="bic" placeholder="XXXXXX XX XXX" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div id="fields_paypal" class="hidden">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">PayPal E-Mail Adresse</label>
                        <input type="email" name="paypal_email" placeholder="dein-paypal@beispiel.de" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div id="fields_other" class="hidden">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Gewünschte Auszahlungsmethode & Details</label>
                        <textarea name="other_details" placeholder="Bitte nenne uns die Methode und deine Account-Details (z.B. Crypto-Wallet, Skrill etc.)" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 h-24 resize-none"></textarea>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-8">
                <div class="flex items-center justify-between mb-6">
                    <p class="font-bold text-sm uppercase tracking-wider text-gray-700">Gewerblicher Status</p>
                    <div class="flex bg-gray-100 p-1 rounded-xl">
                        <button type="button" onclick="toggleCompany(false)" id="btn_privat" class="px-4 py-1 text-xs font-bold rounded-lg bg-white shadow-sm transition">Privat</button>
                        <button type="button" onclick="toggleCompany(true)" id="btn_firma" class="px-4 py-1 text-xs font-bold text-gray-500 transition">Firma</button>
                    </div>
                </div>

                <div id="company_fields" class="hidden space-y-4 animate-fade">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="company_name" placeholder="Firmenname" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                        <input type="text" name="vat_id" placeholder="UID Nummer (z.B. DE...)" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </section>

            <button type="submit" class="w-full py-5 bg-blue-600 text-white rounded-[2rem] font-black text-lg shadow-xl shadow-blue-200 hover:bg-blue-700 transition transform hover:scale-[1.01] active:scale-95">
                Onboarding abschließen
            </button>
        </form>
    </main>

    <script>
        // Logik für Auszahlungsweg
        function switchPayout(method) {
            const methods = ['bank', 'paypal', 'other'];
            methods.forEach(m => {
                document.getElementById('fields_' + m).classList.add('hidden');
            });
            document.getElementById('fields_' + method).classList.remove('hidden');
        }

        // Logik für Firma
        function toggleCompany(isFirma) {
            const fields = document.getElementById('company_fields');
            const btnPrivat = document.getElementById('btn_privat');
            const btnFirma = document.getElementById('btn_firma');

            if(isFirma) {
                fields.classList.remove('hidden');
                btnFirma.classList.add('bg-white', 'shadow-sm');
                btnFirma.classList.remove('text-gray-500');
                btnPrivat.classList.remove('bg-white', 'shadow-sm');
                btnPrivat.classList.add('text-gray-500');
            } else {
                fields.classList.add('hidden');
                btnPrivat.classList.add('bg-white', 'shadow-sm');
                btnPrivat.classList.remove('text-gray-500');
                btnFirma.classList.remove('bg-white', 'shadow-sm');
                btnFirma.classList.add('text-gray-500');
            }
        }
    </script>

</body>
</html>