<?php
require_once 'vendor/tcpdf/tcpdf.php';
include 'config.php';
requireLogin();

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM bills WHERE id = ?");
$stmt->execute([$id]);
$bill = $stmt->fetch();

if (!$bill) die("Bill not found");

// Create PDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator('Ekiti Revenue Service');
$pdf->SetAuthor($_SESSION['officer_name']);
$pdf->SetTitle('Tax Receipt - ' . $bill['receipt_no']);
$pdf->SetMargins(15, 15, 15);
$pdf->AddPage();

$html = '
<h1 style="text-align:center; color:#003300;">EKITI STATE INTERNAL REVENUE SERVICE</h1>
<h3 style="text-align:center;">OFFICIAL TAX RECEIPT</h3>
<hr>
<table border="0" cellpadding="5">
    <tr><td><strong>Receipt No:</strong></td><td>' . $bill['receipt_no'] . '</td></tr>
    <tr><td><strong>Date Issued:</strong></td><td>' . date('d F Y', strtotime($bill['issue_date'])) . '</td></tr>
    <tr><td><strong>LGA:</strong></td><td>' . $bill['lga'] . '</td></tr>
    <tr><td><strong>Payer/Business:</strong></td><td>' . htmlspecialchars($bill['payer_name']) . '</td></tr>
    <tr><td><strong>Address:</strong></td><td>' . nl2br(htmlspecialchars($bill['business_address'])) . '</td></tr>
    <tr><td><strong>Business Type:</strong></td><td>' . ucwords(str_replace('_', ' ', $bill['business_type'])) . '</td></tr>
    <tr><td><strong>Description:</strong></td><td>' . ($bill['description'] ?: 'Annual Tax Assessment') . '</td></tr>
    <tr><td><strong>Amount Payable:</strong></td><td><h2>₦' . number_format($bill['amount'], 2) . '</h2></td></tr>
    <tr><td><strong>Officer:</strong></td><td>' . htmlspecialchars($bill['rate_officer']) . '</td></tr>
    <tr><td><strong>Remark:</strong></td><td>' . ($bill['remark'] ?: 'N/A') . '</td></tr>
</table>
<br><br>
<p style="text-align:center; font-size:10px;">This is a computer-generated receipt. No signature required.</p>
';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('Receipt_' . $bill['receipt_no'] . '.pdf', 'I');
?>