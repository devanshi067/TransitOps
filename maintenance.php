<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_id = $_POST['vehicle_id'];
    $maintenance_type = $_POST['maintenance_type'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $cost = $_POST['cost'];
    $vendor = $_POST['vendor'];
    $next_service_km = $_POST['next_service_km'];
    $next_service_date = $_POST['next_service_date'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare('INSERT INTO maintenance (vehicle_id, maintenance_type, description, date, cost, vendor, next_service_km, next_service_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$vehicle_id, $maintenance_type, $description, $date, $cost, $vendor, $next_service_km, $next_service_date, $status]);

    if ($status === 'In Progress') {
        $pdo->prepare('UPDATE vehicles SET status = ? WHERE id = ?')->execute(['In Shop', $vehicle_id]);
    } elseif ($status === 'Completed') {
        $pdo->prepare('UPDATE vehicles SET status = ? WHERE id = ?')->execute(['Available', $vehicle_id]);
    }

    header('Location: maintenance.php');
    exit;
}

$vehicles = $pdo->query('SELECT * FROM vehicles')->fetchAll();
$maintenance = $pdo->query('SELECT m.*, v.registration_number FROM maintenance m JOIN vehicles v ON m.vehicle_id=v.id ORDER BY m.id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance - TransitOps</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="d-flex">
        <aside class="sidebar bg-dark text-white p-3">
            <h4 class="mb-4"><i class="fa-solid fa-bus"></i> TransitOps</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link text-white" href="index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="vehicles.php"><i class="fa-solid fa-truck"></i> Vehicles</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="drivers.php"><i class="fa-solid fa-user-group"></i> Drivers</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="trips.php"><i class="fa-solid fa-route"></i> Trips</a></li>
                <li class="nav-item"><a class="nav-link text-white active" href="maintenance.php"><i class="fa-solid fa-screwdriver-wrench"></i> Maintenance</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>
        <main class="flex-grow-1 p-4 bg-light">
            <h2 class="mb-4">Maintenance</h2>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title">Log Maintenance</h5>
                    <form method="post" class="row g-3">
                        <div class="col-md-4">
                            <select class="form-select" name="vehicle_id" required>
                                <?php foreach ($vehicles as $vehicle): ?><option value="<?php echo $vehicle['id']; ?>"><?php echo htmlspecialchars($vehicle['registration_number']); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><input class="form-control" name="maintenance_type" placeholder="Maintenance Type" required></div>
                        <div class="col-md-4"><input class="form-control" name="description" placeholder="Description"></div>
                        <div class="col-md-4"><input class="form-control" name="date" type="date" required></div>
                        <div class="col-md-4"><input class="form-control" name="cost" step="0.01" placeholder="Cost" required></div>
                        <div class="col-md-4"><input class="form-control" name="vendor" placeholder="Vendor"></div>
                        <div class="col-md-4"><input class="form-control" name="next_service_km" step="0.01" placeholder="Next Service KM"></div>
                        <div class="col-md-4"><input class="form-control" name="next_service_date" type="date"></div>
                        <div class="col-md-4">
                            <select class="form-select" name="status">
                                <option>Scheduled</option>
                                <option>In Progress</option>
                                <option>Completed</option>
                            </select>
                        </div>
                        <div class="col-12"><button class="btn btn-danger">Save Maintenance</button></div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Maintenance Log</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Vehicle</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Cost</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($maintenance as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['registration_number']); ?></td>
                                        <td><?php echo htmlspecialchars($item['maintenance_type']); ?></td>
                                        <td><?php echo htmlspecialchars($item['date']); ?></td>
                                        <td><?php echo htmlspecialchars($item['cost']); ?></td>
                                        <td><?php echo htmlspecialchars($item['status']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>