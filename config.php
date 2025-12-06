<?php
session_start();
$host = 'localhost';
$db   = 'ekiti_billing';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$ekiti_lgas = [
    'Ado', 'Ikere', 'Ijero', 'Efọn', 'Ekiti West', 'Emure', 'Ido-Osi', 'Ilejemeje',
    'Irepodun/Ifelodun', 'Ise/Orun', 'Gbonyin', 'Ekiti South-West', 'Ekiti East',
    'Moba', 'Oye', 'Ikole'
];

function isLoggedIn() {
    return isset($_SESSION['officer_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function generateReceiptNo($pdo) {
    $year = date('Y');
    do {
        $random = strtoupper(substr(md5(mt_rand()), 0, 8));
        $receipt = "EK{$year}-{$random}";
        $stmt = $pdo->prepare("SELECT id FROM bills WHERE receipt_no = ?");
        $stmt->execute([$receipt]);
    } while ($stmt->rowCount() > 0);
    return $receipt;
}
?>