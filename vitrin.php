
<?php
require_once "baglanti.php";

// Yalnızca yönetici tarafından onaylanan ilanlar
$sorgu = $baglanti->prepare("
    SELECT
        i.id,
        (
            SELECT f.dosya_yolu
            FROM ilan_fotograflari f
            WHERE f.ilan_id = i.id
            ORDER BY f.kapak_mi DESC, f.id ASC
            LIMIT 1
        ) AS kapak_fotografi
    FROM ilanlar i
    WHERE i.durum = 'onaylandi'
    ORDER BY i.olusturma_tarihi DESC
");

$sorgu->execute();
$ilanlar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitrindeki İlanlar - OtoBul</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
        }

        header {
            background: #1769aa;
            color: white;
            padding: 20px 8%;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        main {
            padding: 30px 8%;
        }

        .ilanlar {
            display: grid;
            grid-template-columns:
                repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .ilan {
            display: block;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .ilan:hover {
            transform: translateY(-5px);
        }

        .ilan img {
            display: block;
            width: 100%;
            height: 200px;
            object-fit: contain;
        }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

<header>
    <a href="index.html">← OtoBul Ana Sayfa</a>
</header>

<main>
    <h1>🚗 Vitrindeki İlanlar</h1>
    <p>İlan detaylarını görüntülemek için giriş yapın veya kayıt olun.</p>

    <div class="ilanlar">
        <?php foreach ($ilanlar as $ilan): ?>
            <?php if (!empty($ilan["kapak_fotografi"])): ?>
                <a class="ilan" href="giris.html">
                    <img
                        src="<?= htmlspecialchars(
                            $ilan["kapak_fotografi"],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        alt="Araç fotoğrafı"
                    >
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <?php if (empty($ilanlar)): ?>
        <p>Henüz vitrinde ilan bulunmuyor.</p>
    <?php endif; ?>
</main>

</body>
</html>
