<?php
if ($_SERVER['REQUEST_METHOD'] != 'POST') { header("Location: rapor.php"); exit; }

$musteri = $_POST['musteri_adi'];
$donem = $_POST['donem'];
$genel_durum = $_POST['genel_durum'];
$notlar = $_POST['notlar'];

// Dizileri al
$veri_baslik = $_POST['veri_baslik'];
$veri_deger = $_POST['veri_deger'];
$isler = $_POST['isler'];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Rapor - <?= $musteri ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
            .page-break { page-break-after: always; }
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="bg-gray-500 flex justify-center py-10 print:bg-white print:p-0">

    <div class="bg-white w-[210mm] min-h-[297mm] p-12 shadow-2xl relative print:w-full print:shadow-none">
        
        <div class="flex justify-between items-center border-b-4 border-indigo-600 pb-6 mb-8">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">KMT <span class="text-indigo-600">DİJİTAL</span></h1>
                <p class="text-gray-500 text-sm mt-1">Dijital Performans Raporu</p>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold text-gray-700 uppercase"><?= $donem ?></div>
                <div class="text-sm text-gray-500 mt-1"><?= $musteri ?></div>
            </div>
        </div>

        <div class="bg-indigo-50 p-6 rounded-lg border-l-8 border-indigo-600 mb-8 flex justify-between items-center">
            <div>
                <h3 class="text-indigo-800 font-bold text-sm uppercase">GENEL DURUM</h3>
                <p class="text-2xl font-bold text-gray-800"><?= $genel_durum ?></p>
            </div>
            <div class="text-4xl text-indigo-300">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>

        <h2 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
            <span class="bg-indigo-600 text-white w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">1</span>
            AYLIK PERFORMANS VERİLERİ
        </h2>
        
        <div class="grid grid-cols-2 gap-6 mb-10">
            <?php for($i=0; $i<count($veri_baslik); $i++): ?>
                <?php if(!empty($veri_baslik[$i])): ?>
                <div class="bg-white border border-gray-200 p-5 rounded-lg shadow-sm text-center">
                    <p class="text-gray-500 text-sm font-semibold uppercase mb-2"><?= $veri_baslik[$i] ?></p>
                    <p class="text-3xl font-extrabold text-indigo-600"><?= $veri_deger[$i] ?></p>
                </div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>

        <h2 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
            <span class="bg-indigo-600 text-white w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">2</span>
            TAMAMLANAN GÖREVLER
        </h2>

        <div class="mb-10">
            <ul class="space-y-3">
                <?php foreach($isler as $is): ?>
                    <?php if(!empty($is)): ?>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3 text-lg"></i>
                        <span class="text-gray-700 text-lg border-b border-gray-100 w-full pb-2"><?= $is ?></span>
                    </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>

        <?php if(!empty($notlar)): ?>
        <h2 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
            <span class="bg-indigo-600 text-white w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">3</span>
            UZMAN GÖRÜŞÜ & PLAN
        </h2>
        <div class="bg-gray-50 p-6 rounded-lg text-gray-700 italic leading-relaxed border border-gray-200">
            "<?= nl2br($notlar) ?>"
        </div>
        <?php endif; ?>

        <div class="absolute bottom-12 left-12 right-12 border-t pt-6 flex justify-between items-end">
            <div class="text-xs text-gray-400">
                <p class="font-bold text-gray-600">KMT DİJİTAL AJANSI</p>
                <p>www.kmtdijital.com</p>
                <p>+90 555 000 00 00</p>
            </div>
            <div>
                <div class="text-right">
                    <p class="text-sm font-bold text-indigo-600">Rapor Tarihi</p>
                    <p class="text-gray-600"><?= date('d.m.Y') ?></p>
                </div>
            </div>
        </div>

    </div>

    <div class="fixed bottom-5 right-5 no-print flex gap-2">
        <button onclick="window.print()" class="bg-indigo-600 text-white px-6 py-3 rounded-full shadow-lg font-bold hover:bg-indigo-700">
            <i class="fas fa-print mr-2"></i> PDF Kaydet
        </button>
        <a href="rapor.php" class="bg-gray-600 text-white px-6 py-3 rounded-full shadow-lg font-bold hover:bg-gray-700">
            <i class="fas fa-arrow-left mr-2"></i> Geri
        </a>
    </div>

</body>
</html>