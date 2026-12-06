
#  OtoBul – Otomobil Alım Satım ve İlan Sistemi

## 📌 Proje Hakkında

OtoBul, otomobil almak ve satmak isteyen kullanıcıları güvenli ve kullanımı kolay bir arayüz sunan bir platformda bu kişileri bir araya getirmek amacıyla geliştirilen bir web uygulamasıdır.


##  Projenin Amacı

- Kullanıcıların kolayca otomobil ilanı oluşturabilmesi.
- İhtiyaçlarına uygun araçları arayabilmesi ve filtreleyebilmesi.
- Alıcıların ve satıcıların iletişim kurabilmesi.
- Yönetici onayı ile ilanların kontrollü şekilde yayınlanması.


## 💻 Kullanılan Teknolojiler

| Teknoloji | Kullanım Amacı |
|---|---|
| HTML | Sayfa yapısının oluşturulması |
| CSS | Arayüz ve mobil uyumlu tasarım |
| JavaScript | Dinamik kullanıcı işlemleri |
| PHP | Sunucu taraflı işlemler |
| MySQL | Veritabanı yönetimi |
| PDO | Veritabanı bağlantısı ve sorgular |
| JSON | İl ve ilçe bilgilerinin kullanılması |
| Git ve GitHub | Sürüm kontrolü |

## ⚙️ Proje Özellikleri

### Kullanıcı İşlemleri

- Kullanıcı kaydı
- Kullanıcı girişi ve çıkışı
- Hesap bilgileri
- Oturum yönetimi

### İlan İşlemleri

- Araç ilanı oluşturma
- İlan düzenleme ve silme
- Araç fotoğrafları yükleme
- İlan detaylarını görüntüleme
- Araç arama ve filtreleme
- Favori ilanlara ekleme ve çıkarma

### Mesajlaşma Sistemi

- Alıcı ve satıcı arasında mesajlaşma
- Okunmamış mesaj bildirimi
- Konuşmaları görüntüleme

### Yönetici Paneli

- Bekleyen ilanları inceleme
- İlanları onaylama ve reddetme
- İlan ret gerekçesi belirtme
- Düzenlenen ilanları tekrar değerlendirme

### Mobil Uyumluluk

- Telefon, tablet ve bilgisayar ekranlarına uyumlu tasarım
- Responsive CSS kullanımı

## 🔒 Güvenlik Önlemleri

- PDO hazırlanmış sorguları ile SQL Injection koruması
- Password Hash ile güvenli şifre saklama
- Password Verify ile şifre doğrulama
- Session ile oturum yönetimi
- Başarılı girişte oturum kimliğinin yenilenmesi
- Yetkisiz erişim kontrolü
- Yönetici rolü kontrolü
- Yönetici işlemlerinde CSRF koruması
- HTML çıktılarında XSS koruması
- Sunucu taraflı veri doğrulama
- Hassas bağlantı bilgilerinin .gitignore ile korunması

##  Çalıştırma Ortamı

Proje geliştirilirken aşağıdaki araçlar kullanılmaktadır:

- Visual Studio Code
- PHP 8
- MySQL
- MySQL Workbench
- Git ve GitHub

Proje, PHP'nin kendi yerel sunucusu üzerinden çalıştırılmaktadır.

```bash
php -S localhost:8000
```

Tarayıcı üzerinden aşağıdaki adrese erişilebilir:

http://localhost:8000

Veritabanı bağlantı dosyası güvenlik nedeniyle GitHub deposunda paylaşılmamaktadır. Projenin çalıştırılması için MySQL veritabanının ve bağlantı bilgilerinin yapılandırılması gerekmektedir.

##  Gelecekte Yapılması Planlanan Geliştirmeler

- Yapay zekâ destekli otomobil öneri sistemi


## Proje Durumu

Projenin geliştirilmesi devam etmektedir.
