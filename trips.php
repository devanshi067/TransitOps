<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trip_number = 'TRIP-' . uniqid();
    $source = $_POST['source'];
    $destination = $_POST['destination'];
    $vehicle_id = $_POST['vehicle_id'];
    $driver_id = $_POST['driver_id'];
    $cargo_type = $_POST['cargo_type'];
    $cargo_weight = $_POST['cargo_weight'];
    $planned_distance = $_POST['planned_distance'];
    $start_date = $_POST['start_date'];
    $expected_end_date = $_POST['expected_end_date'];
    $revenue = $_POST['revenue'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare('INSERT INTO trips (trip_number, source, destination, vehicle_id, driver_id, cargo_type, cargo_weight, planned_distance, start_date, expected_end_date, revenue, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$trip_number, $source, $destination, $vehicle_id, $driver_id, $cargo_type, $cargo_weight, $planned_distance, $start_date, $expected_end_date, $revenue, $status]);

    header('Location: trips.php');
    exit;
}

$vehicles = $pdo->query('SELECT * FROM vehicles')->fetchAll();
$drivers = $pdo->query('SELECT * FROM drivers')->fetchAll();
$trips = $pdo->query('SELECT t.*, v.registration_number, d.driver_name FROM trips t JOIN vehicles v ON t.vehicle_id=v.id JOIN drivers d ON t.driver_id=d.id ORDER BY t.id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trips - TransitOps</title>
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
                <li class="nav-item"><a class="nav-link text-white active" href="trips.php"><i class="fa-solid fa-route"></i> Trips</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="maintenance.php"><i class="fa-solid fa-screwdriver-wrench"></i> Maintenance</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>
        <main class="flex-grow-1 p-4 bg-light">
            <h2 class="mb-4">Trips</h2>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title">Create Trip</h5>
                    <form method="post" class="row g-3">
                        <div class="col-md-4"><input class="form-control" name="source" placeholder="Source" required></div>
                        <div class="col-md-4"><input class="form-control" name="destination" placeholder="Destination" required></div>
                        <div class="col-md-4">
                            <select class="form-select" name="vehicle_id" required>
                                <?php foreach ($vehicles as $vehicle): ?><option value="<?php echo $vehicle['id']; ?>"><?php echo htmlspecialchars($vehicle['registration_number']); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" name="driver_id" required>
                                <?php foreach ($drivers as $driver): ?><option value="<?php echo $driver['id']; ?>"><?php echo htmlspecialchars($driver['driver_name']); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><input class="form-control" name="cargo_type" placeholder="Cargo Type" required></div>
                        <div class="col-md-4"><input class="form-control" name="cargo_weight" step="0.01" placeholder="Cargo Weight" required></div>
                        <div class="col-md-4"><input class="form-control" name="planned_distance" step="0.01" placeholder="Planned Distance" required></div>
                        <div class="col-md-4"><input class="form-control" name="start_date" type="date" required></div>
                        <div class="col-md-4"><input class="form-control" name="expected_end_date" type="date" required></div>
                        <div class="col-md-4"><input class="form-control" name="revenue" step="0.01" placeholder="Revenue" required></div>
                        <div class="col-md-4">
                            <select class="form-select" name="status">
                                <option>Draft</option>
                                <option>Dispatched</option>
                                <option>Completed</option>
                                <option>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-12"><button class="btn btn-warning">Save Trip</button></div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Trip List</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Trip #</th>
                                    <th>Source</th>
                                    <th>Destination</th>
                                    <th>Vehicle</th>
                                    <th>Driver</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($trips as $trip): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($trip['trip_number']); ?></td>
                                        <td><?php echo htmlspecialchars($trip['source']); ?></td>
                                        <td><?php echo htmlspecialchars($trip['destination']); ?></td>
                                        <td><?php echo htmlspecialchars($trip['registration_number']); ?></td>
                                        <td><?php echo htmlspecialchars($trip['driver_name']); ?></td>
                                        <td><?php echo htmlspecialchars($trip['status']); ?></td>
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