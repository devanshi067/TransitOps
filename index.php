<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TransitOps Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="d-flex">
        <aside class="sidebar bg-dark text-white p-3">
            <h4 class="mb-4"><i class="fa-solid fa-bus"></i> TransitOps</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link text-white active" href="index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="vehicles.php"><i class="fa-solid fa-truck"></i> Vehicles</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="drivers.php"><i class="fa-solid fa-user-group"></i> Drivers</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="trips.php"><i class="fa-solid fa-route"></i> Trips</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="maintenance.php"><i class="fa-solid fa-screwdriver-wrench"></i> Maintenance</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>
        <main class="flex-grow-1 p-4 bg-light">
            <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow-sm mb-4">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                </div>
            </nav>

            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Total Vehicles</h6>
                                    <h3><?php echo $pdo->query('SELECT COUNT(*) FROM vehicles')->fetchColumn(); ?></h3>
                                </div>
                                <div class="icon-box bg-primary text-white"><i class="fa-solid fa-truck"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Total Drivers</h6>
                                    <h3><?php echo $pdo->query('SELECT COUNT(*) FROM drivers')->fetchColumn(); ?></h3>
                                </div>
                                <div class="icon-box bg-success text-white"><i class="fa-solid fa-user-group"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Active Trips</h6>
                                    <h3><?php echo $pdo->query("SELECT COUNT(*) FROM trips WHERE status='Dispatched' OR status='On Trip'")->fetchColumn(); ?></h3>
                                </div>
                                <div class="icon-box bg-warning text-white"><i class="fa-solid fa-route"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Fuel Cost</h6>
                                    <h3>$<?php echo number_format($pdo->query('SELECT COALESCE(SUM(cost),0) FROM fuel_logs')->fetchColumn(), 2); ?></h3>
                                </div>
                                <div class="icon-box bg-info text-white"><i class="fa-solid fa-gas-pump"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title">Fleet Overview</h5>
                            <p class="text-muted">A quick snapshot of your fleet operations.</p>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Trip</th>
                                            <th>Vehicle</th>
                                            <th>Driver</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $trips = $pdo->query('SELECT t.trip_number, v.registration_number, d.driver_name, t.status FROM trips t JOIN vehicles v ON t.vehicle_id=v.id JOIN drivers d ON t.driver_id=d.id ORDER BY t.id DESC LIMIT 5')->fetchAll();
                                        foreach ($trips as $trip) {
                                            echo '<tr><td>' . htmlspecialchars($trip['trip_number']) . '</td><td>' . htmlspecialchars($trip['registration_number']) . '</td><td>' . htmlspecialchars($trip['driver_name']) . '</td><td><span class="badge bg-primary">' . htmlspecialchars($trip['status']) . '</span></td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title">Quick Actions</h5>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><a href="vehicles.php" class="text-decoration-none">Manage Vehicles</a></li>
                                <li class="list-group-item"><a href="drivers.php" class="text-decoration-none">Manage Drivers</a></li>
                                <li class="list-group-item"><a href="trips.php" class="text-decoration-none">Manage Trips</a></li>
                                <li class="list-group-item"><a href="reports.php" class="text-decoration-none">View Reports</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>