<?php
session_start();

if (empty($_SESSION["admin_csrf_token"])) {
    $_SESSION["admin_csrf_token"] = bin2hex(random_bytes(32));
}
require_once "baglanti.php";

// Giriş yapmayan kullanıcıları engelle.
if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.html");
    exit;
}

// Kullanıcının yönetici olup olmadığını kontrol et.
$sorgu = $baglanti->prepare(
    "SELECT rol FROM kullanicilar WHERE id = :id"
);

$sorgu->execute([
    ":id" => $_SESSION["kullanici_id"]
]);

if ($sorgu->fetchColumn() !== "admin") {
    http_response_code(403);
    exit("Bu sayfaya erişim yetkiniz yok.");
}

// İletişim mesajlarını veritabanından getir.
$mesajSorgu = $baglanti->query(
    "SELECT * FROM iletisim_mesajlari ORDER BY id DESC"
);

$mesajlar = $mesajSorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim Mesajları | OtoBul</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        header {
            background: #1769aa;
            color: white;
            padding: 20px 30px;
        }

        main {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }

        .mesaj-kutusu {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000012;
            overflow-wrap: anywhere;
        }

        a {
            color: #1769aa;
        }
    </style>

    <link rel="stylesheet" href="responsive.css">
</head>

<body>

<header>
    <h2>OtoBul | İletişim Mesajları</h2>
</header>

<main>

    <a href="admin.php">← Yönetici Paneline Dön</a>

    <h2>Gelen Mesajlar</h2>

    <?php if (empty($mesajlar)): ?>

        <p>Henüz iletişim mesajı bulunmuyor.</p>

    <?php else: ?>

        <?php foreach ($mesajlar as $mesaj): ?>

            <div class="mesaj-kutusu">

                <p><strong>Mesaj No:</strong>
                    <?= (int) $mesaj["id"] ?>
                </p>

                <p><strong>Ad Soyad:</strong>
                    <?= htmlspecialchars($mesaj["ad_soyad"], ENT_QUOTES, "UTF-8") ?>
                </p>

                <p><strong>E-posta:</strong>
                    <?= htmlspecialchars($mesaj["email"], ENT_QUOTES, "UTF-8") ?>
                </p>

                <p><strong>Tarih:</strong>
                    <?= htmlspecialchars($mesaj["olusturma_tarihi"], ENT_QUOTES, "UTF-8") ?>
                </p>

                <p><strong>Mesaj:</strong></p>

<p>
    <?= nl2br(htmlspecialchars($mesaj["mesaj"], ENT_QUOTES, "UTF-8")) ?>
</p>

<form action="admin-iletisim-sil.php" method="POST">

    <input type="hidden" name="mesaj_id"
           value="<?= (int) $mesaj["id"] ?>">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION["admin_csrf_token"], ENT_QUOTES, "UTF-8") ?>">

    <button type="submit" style="
        background-color:#c0392b;
        color:white;
        border:none;
        padding:10px 18px;
        border-radius:6px;
        cursor:pointer;">
         Mesajı Sil
    </button>

</form>

</div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

</body>
</html>