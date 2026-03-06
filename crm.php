<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

// POST İşlemi: Yeni Potansiyel Müşteri Ekleme
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ekle'])) {
    $ad = temizle($_POST['ad_soyad']);
    $tel = temizle($_POST['telefon']);
    $durum = $_POST['durum'];
    $kaynak = $_POST['kaynak']; // Reklam, manuel vs.

    $sorgu = $db->prepare("INSERT INTO leads (ad_soyad, telefon, durum, kaynak) VALUES (?, ?, ?, ?)");
    $ekle = $sorgu->execute([$ad, $tel, $durum, $kaynak]);

    if ($ekle) {
        // MAİL GÖNDERME KISMI
        $mesaj = "Yeni bir potansiyel müşteri eklendi!<br>Ad: $ad<br>Tel: $tel<br>Kaynak: $kaynak";
        mailGonder("Yeni Lead Eklendi", $mesaj);
        
        $basari = "Müşteri eklendi ve mail gönderildi!";
    }
}

// Verileri Çekme
$leads = $db->query("SELECT * FROM leads ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <title>CRM Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">
    
    <?php include 'inc/sidebar.php'; ?> 

    <div class="flex-1 p-10">
        <h1 class="text-3xl font-bold mb-6">CRM / Potansiyel Müşteriler</h1>

        <?php if(isset($basari)) echo "<div class='bg-green-200 p-3 rounded mb-4'>$basari</div>"; ?>

        <div class="bg-white p-6 rounded shadow mb-8">
            <h2 class="text-xl font-bold mb-4">Yeni Aday Ekle</h2>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <input type="text" name="ad_soyad" placeholder="Ad Soyad" class="border p-2 rounded" required>
                <input type="text" name="telefon" placeholder="Telefon" class="border p-2 rounded">
                
                <select name="durum" class="border p-2 rounded">
                    <option value="soguk">Soğuk</option>
                    <option value="ilik">Ilık</option>
                    <option value="sicak">Sıcak</option>
                </select>

                <select name="kaynak" class="border p-2 rounded">
                    <option value="Manuel">Manuel Ekleme</option>
                    <option value="Reklam">Reklamdan Gelen</option>
                </select>

                <button type="submit" name="ekle" class="bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Kaydet</button>
            </form>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="p-3 border-b">ID</th>
                        <th class="p-3 border-b">Ad Soyad</th>
                        <th class="p-3 border-b">Telefon</th>
                        <th class="p-3 border-b">Durum</th>
                        <th class="p-3 border-b">Kaynak</th>
                        <th class="p-3 border-b">Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leads as $lead): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 border-b">#<?= $lead['id'] ?></td>
                        <td class="p-3 border-b font-semibold"><?= $lead['ad_soyad'] ?></td>
                        <td class="p-3 border-b"><?= $lead['telefon'] ?></td>
                        <td class="p-3 border-b">
                            <?php 
                                $renk = 'gray';
                                if($lead['durum'] == 'sicak') $renk = 'red';
                                if($lead['durum'] == 'ilik') $renk = 'yellow';
                                if($lead['durum'] == 'soguk') $renk = 'blue';
                            ?>
                            <span class="bg-<?= $renk ?>-100 text-<?= $renk ?>-800 px-2 py-1 rounded text-xs">
                                <?= strtoupper($lead['durum']) ?>
                            </span>
                        </td>
                        <td class="p-3 border-b"><?= $lead['kaynak'] ?></td>
                        <td class="p-3 border-b text-sm text-gray-500"><?= date('d.m.Y', strtotime($lead['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>