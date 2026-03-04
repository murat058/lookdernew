<?php
// Simulation der eingegangenen Wünsche
$requests = [
    [
        'id' => 1,
        'user' => 'Fan_99',
        'type' => 'video',
        'price' => '75.00',
        'text' => 'Hey Julia! Kannst du ein 1-Minuten Video machen, in dem du mich namentlich grüßt und das rote Kleid aus deiner Story trägst?',
        'date' => 'Vor 2 Stunden',
        'status' => 'offen'
    ],
    [
        'id' => 2,
        'user' => 'SuperSupporter',
        'type' => 'photo',
        'price' => '30.00',
        'text' => 'Ein Set von 5 Bildern beim Yoga-Training bitte!',
        'date' => 'Vor 5 Stunden',
        'status' => 'verhandelt'
    ]
];
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anfragen verwalten | lookder.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-slate-900 font-sans min-h-screen">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 h-16 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="creator_dashboard.php" class="text-2xl font-black text-blue-600 tracking-tighter">lookder</a>
                <span class="text-gray-300">/</span>
                <span class="text-xs font-black text-purple-600 uppercase tracking-widest">Wunsch-Anfragen</span>
            </div>
            <img src="https://i.pravatar.cc/100?img=5" class="w-8 h-8 rounded-full border">
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-12">
        <header class="mb-10">
            <h1 class="text-3xl font-black italic uppercase tracking-tight">Eingegangene <span class="text-purple-600">Wünsche</span></h1>
            <p class="text-slate-500 text-sm">Hier kannst du individuelle Anfragen deiner Fans bearbeiten.</p>
        </header>

        <div class="space-y-6">
            <?php foreach($requests as $req): ?>
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="p-8">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center font-black text-slate-400">
                                <?php echo substr($req['user'], 0, 1); ?>
                            </div>
                            <div>
                                <h4 class="font-black text-lg"><?php echo $req['user']; ?></h4>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest"><?php echo $req['date']; ?></p>
                            </div>
                        </div>
                        <div class="bg-purple-50 px-6 py-3 rounded-2xl border border-purple-100">
                            <p class="text-[10px] text-purple-400 font-black uppercase tracking-widest">Angebot</p>
                            <p class="text-2xl font-black text-purple-600"><?php echo $req['price']; ?> €</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-6 rounded-3xl border border-slate-100 mb-8">
                        <div class="flex items-center space-x-2 mb-3 text-[10px] font-black uppercase text-slate-400 tracking-widest">
                            <i class="fas <?php echo ($req['type'] == 'video') ? 'fa-video' : 'fa-camera'; ?>"></i>
                            <span>Anfrage für <?php echo ($req['type'] == 'video') ? 'Video' : 'Foto-Set'; ?></span>
                        </div>
                        <p class="text-slate-700 leading-relaxed italic">"<?php echo $req['text']; ?>"</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <button class="py-4 bg-green-500 text-white rounded-2xl font-black shadow-lg shadow-green-100 hover:bg-green-600 transition flex items-center justify-center">
                            <i class="fas fa-check mr-2"></i> ANNEHMEN
                        </button>
                        <button class="py-4 bg-white border border-slate-200 text-slate-600 rounded-2xl font-black hover:bg-slate-50 transition flex items-center justify-center">
                            <i class="fas fa-comments-dollar mr-2"></i> VERHANDELN
                        </button>
                        <button class="py-4 bg-white border border-red-100 text-red-400 rounded-2xl font-black hover:bg-red-50 transition flex items-center justify-center">
                            <i class="fas fa-times mr-2"></i> ABLEHNEN
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if(empty($requests)): ?>
        <div class="text-center py-20 bg-white rounded-[3rem] border border-dashed border-slate-200">
            <i class="fas fa-ghost text-4xl text-slate-200 mb-4"></i>
            <h3 class="text-xl font-black text-slate-300 uppercase tracking-widest">Keine offenen Wünsche</h3>
        </div>
        <?php endif; ?>
    </main>

    <footer class="py-12 text-center text-[10px] font-bold text-slate-300 uppercase tracking-[0.4em]">
        lookder.com — Request Management System
    </footer>

</body>
</html>