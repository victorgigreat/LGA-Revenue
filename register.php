<?php 
include 'config.php';
requireLogin();

if ($_POST) {
    $business_name = trim($_POST['business_name']);
    $owner_name = trim($_POST['owner_name']);
    $business_address = trim($_POST['business_address']);
    $lga = $_POST['lga'];
    $owner_code = strtoupper(trim($_POST['owner_code']));
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $business_type = $_POST['business_type'];

    try {
        $sql = "INSERT INTO shop_owners 
                 (business_name, owner_name, business_address, lga, owner_code, phone, email, business_type)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$business_name, $owner_name, $business_address, $lga, $owner_code, $phone, $email, $business_type]);
        $success = "Shop owner registered successfully! Owner Code: <strong>$owner_code</strong>";
    } catch(PDOException $e) {
        $error = $e->getCode() == 23000 
            ? "Owner Code <strong>$owner_code</strong> already exists!" 
            : "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register Shop Owner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        // Auto uppercase owner code
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelector('[name="owner_code"]').addEventListener('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
    </script>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h4>Register New Shop Owner</h4>
            </div>
            <div class="card-body">
                <?php if(isset($success)) echo "<div class='alert alert-success mt-3'>$success</div>"; ?>
                <?php if(isset($error)) echo "<div class='alert alert-danger mt-3'>$error</div>"; ?>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6"><input type="text" name="business_name" class="form-control" placeholder="Business Name" required></div>
                        <div class="col-md-6"><input type="text" name="owner_name" class="form-control" placeholder="Owner Full Name" required></div>
                        <div class="col-12"><textarea name="business_address" class="form-control" placeholder="Business Address" required></textarea></div>
                        <div class="col-md-6">
                            <select name="lga" class="form-select" required>
                                <option value="">Select LGA</option>
                                <?php foreach($ekiti_lgas as $l): ?>
                                    <option><?=htmlspecialchars($l)?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6"><input type="text" name="owner_code" class="form-control" placeholder="Owner Code (e.g. OWN001)" required></div>
                        <div class="col-md-6"><input type="tel" name="phone" class="form-control" placeholder="Phone Number" required></div>
                        <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email (optional)"></div>
                        <div class="col-md-6">
                            <select name="business_type" class="form-select" required>
                                <option value="">Business Type</option>
                                <option>pos</option>
                                <option>restaurant</option>
                                <option>hotel</option>
                                <option>filing station</option>
                                <option>other</option>
                            </select>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-success btn-lg">Register Owner</button>
                            <a href="index.php" class="btn btn-secondary btn-lg">Back</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>