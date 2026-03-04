<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inhalt hochladen | lookder.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-slate-900 font-sans min-h-screen flex flex-col">

    <nav class="bg-white border-b border-gray-100 p-4">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="creator_dashboard.php" class="text-2xl font-black text-blue-600 tracking-tighter">lookder</a>
            <a href="creator_dashboard.php" class="text-gray-400 hover:text-red-500 transition"><i class="fas fa-times text-xl"></i></a>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="max-w-2xl w-full">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-black italic mb-4">Was möchtest du <span class="text-blue-600">teilen?</span></h1>
                <p class="text-slate-500">Wähle den Medientyp aus, um fortzufahren.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <a href="upload_images.php" class="group bg-white p-10 rounded-[3rem] border-2 border-transparent hover:border-blue-500 shadow-xl shadow-blue-100/20 transition-all duration-300 text-center">
                    <div class="w-24 h-24 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-camera text-4xl"></i>
                    </div>
                    <h2 class="text-2xl font-black mb-2 tracking-tight">FOTO</h2>
                    <p class="text-sm text-slate-400 uppercase font-bold tracking-widest">Einzelbild oder Galerie</p>
                </a>

                <a href="upload_video.php" class="group bg-white p-10 rounded-[3rem] border-2 border-transparent hover:border-purple-500 shadow-xl shadow-purple-100/20 transition-all duration-300 text-center">
                    <div class="w-24 h-24 bg-purple-50 text-purple-600 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-play text-4xl pl-2"></i>
                    </div>
                    <h2 class="text-2xl font-black mb-2 tracking-tight">VIDEO</h2>
                    <p class="text-sm text-slate-400 uppercase font-bold tracking-widest">MP4 bis zu 4K Qualität</p>
                </a>
            </div>
            
            <p class="text-center mt-12 text-slate-300 text-[10px] font-black uppercase tracking-[0.3em]">lookder Content Engine v3.0</p>
        </div>
    </main>

</body>
</html>