<?php
session_start();
require_once "baglanti.php";

// Giriş yapmayan kullanıcıları engelle.
if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.html");
    exit;
}

// Yönetici yetkisini kontrol et.
$sorgu = $baglanti->prepare(
    "SELECT rol FROM kullanicilar WHERE id = :id"
);

$sorgu->execute([
    ":id" => $_SESSION["kullanici_id"]
]);

if ($sorgu->fetchColumn() !== "admin") {
    http_response_code(403);
    exit("Bu işlem için yetkiniz yok.");
}

// Sadece POST isteklerini kabul et.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin-iletisim.php");
    exit;
}

// CSRF güvenlik kontrolü.
if (empty($_SESSION["admin_csrf_token"]) ||
    !is_string($_POST["csrf_token"] ?? null) ||
    !hash_equals(
        $_SESSION["admin_csrf_token"],
        $_POST["csrf_token"]
    )) {
    http_response_code(403);
    exit("Geçersiz güvenlik anahtarı.");
}

// Silinecek mesajın ID'sini al.
$mesaj_id = filter_input(
    INPUT_POST, "mesaj_id", FILTER_VALIDATE_INT
);

if (!$mesaj_id || $mesaj_id <= 0) {
    header("Location: admin-iletisim.php");
    exit;
}

// Mesajı veritabanından sil.
$silSorgu = $baglanti->prepare(
    "DELETE FROM iletisim_mesajlari WHERE id = :id"
);

$silSorgu->execute([
    ":id" => $mesaj_id
]);

header("Location: admin-iletisim.php");
exit;