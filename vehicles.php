<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'update' && !empty($_POST['id'])) {
        $stmt = $pdo->prepare('UPDATE vehicles SET registration_number=?, vehicle_name=?, vehicle_model=?, vehicle_type=?, manufacturer=?, year=?, max_load_capacity=?, odometer=?, purchase_cost=?, purchase_date=?, insurance_expiry=?, rc_expiry=?, status=? WHERE id=?');
        $stmt->execute([
            $_POST['registration_number'],
            $_POST['vehicle_name'],
            $_POST['vehicle_model'],
            $_POST['vehicle_type'],
            $_POST['manufacturer'],
            $_POST['year'],
            $_POST['max_load_capacity'],
            $_POST['odometer'],
            $_POST['purchase_cost'],
            $_POST['purchase_date'],
            $_POST['insurance_expiry'],
            $_POST['rc_expiry'],
            $_POST['status'],
            $_POST['id']
        ]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO vehicles (registration_number, vehicle_name, vehicle_model, vehicle_type, manufacturer, year, max_load_capacity, odometer, purchase_cost, purchase_date, insurance_expiry, rc_expiry, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $_POST['registration_number'],
            $_POST['vehicle_name'],
            $_POST['vehicle_model'],
            $_POST['vehicle_type'],
            $_POST['manufacturer'],
            $_POST['year'],
            $_POST['max_load_capacity'],
            $_POST['odometer'],
            $_POST['purchase_cost'],
            $_POST['purchase_date'],
            $_POST['insurance_expiry'],
            $_POST['rc_expiry'],
            $_POST['status']
        ]);
    }

    header('Location: vehicles.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
    $stmt = $pdo->prepare('DELETE FROM vehicles WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    header('Location: vehicles.php');
    exit;
}

$editingVehicle = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM vehicles WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $editingVehicle = $stmt->fetch();
}

$vehicles = $pdo->query('SELECT * FROM vehicles ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicles - TransitOps</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="d-flex">
        <aside class="sidebar bg-dark text-white p-3">
            <h4 class="mb-4"><i class="fa-solid fa-bus"></i> TransitOps</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link text-white" href="index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link text-white active" href="vehicles.php"><i class="fa-solid fa-truck"></i> Vehicles</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="drivers.php"><i class="fa-solid fa-user-group"></i> Drivers</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="trips.php"><i class="fa-solid fa-route"></i> Trips</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="maintenance.php"><i class="fa-solid fa-screwdriver-wrench"></i> Maintenance</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>
        <main class="flex-grow-1 p-4 bg-light">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Vehicles</h2>
                <button type="button" class="btn btn-outline-secondary btn-sm theme-toggle">Toggle Theme</button>
            </div>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $editingVehicle ? 'Edit Vehicle' : 'Add Vehicle'; ?></h5>
                    <form method="post" class="row g-3">
                        <input type="hidden" name="action" value="<?php echo $editingVehicle ? 'update' : 'create'; ?>">
                        <?php if ($editingVehicle): ?><input type="hidden" name="id" value="<?php echo (int)$editingVehicle['id']; ?>"><?php endif; ?>
                        <div class="col-md-4"><input class="form-control" name="registration_number" placeholder="Registration Number" value="<?php echo htmlspecialchars($editingVehicle['registration_number'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="vehicle_name" placeholder="Vehicle Name" value="<?php echo htmlspecialchars($editingVehicle['vehicle_name'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="vehicle_model" placeholder="Model" value="<?php echo htmlspecialchars($editingVehicle['vehicle_model'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="vehicle_type" placeholder="Vehicle Type" value="<?php echo htmlspecialchars($editingVehicle['vehicle_type'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="manufacturer" placeholder="Manufacturer" value="<?php echo htmlspecialchars($editingVehicle['manufacturer'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="year" type="number" placeholder="Year" value="<?php echo htmlspecialchars($editingVehicle['year'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="max_load_capacity" step="0.01" placeholder="Max Load Capacity" value="<?php echo htmlspecialchars($editingVehicle['max_load_capacity'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="odometer" step="0.01" placeholder="Odometer" value="<?php echo htmlspecialchars($editingVehicle['odometer'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="purchase_cost" step="0.01" placeholder="Purchase Cost" value="<?php echo htmlspecialchars($editingVehicle['purchase_cost'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="purchase_date" type="date" value="<?php echo htmlspecialchars($editingVehicle['purchase_date'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="insurance_expiry" type="date" value="<?php echo htmlspecialchars($editingVehicle['insurance_expiry'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="rc_expiry" type="date" value="<?php echo htmlspecialchars($editingVehicle['rc_expiry'] ?? ''); ?>" required></div>
                        <div class="col-md-4">
                            <select class="form-select" name="status">
                                <?php $statusValue = $editingVehicle['status'] ?? 'Available'; ?>
                                <option value="Available" <?php echo $statusValue === 'Available' ? 'selected' : ''; ?>>Available</option>
                                <option value="On Trip" <?php echo $statusValue === 'On Trip' ? 'selected' : ''; ?>>On Trip</option>
                                <option value="In Shop" <?php echo $statusValue === 'In Shop' ? 'selected' : ''; ?>>In Shop</option>
                                <option value="Retired" <?php echo $statusValue === 'Retired' ? 'selected' : ''; ?>>Retired</option>
                            </select>
                        </div>
                        <div class="col-12"><button class="btn btn-primary"><?php echo $editingVehicle ? 'Update Vehicle' : 'Save Vehicle'; ?></button></div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Vehicle List</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Registration</th>
                                    <th>Name</th>
                                    <th>Model</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($vehicles as $vehicle): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($vehicle['registration_number']); ?></td>
                                        <td><?php echo htmlspecialchars($vehicle['vehicle_name']); ?></td>
                                        <td><?php echo htmlspecialchars($vehicle['vehicle_model']); ?></td>
                                        <td><?php echo htmlspecialchars($vehicle['status']); ?></td>
                                        <td>
                                            <a href="vehicles.php?edit=<?php echo (int)$vehicle['id']; ?>" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                                            <a href="vehicles.php?action=delete&id=<?php echo (int)$vehicle['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this vehicle?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="assets/js/app.js"></script>
</body>

</html>