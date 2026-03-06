<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

// ID KONTROLÜ
if (!isset($_GET['id'])) {
    header("Location: clients.php");
    exit;
}

$id = $_GET['id'];
$mesaj = "";

// --- İŞLEM 1: SİLME ---
if (isset($_GET['sil']) && $_GET['sil'] == 'evet') {
    $sil = $db->prepare("DELETE FROM clients WHERE id = ?");
    $sil->execute([$id]);
    header("Location: clients.php?mesaj=silindi");
    exit;
}

// --- İŞLEM 2: GÜNCELLEME (YENİ EKLENDİ) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['guncelle'])) {
    $firma = temizle($_POST['firma_adi']);
    $telefon = temizle($_POST['telefon']);
    $hizmet = temizle($_POST['hizmet_turu']);
    $baslangic = $_POST['baslangic_tarihi'];
    $bitis = $_POST['bitis_tarihi'];
    $aciklama = temizle($_POST['aciklama']);

    $guncelle = $db->prepare("UPDATE clients SET firma_adi=?, telefon=?, hizmet_turu=?, baslangic_tarihi=?, bitis_tarihi=?, aciklama=? WHERE id=?");
    $sonuc = $guncelle->execute([$firma, $telefon, $hizmet, $baslangic, $bitis, $aciklama, $id]);

    if ($sonuc) {
        $mesaj = "Bilgiler başarıyla güncellendi!";
    } else {
        $mesaj = "Hata oluştu, güncellenemedi.";
    }
}

// MÜŞTERİ BİLGİLERİNİ ÇEK (Güncellemeden sonra taze veri gelsin diye en sonda çekiyoruz)
$cek = $db->prepare("SELECT * FROM clients WHERE id = ?");
$cek->execute([$id]);
$client = $cek->fetch(PDO::FETCH_ASSOC);

if (!$client) { header("Location: clients.php"); exit; }

// Süre Hesaplama
$bugun = new DateTime();
$bitis = new DateTime($client['bitis_tarihi']);
$kalan = $bugun->diff($bitis);
$kalan_gun = $kalan->days;
$durum_renk = ($bugun > $bitis) ? "text-red-600" : "text-green-600";
$durum_metin = ($bugun > $bitis) ? "Süre Doldu!" : "$kalan_gun Gün Kaldı";
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <title><?= $client['firma_adi'] ?> - Yönet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <?php include 'inc/sidebar.php'; ?>

    <div class="flex-1 p-8 overflow-y-auto">
        
        <div class="flex justify-between items-center mb-6">
            <a href="clients.php" class="text-gray-500 hover:text-gray-800">
                <i class="fas fa-arrow-left mr-2"></i> Listeye Dön
            </a>
            <a href="client_detail.php?id=<?= $id ?>&sil=evet" 
               onclick="return confirm('BU MÜŞTERİYİ SİLMEK İSTEDİĞİNE EMİN MİSİN?')" 
               class="text-red-500 hover:text-red-700 font-bold text-sm bg-red-50 px-3 py-2 rounded">
                <i class="fas fa-trash mr-1"></i> Müşteriyi Sil
            </a>
        </div>

        <?php if($mesaj): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6 border border-green-200 flex items-center">
                <i class="fas fa-check-circle mr-2"></i> <?= $mesaj ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-indigo-600 md:col-span-2">
                <h1 class="text-3xl font-bold text-gray-800"><?= $client['firma_adi'] ?></h1>
                <p class="text-gray-500 mt-1"><i class="fas fa-phone mr-2"></i> <?= $client['telefon'] ?></p>
                <div class="mt-4 flex gap-2">
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', '90'.$client['telefon']) ?>" target="_blank" class="bg-green-500 text-white px-4 py-1 rounded text-sm font-bold hover:bg-green-600">
                        <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                    </a>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow text-center flex flex-col justify-center">
                <span class="text-sm text-gray-400 uppercase font-bold">Kalan Süre</span>
                <span class="text-3xl font-bold <?= $durum_renk ?> my-2"><?= $durum_metin ?></span>
                <span class="text-xs text-gray-500">Bitiş: <?= date('d.m.Y', strtotime($client['bitis_tarihi'])) ?></span>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-700"><i class="fas fa-edit mr-2"></i> Bilgileri Düzenle</h3>
            </div>
            
            <form method="POST" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Firma Adı</label>
                            <input type="text" name="firma_adi" value="<?= $client['firma_adi'] ?>" class="w-full border p-2 rounded focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Telefon</label>
                            <input type="text" name="telefon" value="<?= $client['telefon'] ?>" class="w-full border p-2 rounded focus:border-indigo-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Hizmet Türü</label>
                            <select name="hizmet_turu" class="w-full border p-2 rounded bg-white">
                                <option value="<?= $client['hizmet_turu'] ?>" selected><?= $client['hizmet_turu'] ?> (Mevcut)</option>
                                <option value="Sosyal Medya Yönetimi">Sosyal Medya Yönetimi</option>
                                <option value="Google Ads">Google Ads</option>
                                <option value="Web Tasarım">Web Tasarım</option>
                                <option value="SEO">SEO</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Başlangıç</label>
                                <input type="date" name="baslangic_tarihi" value="<?= $client['baslangic_tarihi'] ?>" class="w-full border p-2 rounded">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Bitiş Tarihi</label>
                                <input type="date" name="bitis_tarihi" value="<?= $client['bitis_tarihi'] ?>" class="w-full border p-2 rounded bg-indigo-50 border-indigo-200">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Özel Notlar / Açıklama</label>
                            <textarea name="aciklama" rows="3" class="w-full border p-2 rounded text-sm"><?= $client['aciklama'] ?></textarea>
                        </div>
                    </div>

                </div>

                <div class="mt-6 border-t pt-4 flex justify-end">
                    <button type="submit" name="guncelle" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold hover:bg-indigo-700 transition shadow-lg">
                        <i class="fas fa-save mr-2"></i> Değişiklikleri Kaydet
                    </button>
                </div>
            </form>
        </div>

    </div>
</body>
</html>