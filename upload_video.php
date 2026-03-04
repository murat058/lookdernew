<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video hochladen | lookder.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hidden { display: none; }
        .animate-slide { animation: slideIn 0.3s ease-out; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gray-50 text-slate-900 min-h-screen">

    <main class="max-w-3xl mx-auto px-4 py-12">
        <div class="mb-10 flex items-center justify-between">
            <a href="upload_start.php" class="text-slate-400 hover:text-purple-600 transition font-bold text-sm">
                <i class="fas fa-arrow-left mr-2"></i> Zurück
            </a>
            <h1 class="text-xl font-black italic text-purple-600 tracking-tighter uppercase">Video Upload</h1>
        </div>

        <div class="bg-white rounded-[3rem] shadow-2xl shadow-purple-100/50 border border-white p-8 md:p-12">
            <form action="process_video.php" method="POST" enctype="multipart/form-data" class="space-y-8">
                
                <div class="border-4 border-dashed border-slate-100 rounded-[2rem] p-10 text-center hover:border-purple-200 transition group relative">
                    <input type="file" name="video_file" accept="video/*" class="absolute inset-0 opacity-0 cursor-pointer" required>
                    <div class="w-16 h-16 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                        <i class="fas fa-play text-2xl pl-1"></i>
                    </div>
                    <p class="font-black text-slate-700 uppercase text-sm">Video-Datei wählen</p>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Vorschaubild (Thumbnail), wenn leer wird es Automatisch erstellt</label>
                    <input type="file" name="thumbnail" accept="image/*" required class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none text-sm">
                </div>

                <input type="text" name="title" placeholder="Video Titel..." required class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-lg font-bold outline-none focus:ring-4 focus:ring-purple-50 transition">

                <div class="bg-slate-50 rounded-[2rem] p-6 space-y-4">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Verfügbarkeit</label>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="sale_type" value="abo" checked onclick="togglePrice(false)" class="hidden peer">
                            <div class="p-4 bg-white border-2 border-transparent peer-checked:border-purple-500 rounded-2xl shadow-sm transition text-center font-bold text-sm">
                                Abo
                            </div>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="sale_type" value="single" onclick="togglePrice(true)" class="hidden peer">
                            <div class="p-4 bg-white border-2 border-transparent peer-checked:border-purple-500 rounded-2xl shadow-sm transition text-center font-bold text-sm">
                                Einzelkauf
                            </div>
                        </label>
                    </div>

                    <div id="price_field" class="hidden animate-slide">
                        <div class="relative">
                            <span class="absolute left-6 top-4 font-black text-purple-400">€</span>
                            <input type="number" step="0.01" name="price" placeholder="Einzelpreis festlegen..." class="w-full pl-12 pr-6 py-4 bg-white border border-slate-200 rounded-2xl font-black outline-none focus:ring-4 focus:ring-purple-50">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full py-5 bg-purple-600 text-white rounded-[2rem] font-black text-xl shadow-xl shadow-purple-200 hover:bg-purple-700 transition">
                    VIDEO VERÖFFENTLICHEN
                </button>
            </form>
        </div>
    </main>

    <script>
        function togglePrice(show) {
            const field = document.getElementById('price_field');
            if(show) { field.classList.remove('hidden'); }
            else { field.classList.add('hidden'); }
        }
    </script>
</body>
</html>