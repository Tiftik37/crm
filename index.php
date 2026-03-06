<?php
require_once 'inc/db.php';

// GELİR/GİDER EKLEME
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tur = $_POST['tur'];
    $kategori = $_POST['kategori'];
    $miktar = $_POST['miktar'];
    $aciklama = temizle($_POST['aciklama']);
    $tarih = $_POST['tarih'];

    $db->prepare("INSERT INTO finance (tur, kategori, miktar, aciklama, tarih) VALUES (?, ?, ?, ?, ?)")
       ->execute([$tur, $kategori, $miktar, $aciklama, $tarih]);
}

// HESAPLAMALAR
$gelir_toplam = $db->query("SELECT SUM(miktar) FROM finance WHERE tur='gelir'")->fetchColumn();
$gider_toplam = $db->query("SELECT SUM(miktar) FROM finance WHERE tur='gider'")->fetchColumn();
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
<body class="bg-gray-100 flex">
    <?php include 'inc/sidebar.php'; ?>

    <div class="flex-1 p-10">
        <div class="grid grid-cols-3 gap-6 mb-8">
            <div class="bg-green-500 text-white p-6 rounded shadow">
                <h3 class="text-lg opacity-80">Toplam Gelir</h3>
                <p class="text-3xl font-bold"><?= number_format($gelir_toplam, 2) ?> ₺</p>
            </div>
            <div class="bg-red-500 text-white p-6 rounded shadow">
                <h3 class="text-lg opacity-80">Toplam Gider</h3>
                <p class="text-3xl font-bold"><?= number_format($gider_toplam, 2) ?> ₺</p>
            </div>
            <div class="bg-slate-700 text-white p-6 rounded shadow">
                <h3 class="text-lg opacity-80">Net Kasa</h3>
                <p class="text-3xl font-bold"><?= number_format($bakiye, 2) ?> ₺</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded shadow mb-8">
            <h2 class="font-bold text-gray-700 mb-4">Yeni İşlem Ekle</h2>
            <form method="POST" class="flex gap-4">
                <select name="tur" class="border p-2 rounded bg-gray-50">
                    <option value="gelir">GELİR (+)</option>
                    <option value="gider">GİDER (-)</option>
                </select>
                <input type="text" name="kategori" placeholder="Kategori (Örn: Reklam)" class="border p-2 rounded" required>
                <input type="number" step="0.01" name="miktar" placeholder="Tutar (TL)" class="border p-2 rounded" required>
                <input type="text" name="aciklama" placeholder="Açıklama" class="border p-2 rounded flex-1">
                <input type="date" name="tarih" value="<?= date('Y-m-d') ?>" class="border p-2 rounded">
                <button type="submit" class="bg-slate-800 text-white px-6 rounded hover:bg-slate-900">Ekle</button>
            </form>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">Tarih</th>
                        <th class="p-3">Tür</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Açıklama</th>
                        <th class="p-3 text-right">Tutar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($islemler as $islem): ?>
                    <tr class="border-b">
                        <td class="p-3 text-gray-500"><?= date('d.m.Y', strtotime($islem['tarih'])) ?></td>
                        <td class="p-3">
                            <span class="<?= $islem['tur'] == 'gelir' ? 'text-green-600 bg-green-100' : 'text-red-600 bg-red-100' ?> px-2 py-1 rounded text-xs font-bold uppercase">
                                <?= $islem['tur'] ?>
                            </span>
                        </td>
                        <td class="p-3 font-semibold"><?= $islem['kategori'] ?></td>
                        <td class="p-3 text-gray-600"><?= $islem['aciklama'] ?></td>
                        <td class="p-3 text-right font-bold <?= $islem['tur'] == 'gelir' ? 'text-green-600' : 'text-red-600' ?>">
                            <?= $islem['tur'] == 'gelir' ? '+' : '-' ?><?= number_format($islem['miktar'], 2) ?> ₺
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>