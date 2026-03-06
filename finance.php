<?php
require_once 'inc/db.php';
require_once 'inc/functions.php'; // <--- EKSİK OLAN KISIM BURASIYDI REİS

// Hata mesajlarını tutacak değişkenler
$mesaj = "";
$hata = "";

// GELİR/GİDER EKLEME İŞLEMİ
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $tur = $_POST['tur'];
        $kategori = $_POST['kategori'];
        $miktar = $_POST['miktar'];
        // Eğer functions.php dahil edilmezse burası hata verir:
        $aciklama = isset($_POST['aciklama']) ? temizle($_POST['aciklama']) : ''; 
        $tarih = $_POST['tarih'];

        // Veritabanı işlemi
        $sorgu = $db->prepare("INSERT INTO finance (tur, kategori, miktar, aciklama, tarih) VALUES (?, ?, ?, ?, ?)");
        $sonuc = $sorgu->execute([$tur, $kategori, $miktar, $aciklama, $tarih]);

        if ($sonuc) {
            // İşlem başarılıysa sayfayı yenile (Form tekrar gönderilmesin diye)
            header("Location: finance.php?durum=ok");
            exit;
        } else {
            $hata = "Veritabanına kayıt yapılamadı!";
        }

    } catch (Exception $e) {
        // Hata varsa ekrana yazdıralım
        $hata = "Bir hata oluştu: " . $e->getMessage();
    }
}

// İŞLEM BAŞARILI MESAJI (URL'den kontrol)
if (isset($_GET['durum']) && $_GET['durum'] == 'ok') {
    $mesaj = "İşlem başarıyla eklendi!";
}

// HESAPLAMALAR
$gelir_toplam = $db->query("SELECT SUM(miktar) FROM finance WHERE tur='gelir'")->fetchColumn() ?: 0;
$gider_toplam = $db->query("SELECT SUM(miktar) FROM finance WHERE tur='gider'")->fetchColumn() ?: 0;
$bakiye = $gelir_toplam - $gider_toplam;

// LİSTELEME
$islemler = $db->query("SELECT * FROM finance ORDER BY tarih DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Finans Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">
    
    <?php include 'inc/sidebar.php'; ?>

    <div class="flex-1 p-10 overflow-y-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Kasa & Finans</h1>

        <?php if($mesaj): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-check-circle mr-2"></i> <?= $mesaj ?>
            </div>
        <?php endif; ?>
        
        <?php if($hata): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-exclamation-triangle mr-2"></i> <?= $hata ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded shadow border-b-4 border-green-500">
                <h3 class="text-gray-500 text-sm font-semibold uppercase">Toplam Gelir</h3>
                <p class="text-3xl font-bold text-green-600">+<?= number_format($gelir_toplam, 2) ?> ₺</p>
            </div>
            <div class="bg-white p-6 rounded shadow border-b-4 border-red-500">
                <h3 class="text-gray-500 text-sm font-semibold uppercase">Toplam Gider</h3>
                <p class="text-3xl font-bold text-red-600">-<?= number_format($gider_toplam, 2) ?> ₺</p>
            </div>
            <div class="bg-slate-800 text-white p-6 rounded shadow border-b-4 border-indigo-400">
                <h3 class="text-gray-400 text-sm font-semibold uppercase">Net Kasa</h3>
                <p class="text-3xl font-bold"><?= number_format($bakiye, 2) ?> ₺</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded shadow mb-8">
            <h2 class="font-bold text-gray-700 mb-4 text-lg border-b pb-2">Yeni İşlem Ekle</h2>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
                <div class="md:col-span-1">
                    <label class="block text-xs text-gray-500 mb-1">Tür</label>
                    <select name="tur" class="w-full border p-2 rounded bg-gray-50 focus:outline-none focus:border-indigo-500">
                        <option value="gelir">GELİR (+)</option>
                        <option value="gider">GİDER (-)</option>
                    </select>
                </div>
                <div class="md:col-span-1">
                    <label class="block text-xs text-gray-500 mb-1">Kategori</label>
                    <input type="text" name="kategori" placeholder="Örn: Kira" class="w-full border p-2 rounded focus:outline-none focus:border-indigo-500" required>
                </div>
                <div class="md:col-span-1">
                    <label class="block text-xs text-gray-500 mb-1">Tutar</label>
                    <input type="number" step="0.01" name="miktar" placeholder="0.00" class="w-full border p-2 rounded focus:outline-none focus:border-indigo-500" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs text-gray-500 mb-1">Açıklama</label>
                    <input type="text" name="aciklama" placeholder="Detay..." class="w-full border p-2 rounded focus:outline-none focus:border-indigo-500">
                </div>
                <div class="md:col-span-1">
                    <label class="block text-xs text-gray-500 mb-1">Tarih</label>
                    <input type="date" name="tarih" value="<?= date('Y-m-d') ?>" class="w-full border p-2 rounded focus:outline-none focus:border-indigo-500">
                </div>
                <div class="md:col-span-6 flex justify-end">
                    <button type="submit" class="bg-slate-800 text-white px-8 py-2 rounded hover:bg-slate-900 transition w-full md:w-auto">
                        <i class="fas fa-save mr-2"></i> Kaydet
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="p-4 text-gray-600 font-semibold text-sm">Tarih</th>
                        <th class="p-4 text-gray-600 font-semibold text-sm">Tür</th>
                        <th class="p-4 text-gray-600 font-semibold text-sm">Kategori</th>
                        <th class="p-4 text-gray-600 font-semibold text-sm">Açıklama</th>
                        <th class="p-4 text-gray-600 font-semibold text-sm text-right">Tutar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($islemler as $islem): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 text-gray-500 text-sm"><?= date('d.m.Y', strtotime($islem['tarih'])) ?></td>
                        <td class="p-4">
                            <span class="<?= $islem['tur'] == 'gelir' ? 'text-green-700 bg-green-100 border border-green-200' : 'text-red-700 bg-red-100 border border-red-200' ?> px-2 py-1 rounded text-xs font-bold uppercase tracking-wider">
                                <?= $islem['tur'] ?>
                            </span>
                        </td>
                        <td class="p-4 text-gray-700 font-medium"><?= $islem['kategori'] ?></td>
                        <td class="p-4 text-gray-500 text-sm"><?= $islem['aciklama'] ?></td>
                        <td class="p-4 text-right font-bold <?= $islem['tur'] == 'gelir' ? 'text-green-600' : 'text-red-600' ?>">
                            <?= $islem['tur'] == 'gelir' ? '+' : '-' ?><?= number_format($islem['miktar'], 2) ?> ₺
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if(count($islemler) == 0): ?>
                <div class="p-6 text-center text-gray-400">Henüz kayıtlı işlem yok.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>