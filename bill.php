<?php include 'config.php';
if ($_POST) {
    $lga = $_POST['lga'];
    $payer_name = trim($_POST['payer_name']);
    $address = trim($_POST['address']);
    $amount = $_POST['amount'];
    $business_type = $_POST['business_type'];
    $description = trim($_POST['description']);
    $officer = trim($_POST['officer']);
    $remark = trim($_POST['remark']);
    $owner_code = trim($_POST['owner_code']);

    $receipt_no = generateReceiptNo($pdo);

    $sql = "INSERT INTO bills (lga, payer_name, business_address, receipt_no, amount, business_type, description, rate_officer, remark, owner_code)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$lga, $payer_name, $address, $receipt_no, $amount, $business_type, $description, $officer, $remark, $owner_code]);
    $bill_id = $pdo->lastInsertId();
    header("Location: receipt.php?id=$bill_id");
    exit;
}
?>
<!DOCTYPE html>
<html><head><title>Issue Bill</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

 <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ownerCodeInput = document.getElementById('owner_code');
            ownerCodeInput.addEventListener('blur', function() {
                let code = this.value.trim().toUpperCase();
                if (code === '') return;

                fetch(`bill.php?fetch_owner=${encodeURIComponent(code)}`)
                    .then(r => r.json())
                    .then(data => {
                        if (data && !data.error) {
                            document.querySelector('[name="payer_name"]').value = data.owner_name + ' - ' + data.business_name;
                            document.querySelector('[name="address"]').value = data.business_address;
                            document.querySelector('[name="lga"]').value = data.lga;
                            if (data.business_type) {
                                document.querySelector('[name="business_type"]').value = data.business_type;
                            }
                            // optional nice message
                            ownerCodeInput.style.borderColor = '#28a745';
                        } else {
                            alert('Owner Code not found. Please register the owner first.');
                            ownerCodeInput.style.borderColor = '#dc3545';
                        }
                    })
                    .catch(() => {
                        ownerCodeInput.style.borderColor = '#dc3545';
                    });
            });

            // Auto uppercase
            ownerCodeInput.addEventListener('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
    </script>

</head><body class="bg-light">
<div class="container py-5">
    <div class="col-md-9 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4>Issue Tax / Bill</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <select name="lga" class="form-select" required>
                                <option value="">Select LGA</option>
                                <?php foreach($ekiti_lgas as $lga): ?>
                                    <option><?=htmlspecialchars($lga)?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6"><input type="text" name="payer_name" class="form-control" placeholder="Name of Payer / Business" required></div>
                        <div class="col-12"><textarea name="address" class="form-control" placeholder="Business Address" required></textarea></div>
                        <div class="col-md-4"><input type="number" step="0.01" name="amount" class="form-control" placeholder="Amount Payable (₦)" required></div>
                        <div class="col-md-4">
                            <select name="business_type" class="form-select" required>
                                <option value="">Business Type</option>
                                <option>pos</option>
                                <option>restaurant</option>
                                <option>hotel</option>
                                <option>filing station</option>
                                <option>other</option>
                            </select>
                        </div>
                        <div class="col-md-4"><input type="text" name="officer" class="form-control" placeholder="Rate Officer Name" required></div>
                         <div class="col-md-6">
                            <input type="text" id="owner_code" name="owner_code" class="form-control" placeholder="Owner Code (e.g. OWN001)" required>
                            <small class="text-muted">Type owner code → auto-fill details</small>
                        </div>
                        <div class="col-12"><textarea name="description" class="form-control" placeholder="Description (e.g. Annual Shop Rate 2025)"></textarea></div>
                        <div class="col-12"><textarea name="remark" class="form-control" >Please ensure to pay up your tax within 7 days of receiving this bill to avoid penalty!</textarea></div>
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Generate & Print Bill</button>
                            <a href="index.php" class="btn btn-secondary btn-lg">Back</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body></html>