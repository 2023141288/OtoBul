<?php
ini_set("display_errors", 1);
error_reporting(E_ALL);

require_once "baglanti.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: iletisim.html");
    exit;
}

$ad_soyad = trim($_POST["ad"] ?? "");
$email = trim($_POST["email"] ?? "");
$mesaj = trim($_POST["mesaj"] ?? "");

if ($ad_soyad === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $mesaj === "" ||
    mb_strlen($ad_soyad) > 100 ||
    strlen($email) > 255 ||
    mb_strlen($mesaj) > 3000) {

    header("Location: iletisim.html?hata=1");
    exit;
}

$sorgu = $baglanti->prepare(
    "INSERT INTO iletisim_mesajlari (ad_soyad, email, mesaj)
     VALUES (:ad_soyad, :email, :mesaj)"
);

$sorgu->execute([
    ":ad_soyad" => $ad_soyad,
    ":email" => $email,
    ":mesaj" => $mesaj
]);

header("Location: iletisim.html?basarili=1");
exit;