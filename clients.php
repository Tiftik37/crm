<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

// CRM'den "Müşteri Yap" diyerek gelindiyse verileri çek
$gelen_ad = "";
$gelen_tel = "";
$gelen_lead_id = "";

if (isset($_GET['lead_id'])) {
    $lid = $_GET['lead_id'];
    $cek = $db->query("SELECT * FROM leads WHERE id = $lid")->fetch(PDO::FETCH_ASSOC);
    if ($cek) {
        $gelen_ad = $cek['ad_soyad']; // Eğer firma adı yoksa şahıs adını al
        $gelen_tel = $cek['telefon'];
        $gelen_lead_id = $cek['id'];
    }
}

// MÜŞTERİ KAYDETME
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ekle'])) {
    $firma = temizle($_POST['firma_adi']);
    $telefon = temizle($_POST['telefon']); // Yeni alan
    $hizmet = temizle($_POST['hizmet_turu']);
    $baslangic = $_POST['baslangic_tarihi'];
    $bitis = $_POST['bitis_tarihi'];
    $lead_ref = $_POST['lead_ref_id'];

    $sorgu = $db->prepare("INSERT INTO clients (lead_id, firma_adi, telefon, hizmet_turu, baslangic_tarihi, bitis_tarihi) VALUES (?, ?, ?, ?, ?, ?)");
    $ekle = $sorgu->execute([$lead_ref, $firma, $telefon, $hizmet, $baslangic, $bitis]);

    if ($ekle) {
        if(!empty($lead_ref)) {
            $db->query("UPDATE leads SET durum = 'musteri_oldu' WHERE id = $lead_ref");
        }
        header("Location: clients.php");
        exit;
    }
}

// LİSTELEME
$clients = $db->query("SELECT * FROM clients ORDER BY bitis_tarihi ASC")->fetchAll(PDO::FETCH_ASSOC);

// WhatsApp Temizleme Fonksiyonu (Boşlukları ve parantezleri siler)
function wp_format($tel) {
    // Sadece rakamları bırak
    $tel = preg_replace('/[^0-9]/', '', $tel);
    // Başında 0 varsa sil (90'a tamamlamak için)
    if (substr($tel, 0, 1) == '0') { $tel = substr($tel, 1); }
    // Başında 90 yoksa ekle
    if (substr($tel, 0, 2) != '90') { $tel = '90' . $tel; }
    return $tel;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Aktif Müşteriler</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <?php include 'inc/sidebar.php'; ?>

    <div class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Aktif Müşteriler</h1>

        <div class="bg-white p-6 rounded shadow mb-8 border-t-4 border-indigo-500">
            <h2 class="text-xl font-bold mb-4">Yeni Proje Başlat</h2>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
                <input type="hidden" name="lead_ref_id" value="<?= $gelen_lead_id ?>">

                <div class="lg:col-span-2">
                    <label class="text-xs text-gray-500">Firma Adı</label>
                    <input type="text" name="firma_adi" value="<?= $gelen_ad ?>" placeholder="Firma Adı" class="w-full border p-2 rounded" required>
                </div>

                <div class="lg:col-span-1">
                    <label class="text-xs text-gray-500">Telefon</label>
                    <input type="text" name="telefon" value="<?= $gelen_tel ?>" placeholder="555 123 45 67" class="w-full border p-2 rounded" required>
                </div>

                <div>
                    <label class="text-xs text-gray-500">Hizmet</label>
                    <select name="hizmet_turu" class="w-full border p-2 rounded">
                        <option value="Sosyal Medya">Sosyal Medya</option>
                        <option value="Google Ads">Google Ads</option>
                        <option value="Web Tasarım">Web Tasarım</option>
                        <option value="SEO">SEO</option>
                        <option value="Meta Reklam">Meta Reklam Y.</option>
                        
                    </select>
                </div>

                <div>
                    <label class="text-xs text-gray-500">Bitiş Tarihi</label>
                    <input type="date" name="bitis_tarihi" class="w-full border p-2 rounded" required>
                    <input type="hidden" name="baslangic_tarihi" value="<?= date('Y-m-d') ?>">
                </div>

                <div class="flex items-end">
                    <button type="submit" name="ekle" class="bg-indigo-600 text-white w-full py-2 rounded hover:bg-indigo-700 font-bold">Kaydet</button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($clients as $client): 
                $bugun = new DateTime();
                $bitis = new DateTime($client['bitis_tarihi']);
                $kalan_gun = $bugun->diff($bitis)->days;
                $durum_renk = ($bugun > $bitis) ? "border-red-500 bg-red-50" : (($kalan_gun < 5) ? "border-orange-500" : "border-green-500");
                
                // WhatsApp için numara hazırla
                $wp_no = wp_format($client['telefon']);
                $wp_mesaj = "Merhaba " . $client['firma_adi'] . ", hizmetinizle ilgili görüşmek istiyoruz.";
            ?>
            <div class="bg-white p-5 rounded-lg shadow border-l-4 <?= $durum_renk ?> relative group">
                
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-lg text-gray-800"><?= $client['firma_adi'] ?></h3>
                        <p class="text-xs text-gray-500"><?= $client['telefon'] ?></p>
                    </div>
                    <span class="text-xs font-semibold bg-gray-100 px-2 py-1 rounded border"><?= $client['hizmet_turu'] ?></span>
                </div>
                
                <div class="mt-4 text-sm text-gray-600 space-y-1">
                    <p class="flex items-center"><i class="far fa-calendar-alt w-6 text-gray-400"></i> Başlangıç: <?= date('d.m.Y', strtotime($client['baslangic_tarihi'])) ?></p>
                    <p class="flex items-center"><i class="far fa-calendar-check w-6 text-gray-400"></i> Bitiş: <b class="ml-1"><?= date('d.m.Y', strtotime($client['bitis_tarihi'])) ?></b></p>
                </div>

                <div class="mt-4 pt-3 border-t flex gap-2">
                    <a href="https://wa.me/<?= $wp_no ?>?text=<?= urlencode($wp_mesaj) ?>" target="_blank" class="flex-1 bg-green-500 hover:bg-green-600 text-white text-center py-2 rounded text-sm font-bold transition">
                        <i class="fab fa-whatsapp mr-1"></i> Mesaj At
                    </a>
                    
                    <a href="client_detail.php?id=<?= $client['id'] ?>" class="px-4 bg-slate-700 hover:bg-slate-800 text-white rounded text-sm font-bold transition flex items-center justify-center" title="Detayları Gör ve Yönet">
    Detay <i class="fas fa-arrow-right ml-2 text-xs"></i>
</a>
                </div>

                <div class="absolute top-2 right-2">
                    <?php if($bugun > $bitis): ?>
                        <i class="fas fa-exclamation-circle text-red-500 animate-pulse" title="Süre Doldu!"></i>
                    <?php endif; ?>
                </div>

            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>