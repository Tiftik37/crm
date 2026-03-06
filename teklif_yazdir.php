<?php
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: teklif.php");
    exit;
}

// Formdan gelen veriler
$musteri = $_POST['musteri_adi'];
$tarih = $_POST['tarih'];
$gecerlilik = $_POST['gecerlilik'];
$notlar = $_POST['notlar'];

$hizmetler = $_POST['hizmet'];
$aciklamalar = $_POST['aciklama'];
$adetler = $_POST['adet'];
$fiyatlar = $_POST['fiyat'];

$toplam = 0;
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Teklif - <?= $musteri ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
        body { font-family: 'Helvetica', sans-serif; }
    </style>
</head>
<body class="bg-gray-500 flex justify-center py-10 print:bg-white print:p-0">

    <div class="bg-white w-[210mm] min-h-[297mm] p-12 shadow-2xl relative print:shadow-none print:w-full">
        
        <div class="flex justify-between items-start border-b-2 border-indigo-600 pb-6 mb-8">
            <div>
                <h1 class="text-4xl font-bold text-gray-800 tracking-tight">KMT <span class="text-indigo-600">DİJİTAL</span></h1>
                <p class="text-gray-500 text-sm mt-1">Dijital Pazarlama & Yazılım Çözümleri</p>
            </div>
            <div class="text-right text-sm text-gray-600">
                <p><strong>Tarih:</strong> <?= date('d.m.Y', strtotime($tarih)) ?></p>
                <p><strong>Teklif No:</strong> #<?= rand(1000,9999) ?></p>
                <p><strong>Geçerlilik:</strong> <?= $gecerlilik ?></p>
            </div>
        </div>

        <div class="mb-10 bg-gray-50 p-6 rounded-lg border border-gray-100">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">SAYIN</h3>
            <h2 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($musteri) ?></h2>
            <p class="text-gray-500 text-sm mt-2">Bu teklif, ihtiyaçlarınız doğrultusunda KMT Dijital tarafından özel olarak hazırlanmıştır.</p>
        </div>

        <table class="w-full mb-8">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="p-3 text-left w-1/2">Hizmet / Ürün</th>
                    <th class="p-3 text-center">Miktar</th>
                    <th class="p-3 text-right">Birim Fiyat</th>
                    <th class="p-3 text-right">Toplam</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                <?php for($i=0; $i < count($hizmetler); $i++): 
                    $ara_toplam = $adetler[$i] * $fiyatlar[$i];
                    $toplam += $ara_toplam;
                ?>
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="p-4">
                        <div class="font-bold text-gray-800"><?= htmlspecialchars($hizmetler[$i]) ?></div>
                        <div class="text-gray-500 text-xs mt-1"><?= htmlspecialchars($aciklamalar[$i]) ?></div>
                    </td>
                    <td class="p-4 text-center"><?= $adetler[$i] ?></td>
                    <td class="p-4 text-right"><?= number_format($fiyatlar[$i], 2) ?> ₺</td>
                    <td class="p-4 text-right font-bold"><?= number_format($ara_toplam, 2) ?> ₺</td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        <div class="flex justify-end mb-12">
            <div class="w-1/2">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Ara Toplam</span>
                    <span class="font-bold"><?= number_format($toplam, 2) ?> ₺</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">KDV (%20)</span>
                    <span class="font-bold"><?= number_format($toplam * 0.20, 2) ?> ₺</span>
                </div>
                <div class="flex justify-between py-3 text-xl text-indigo-700 font-bold">
                    <span>GENEL TOPLAM</span>
                    <span><?= number_format($toplam * 1.20, 2) ?> ₺</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-12 mt-auto">
            <div>
                <h4 class="font-bold text-gray-700 text-sm mb-2">Notlar ve Şartlar:</h4>
                <p class="text-xs text-gray-500 leading-relaxed">
                    <?= !empty($notlar) ? nl2br(htmlspecialchars($notlar)) : "Ödeme %50 iş başlangıcında, %50 iş tesliminde alınacaktır." ?>
                </p>
            </div>
            <div class="text-center mt-4">
                <div class="h-20">
                    </div>
                <div class="border-t border-gray-300 pt-2">
                    <h5 class="font-bold text-gray-800">KMT Dijital Ajansı</h5>
                    <p class="text-xs text-gray-500">Yetkili İmzası</p>
                </div>
            </div>
        </div>

        <div class="absolute bottom-12 left-12 right-12 text-center text-gray-400 text-xs border-t pt-4">
            <p>km.tftk@gmail.com | www.kmtdijital.com</p>
        </div>

    </div>

    <div class="fixed bottom-5 right-5 no-print flex gap-2">
        <button onclick="window.print()" class="bg-indigo-600 text-white px-6 py-3 rounded-full shadow-lg font-bold hover:bg-indigo-700">
            <i class="fas fa-file-pdf mr-2"></i> PDF Olarak Kaydet / Yazdır
        </button>
        <a href="teklif.php" class="bg-gray-600 text-white px-6 py-3 rounded-full shadow-lg font-bold hover:bg-gray-700">
            <i class="fas fa-arrow-left mr-2"></i> Geri Dön
        </a>
    </div>

    <script>
        // Sayfa yüklenince otomatik yazdır penceresini aç (isteğe bağlı)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>