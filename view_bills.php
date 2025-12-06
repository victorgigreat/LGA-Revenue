<?php 
include 'config.php'; requireLogin();
$search = strtoupper(trim($_GET['owner_code'] ?? '')); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Bills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3>Search Bills by Owner Code</h3>
    <form class="mb-4">
        <div class="row g-3">
            <div class="col-md-4">
                <input type="text" name="owner_code" class="form-control" placeholder="Enter Owner Code" value="<?=htmlspecialchars($search)?>">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Search</button>
            </div>
        </div>
    </form>

    <?php if($search): 
        $stmt = $pdo->prepare("SELECT b.*, s.owner_name, s.business_name, s.phone, s.business_address, s.lga 
                               FROM bills b 
                               LEFT JOIN shop_owners s ON b.owner_code = s.owner_code 
                               WHERE b.owner_code = ? 
                               ORDER BY b.issue_date DESC");
        $stmt->execute([$search]);
        $bills = $stmt->fetchAll();
    ?>
        <h4>Results for <strong><?=htmlspecialchars($search)?></strong></h4>
        <?php if(empty($bills)): ?>
            <div class="alert alert-warning">No bills found for owner code: <?=htmlspecialchars($search)?></div>
        <?php else: ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Receipt No</th>
                        <th>Owner Code</th>
                        <th>Payer / Business</th>
                        <th>Phone</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Officer</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bills as $b): ?>
                    <tr>
                        <td><?=$b['receipt_no']?></td>
                        <td><?=$b['owner_code']?></td>
                        <td><?=htmlspecialchars($b['payer_name'])?><br>
                            <small class="text-muted"><?=htmlspecialchars($b['business_name'] ?? $b['payer_name'])?></small>
                        </td>
                        <td><?=$b['phone'] ?? '—'?></td>
                        <td>₦<?=number_format($b['amount'],2)?></td>
                        <td><?=date('d/m/Y', strtotime($b['issue_date']))?></td>
                        <td><?=htmlspecialchars($b['rate_officer'])?></td>
                        <td>
                            <a href="receipt.php?id=<?=$b['id']?>" class="btn btn-sm btn-info text-white">View</a>
                            <a href="pdf_export.php?id=<?=$b['id']?>" class="btn btn-sm btn-danger">PDF</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
    <a href="index.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>