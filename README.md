# Gazete Hacettepe - Semantik Web Servisi Projesi

Bu proje, Gazete Hacettepe haberlerini otomatik olarak çekerek Dublin Core (DC) standartlarında bir üst veri (metadata) servisi sunar.

## Kullanılan Teknolojiler
- **Dil:** PHP (Web Scraper ve API için)
- **Arayüz:** HTML5 & CSS
- **Standartlar:** Dublin Core Metadata Element Set (DCMES)
- **Format:** JSON / XML

## Dosya Yapısı
- `index.html`: Projenin ana giriş sayfası.
- `haberler.php`: Haberi canlı olarak çekip listeleyen arayüz.
- `api.php`: Haberleri makinelerin okuyabileceği JSON formatında sunan servis.
- `metadata.xml`: Projenin semantik kimlik bilgilerini içeren dosya.

## Kurulum ve Yayınlama
Kodlar GitHub üzerinde depolanmış ve FileZilla aracılığıyla üniversite sunucusuna (yunus.hacettepe.edu.tr) yüklenmiştir.