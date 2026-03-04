<?php
// Simulation der aktuellen Creator-Daten (Stammdaten & Business)
$creator = [
    'first_name' => 'Julia',
    'last_name' => 'Bloom',
    'street' => 'Musterstraße 12',
    'zip' => '12345',
    'city' => 'Berlin',
    'country' => 'Deutschland',
    'birth_date' => '1995-05-20',
    'sub_1' => '9.90',
    'sub_6' => '49.90',
    'sub_12' => '89.00',
    'dm_enabled' => 'paid', // 'free' oder 'paid'
    'dm_price' => '5.00',
    'payout_method' => 'bank' // 'bank', 'paypal', 'other'
];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creator Einstellungen | lookder.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .input-focus:focus { border-color: #2563eb; ring: 2px; ring-color: #dbeafe; }
        .payout-section { transition: all 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen pb-20">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-5xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="creator_dashboard.php" class="text-3xl font-black text-blue-600 italic tracking-tighter">lookder</a>
                <span class="h-6 w-px bg-slate-200 hidden md:block"></span>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest hidden md:block italic">Settings & Business</span>
            </div>
            <a href="creator_dashboard.php" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-2.5 rounded-2xl text-xs font-black transition uppercase">
                <i class="fas fa-chevron-left mr-2"></i> Dashboard
            </a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-12">
        <header class="mb-12">
            <h1 class="text-4xl font-black italic uppercase tracking-tighter">Deine <span class="text-blue-600">Einstellungen</span></h1>
            <p class="text-slate-500 font-medium mt-2">Verwalte deine Identität, deine Tarife und wie du bezahlt wirst.</p>
        </header>

        <form action="save_settings.php" method="POST" class="space-y-10">
            
            <div class="bg-white rounded-[3rem] p-8 md:p-12 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-black italic uppercase tracking-tight"><i class="fas fa-id-card text-blue-500 mr-3"></i> Profil-Konfiguration</h3>
                    <div class="flex items-center text-green-500 text-[10px] font-black uppercase tracking-widest bg-green-50 px-3 py-1 rounded-full">
                        <i class="fas fa-lock mr-2"></i> Nur für Admin sichtbar
                    </div>
                </div>

                <div class="bg-blue-50 rounded-[2rem] p-6 mb-10 border border-blue-100 flex items-start space-x-4">
                    <i class="fas fa-info-circle text-blue-600 mt-1"></i>
                    <p class="text-xs text-blue-800 leading-relaxed font-medium">
                        Deine Adresse und dein Geburtsdatum werden <strong>nicht veröffentlicht</strong>. Diese Angaben dienen ausschließlich der Identitätsprüfung und der Auszahlung deiner Einnahmen.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Vorname</label>
                        <input type="text" value="<?php echo $creator['first_name']; ?>" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 font-bold focus:ring-2 focus:ring-blue-100 outline-none transition">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nachname</label>
                        <input type="text" value="<?php echo $creator['last_name']; ?>" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 font-bold focus:ring-2 focus:ring-blue-100 outline-none transition">
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Straße & Hausnummer</label>
                        <input type="text" value="<?php echo $creator['street']; ?>" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 font-bold focus:ring-2 focus:ring-blue-100 outline-none transition">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">PLZ & Ort</label>
                        <div class="flex gap-4">
                            <input type="text" value="<?php echo $creator['zip']; ?>" class="w-1/3 bg-slate-50 border border-slate-100 rounded-2xl px-4 py-4 font-bold text-center">
                            <input type="text" value="<?php echo $creator['city']; ?>" class="w-2/3 bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 font-bold">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Land</label>
                        <input type="text" value="<?php echo $creator['country']; ?>" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 font-bold">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Geburtsdatum</label>
                        <input type="date" value="<?php echo $creator['birth_date']; ?>" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 font-bold">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[3rem] p-8 md:p-12 shadow-sm border border-slate-100">
                <h3 class="text-xl font-black italic uppercase tracking-tight mb-10"><i class="fas fa-tags text-purple-500 mr-3"></i> Tarife & Nachrichten</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                    <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3 text-center">1 Monat (Pflicht*)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-slate-300">€</span>
                            <input type="number" step="0.01" value="<?php echo $creator['sub_1']; ?>" required class="w-full bg-white border border-slate-200 rounded-xl pl-10 pr-4 py-3 font-black text-lg focus:ring-2 focus:ring-blue-100">
                        </div>
                    </div>
                    <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3 text-center">6 Monate</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-slate-300">€</span>
                            <input type="number" step="0.01" value="<?php echo $creator['sub_6']; ?>" class="w-full bg-white border border-slate-200 rounded-xl pl-10 pr-4 py-3 font-black text-lg">
                        </div>
                    </div>
                    <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3 text-center">12 Monate</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-slate-300">€</span>
                            <input type="number" step="0.01" value="<?php echo $creator['sub_12']; ?>" class="w-full bg-white border border-slate-200 rounded-xl pl-10 pr-4 py-3 font-black text-lg">
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-50 pt-10">
    <h4 class="text-sm font-black uppercase italic tracking-widest mb-6">Private Nachrichten (DMs)</h4>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <label class="cursor-pointer">
            <input type="radio" name="dm_type" value="free" <?php echo $creator['dm_enabled'] == 'free' ? 'checked' : ''; ?> onchange="toggleDMField(false)" class="hidden peer">
            <div class="p-6 bg-slate-50 border-2 border-transparent rounded-[2rem] text-center peer-checked:border-blue-600 peer-checked:bg-blue-50 transition">
                <span class="block font-black text-sm uppercase italic">Gratis</span>
                <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">Alle Fans können schreiben</span>
            </div>
        </label>
        
        <label class="cursor-pointer">
            <input type="radio" name="dm_type" value="paid" <?php echo $creator['dm_enabled'] == 'paid' ? 'checked' : ''; ?> onchange="toggleDMField(true)" class="hidden peer">
            <div class="p-6 bg-slate-50 border-2 border-transparent rounded-[2rem] text-center peer-checked:border-blue-600 peer-checked:bg-blue-50 transition">
                <span class="block font-black text-sm uppercase italic">Bezahlt</span>
                <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">Fans zahlen pro Nachricht</span>
            </div>
        </label>

        <label class="cursor-pointer">
            <input type="radio" name="dm_type" value="disabled" <?php echo $creator['dm_enabled'] == 'disabled' ? 'checked' : ''; ?> onchange="toggleDMField(false)" class="hidden peer">
            <div class="p-6 bg-slate-50 border-2 border-transparent rounded-[2rem] text-center peer-checked:border-red-500 peer-checked:bg-red-50 transition">
                <span class="block font-black text-sm uppercase italic text-red-500">Deaktiviert</span>
                <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">Keine Nachrichten möglich</span>
            </div>
        </label>
    </div>

    <div id="dm_price_box" class="mt-6 max-w-[240px] <?php echo $creator['dm_enabled'] == 'paid' ? '' : 'hidden'; ?>">
        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Preis pro Nachricht</label>
        <div class="relative">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-slate-300">€</span>
            <input type="number" step="0.01" name="dm_price" value="<?php echo $creator['dm_price']; ?>" class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-10 py-4 font-black">
        </div>
    </div>
</div>
            </div>

            <div class="bg-white rounded-[3rem] p-8 md:p-12 shadow-sm border border-slate-100">
                <h3 class="text-xl font-black italic uppercase tracking-tight mb-8 text-green-600"><i class="fas fa-wallet mr-3"></i> Auszahlungs-Methode</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
                    <label class="cursor-pointer">
                        <input type="radio" name="payout" value="bank" checked onchange="togglePayout('bank')" class="hidden peer">
                        <div class="py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-[10px] font-black uppercase tracking-widest text-center peer-checked:border-green-500 peer-checked:bg-green-50 transition">BANK (SEPA)</div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payout" value="paypal" onchange="togglePayout('paypal')" class="hidden peer">
                        <div class="py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-[10px] font-black uppercase tracking-widest text-center peer-checked:border-green-500 peer-checked:bg-green-50 transition">PAYPAL</div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payout" value="other" onchange="togglePayout('other')" class="hidden peer">
                        <div class="py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-[10px] font-black uppercase tracking-widest text-center peer-checked:border-green-500 peer-checked:bg-green-50 transition">ANDERE</div>
                    </label>
                </div>

                <div id="section_bank" class="grid grid-cols-1 md:grid-cols-2 gap-8 payout-section">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">IBAN</label>
                        <input type="text" placeholder="DE00 0000 0000 ..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 font-bold outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">BIC / Swift</label>
                        <input type="text" placeholder="XXXX DE XX" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 font-bold outline-none">
                    </div>
                </div>

                <div id="section_paypal" class="hidden payout-section">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 block mb-2">PayPal E-Mail Adresse</label>
                    <input type="email" placeholder="dein@paypal.de" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 font-bold outline-none">
                </div>

                <div id="section_other" class="hidden payout-section">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 block mb-2">Alternative Zahlungsart</label>
                    <textarea placeholder="Beschreibe kurz wie wir dich auszahlen sollen (z.B. Krypto, Scheck etc.)" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 font-bold h-32 resize-none outline-none"></textarea>
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full py-6 bg-slate-900 text-white rounded-[2.5rem] font-black text-xl italic shadow-2xl hover:bg-blue-600 transition-all duration-300 transform hover:-translate-y-1">
                    EINSTELLUNGEN SPEICHERN & AKTUALISIEREN
                </button>
                <p class="text-center text-[10px] font-bold text-slate-300 uppercase tracking-[0.4em] mt-8 italic italic">lookder.com Creator Intelligence v3.0</p>
            </div>

        </form>
    </main>

    <script>
        // Dynamisches Ein-/Ausblenden des DM Preisfeldes
        function toggleDMField(show) {
            const box = document.getElementById('dm_price_box');
            if(show) box.classList.remove('hidden');
            else box.classList.add('hidden');
        }

        // Dynamisches Wechseln der Auszahlungsmethoden
        function togglePayout(method) {
            // Alle Sektionen verstecken
            document.querySelectorAll('.payout-section').forEach(s => s.classList.add('hidden'));
            // Gewählte Sektion zeigen
            document.getElementById('section_' + method).classList.remove('hidden');
        }
    </script>

</body>
</html>