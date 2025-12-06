<?php include 'config.php';
$error = '';
if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM officers WHERE username = ?");
    $stmt->execute([$username]);
    $officer = $stmt->fetch();

    if ($officer && password_verify($password, $officer['password'])) {
        $_SESSION['officer_id'] = $officer['id'];
        $_SESSION['officer_name'] = $officer['fullname'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html><head><title>Officer Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }
        body {
            background: url('assets/ekiti-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }
        /* body::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.58); /* Dark overlay for perfect text readability */
            z-index: 1;
		} */
    </style>

</head><body class="bg-primary">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Ekiti Revenue Service</h4>
                    <small>Officer Login</small>
                </div>
                <div class="card-body">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?=$error?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <hr>
                    <small class="text-muted">Default: admin / admin123</small>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>