<?php
include 'config.php';
requireLogin();

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM bills WHERE id = ?");
$stmt->execute([$id]);
$bill = $stmt->fetch();

if (!$bill) die("Bill not found");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Receipt - <?=$bill['receipt_no']?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>@media print { body { margin: 0; } .no-print { display: none; } }</style>
</head>
<body class="bg-white">
<div class="container mt-5">
    <div class="card border-dark">
        <div class="card-header text-center bg-primary text-white">
            <h3>EKITI STATE INTERNAL REVENUE SERVICE</h3>
            <h5>Official Tax Receipt</h5>
        </div>
        <div class="card-body">
            <p><strong>Receipt No:</strong> <?=$bill['receipt_no']?></p>
            <p><strong>Date Issued:</strong> <?=date('d M Y', strtotime($bill['issue_date']))?></p>
            <p><strong>LGA:</strong> <?=$bill['lga']?></p>
            <p><strong>Payer:</strong> <?=$bill['payer_name']?></p>
            <p><strong>Owner Code:</strong> <?=$bill['owner_code']?></p>
            <p><strong>Address:</strong> <?=$bill['business_address']?></p>
            <p><strong>Business Type:</strong> <?=ucwords(str_replace('_', ' ', $bill['business_type']))?></p>
            <p><strong>Description:</strong> <?=$bill['description'] ?: 'Tax Assessment'?></p>
            <h2 class="text-end text-danger">Amount: ₦<?=number_format($bill['amount'], 2)?></h2>
            <hr>
            <p><strong>Officer:</strong> <?=$bill['rate_officer']?></p>
            <p><strong>Remark:</strong> <?=$bill['remark'] ?: 'N/A'?></p>
        </div>
        <div class="card-footer text-center no-print">
            <button onclick="window.print()" class="btn btn-success">Print Receipt</button>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>
</body>
</html>