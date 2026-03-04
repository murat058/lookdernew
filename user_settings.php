<?php
// Einfache Logik zur Simulation (Später aus der Datenbank abfragen)
$is_creator = false; // Setze auf false, um die User-Ansicht zu testen
$user_name = "Max Mustermann";
$user_email = "max_muster@beispiel.de"; // Fest fixiert, wie gewünscht
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lookder.com | Einstellungen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .modal-overlay { background: rgba(0, 0, 0, 0.4); backdrop-filter: blur(5px); }
        .hidden { display: none; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans min-h-screen">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="dashboard.php" class="text-2xl font-black text-blue-600 tracking-tighter">lookder</a>
            <div class="flex items-center space-x-4">
                <?php if($is_creator): ?>
                    <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-1 rounded-md font-bold uppercase tracking-wider">Creator Mode</span>
                <?php endif; ?>
                <a href="dashboard.php" class="text-sm font-bold text-gray-400 hover:text-gray-600">Schließen</a>
            </div>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-black mb-8">Einstellungen</h1>

        <form action="save_settings.php" method="POST" enctype="multipart/form-data" class="space-y-6">
            
            <?php if($is_creator): ?>
            <section class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-gray-50/30">
                    <h2 class="font-bold">Profil Banner</h2>
                </div>
                <div class="p-6">
                    <div class="relative w-full h-40 bg-gray-200 rounded-2xl overflow-hidden group">
                        <img src="https://images.unsplash.com/photo-1557683316-973673baf926?auto=format&fit=crop&w=800" class="w-full h-full object-cover">
                        <label class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer">
                            <input type="file" name="header_image" class="hidden">
                            <span class="text-white text-sm font-bold"><i class="fas fa-camera mr-2"></i> Banner ändern</span>
                        </label>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <section class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-6">
                <div class="flex flex-col md:flex-row gap-6 items-center md:items-start">
                    <div class="relative group">
                        <img src="https://i.pravatar.cc/100?img=12" class="w-24 h-24 rounded-3xl object-cover border-4 border-white shadow-md">
                        <label class="absolute inset-0 bg-black/40 rounded-3xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer">
                            <input type="file" name="avatar" class="hidden">
                            <i class="fas fa-pencil-alt text-white"></i>
                        </label>
                    </div>
                    <div class="flex-grow w-full space-y-4">
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase">Anzeigename</label>
                            <input type="text" name="display_name" value="<?php echo $user_name; ?>" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>
                        
                        <?php if($is_creator): ?>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase">Kurz-Bio</label>
                            <textarea name="bio" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition h-24 resize-none" placeholder="Erzähle deinen Fans etwas über dich..."></textarea>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-6 space-y-4">
                <h3 class="font-bold border-b border-gray-50 pb-3">Sicherheit</h3>
                <div>
                    <label class="text-xs font-bold text-gray-400 uppercase italic">E-Mail (Nicht änderbar)</label>
                    <div class="mt-1 px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-gray-400 flex justify-between">
                        <span><?php echo $user_email; ?></span>
                        <i class="fas fa-lock text-[10px] mt-1"></i>
                    </div>
                </div>
                <button type="button" onclick="toggleModal('pwModal')" class="w-full py-3 bg-gray-50 text-gray-700 rounded-xl font-bold hover:bg-gray-100 transition">
                    <i class="fas fa-key mr-2 opacity-50"></i> Passwort ändern
                </button>
            </section>

            <?php if($is_creator): ?>
            <section class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-6 space-y-6">
                <h3 class="font-bold border-b border-gray-50 pb-3">Sichtbarkeit & Filter</h3>
                
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold">Profil Sichtbarkeit</p>
                        <p class="text-xs text-gray-500">Privat = Nur über direkten Link findbar</p>
                    </div>
                    <select name="profile_status" class="bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm font-bold outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="public">Öffentlich</option>
                        <option value="private">Privat</option>
                    </select>
                </div>

                <div class="pt-4 border-t border-gray-50">
                    <p class="text-sm font-bold mb-3">Geo-Blocking (Länder sperren)</p>
                    <div class="flex gap-2">
                        <select id="countrySelect" class="flex-grow bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none">
                            <option>Land wählen...</option>
                            <option>Deutschland</option>
                            <option>USA</option>
                            <option>Russland</option>
                        </select>
                        <button type="button" class="bg-gray-900 text-white px-4 py-2 rounded-xl text-sm font-bold">Sperren</button>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <section class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold border-b border-gray-50 pb-3 mb-4">Zahlungsmethode</h3>
                <button type="button" class="w-full py-4 border-2 border-dashed border-gray-200 rounded-2xl text-gray-400 font-bold hover:border-blue-300 hover:text-blue-500 transition">
                    <i class="fas fa-plus-circle mr-2"></i> Karte hinzufügen
                </button>
            </section>

            <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-2xl font-bold text-lg shadow-xl shadow-blue-100 hover:bg-blue-700 transition">
                Speichern
            </button>
        </form>
    </main>

    <div id="pwModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 hidden">
        <div class="absolute inset-0 modal-overlay" onclick="toggleModal('pwModal')"></div>
        <div class="relative bg-white w-full max-w-sm rounded-[2rem] p-8 shadow-2xl">
            <h3 class="text-xl font-bold mb-4">Neues Passwort</h3>
            <input type="password" placeholder="Aktuelles Passwort" class="w-full mb-3 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
            <input type="password" placeholder="Neues Passwort" class="w-full mb-6 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
            <div class="flex gap-2">
                <button type="button" onclick="toggleModal('pwModal')" class="flex-1 py-3 text-gray-500 font-bold">Abbrechen</button>
                <button type="button" class="flex-1 py-3 bg-blue-600 text-white rounded-xl font-bold shadow-md">Update</button>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            document.getElementById(id).classList.toggle('hidden');
        }
    </script>
</body>
</html>