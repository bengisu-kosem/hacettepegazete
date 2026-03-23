<?php
// 1. Veri Çekme Motoru (Scraper)
$url = "https://gazete.hacettepe.edu.tr/";
$html = @file_get_contents($url);

// Hata kontrolü
if (!$html) {
    die("Siteye erişilemedi. Lütfen internet bağlantınızı kontrol edin.");
}

// Haber bloklarını ayıkla
preg_match_all('/<article class="item">(.*?)<\/article>/s', $html, $matches);

$haberListesi = [];
foreach ($matches[1] as $item) {
    preg_match('/<h3 class="title"><a href="(.*?)".*?>(.*?)<\/a><\/h3>/', $item, $details);
    preg_match('/<img src="(.*?)"/', $item, $image);
    preg_match('/<div class="desc">(.*?)<\/div>/', $item, $desc);

    $haberListesi[] = [
        'baslik' => strip_tags($details[2] ?? "Haber Başlığı"),
        'link'   => $details[1] ?? "#",
        'resim'  => $image[1] ?? "https://via.placeholder.com/300x200?text=Resim+Yok",
        'ozet'   => strip_tags($desc[1] ?? "Haber özeti bulunamadı.")
    ];
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canlı Haber Beslemesi | Gazete Hacettepe</title>
    <style>
        /* Modern Tasarım CSS */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .header { text-align: center; margin-bottom: 40px; border-bottom: 3px solid #ce1126; padding-bottom: 10px; }
        .header h1 { color: #ce1126; margin: 0; }
        .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #555; font-weight: bold; }
        
        /* Haber Kartları Düzeni */
        .news-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; }
        .news-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.05); transition: 0.3s; border: 1px solid #eee; }
        .news-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .news-card img { width: 100%; height: 200px; object-fit: cover; }
        .news-content { padding: 20px; }
        .news-content h3 { font-size: 1.15rem; margin: 0 0 10px; color: #333; line-height: 1.4; }
        .news-content p { color: #666; font-size: 0.9rem; line-height: 1.6; height: 60px; overflow: hidden; }
        .read-more { display: inline-block; margin-top: 15px; color: #ce1126; text-decoration: none; font-weight: bold; font-size: 0.85rem; }
        
        /* Alt Bilgi */
        .footer { text-align: center; margin-top: 50px; padding: 20px; color: #888; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.html" class="back-btn">← Ana Sayfaya Dön</a>
    
    <div class="header">
        <h1>Gazete Hacettepe Canlı Yayın</h1>
        <p>Otomatik Veri Çekme (Scraping) Sistemi</p>
    </div>

    <div class="news-grid">
        <?php foreach ($haberListesi as $haber): ?>
            <div class="news-card">
                <img src="<?php echo $haber['resim']; ?>" alt="Haber Görseli">
                <div class="news-content">
                    <h3><?php echo $haber['baslik']; ?></h3>
                    <p><?php echo $haber['ozet']; ?></p>
                    <a href="<?php echo $haber['link']; ?>" target="_blank" class="read-more">HABERİN TAMAMI (dc:identifier) →</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="footer">
        Bu sayfa <strong>PHP DOM Scraper</strong> kullanılarak otomatik oluşturulmuştur. <br>
        Üst Veri Standartı: <strong>Dublin Core</strong>
    </div>
</div>

</body>
</html>