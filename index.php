<?php include 'config.php'; requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ekiti Revenue Service - Dashboard</title>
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
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.58); /* Dark overlay for perfect text readability */
            z-index: 1;
        }
        .content {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background: rgba(0, 60, 0, 0.9); /* Green tint to match Ekiti theme */
            backdrop-filter: blur(8px);
            border: none;
        }
        .card {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 15px;
        }
        .btn {
            border-radius: 12px;
            font-weight: 600;
            padding: 1.8rem 1rem;
            font-size: 1.1rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            transition: all 0.3s;
        }
        .btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
        }
    </style>
</head>
<body>
    <div class="content">
        <!-- Navbar -->
        <nav class="navbar navbar-dark">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1">
                    <strong>Ekiti State Internal Revenue Service</strong>
                </span>
                <div>
                    <span class="text-white me-4">Welcome, <?=htmlspecialchars($_SESSION['officer_name'])?></span>
                    <a href="logout.php" class="btn btn-outline-light">Logout</a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="container py-5 flex-grow-1 d-flex align-items-center">
            <div class="row g-5 w-100">
                <div class="col-md-4 mx-auto">
                    <a href="register.php" class="text-decoration-none">
                        <div class="card text-center p-5 shadow-lg btn btn-success text-white h-100">
                            <h4 style="color: #000;">Register Shop Owner</h4>
                            <p class="mb-0" style="color: #000;">Onboard new businesses</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mx-auto">
                    <a href="bill.php" class="text-decoration-none">
                        <div class="card text-center p-5 shadow-lg btn btn-primary text-white h-100" >
                            <h4 style="color: #000;">Issue New Bill</h4>
                            <p class="mb-0" style="color: #000;">Generate new revenue bills</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mx-auto">
                    <a href="view_bills.php" class="text-decoration-none">
                        <div class="card text-center p-5 shadow-lg btn btn-info text-white h-100">
                            <h4 style="color: #000;">View & Search Bills</h4>
                            <p class="mb-0" style="color: #000;">Search by owner code</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center py-4 text-white" style="background: rgba(0,0,0,0.7);">
            © 2025 Ekiti State Internal Revenue Service - Land of Honour
        </div>
    </div>
</body>
</html>