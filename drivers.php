<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'update' && !empty($_POST['id'])) {
        $stmt = $pdo->prepare('UPDATE drivers SET driver_name=?, employee_id=?, license_number=?, license_category=?, license_expiry=?, mobile=?, email=?, address=?, experience=?, safety_score=?, emergency_contact=?, status=? WHERE id=?');
        $stmt->execute([
            $_POST['driver_name'],
            $_POST['employee_id'],
            $_POST['license_number'],
            $_POST['license_category'],
            $_POST['license_expiry'],
            $_POST['mobile'],
            $_POST['email'],
            $_POST['address'],
            $_POST['experience'],
            $_POST['safety_score'],
            $_POST['emergency_contact'],
            $_POST['status'],
            $_POST['id']
        ]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO drivers (driver_name, employee_id, license_number, license_category, license_expiry, mobile, email, address, experience, safety_score, emergency_contact, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $_POST['driver_name'],
            $_POST['employee_id'],
            $_POST['license_number'],
            $_POST['license_category'],
            $_POST['license_expiry'],
            $_POST['mobile'],
            $_POST['email'],
            $_POST['address'],
            $_POST['experience'],
            $_POST['safety_score'],
            $_POST['emergency_contact'],
            $_POST['status']
        ]);
    }

    header('Location: drivers.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
    $stmt = $pdo->prepare('DELETE FROM drivers WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    header('Location: drivers.php');
    exit;
}

$editingDriver = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM drivers WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $editingDriver = $stmt->fetch();
}

$drivers = $pdo->query('SELECT * FROM drivers ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drivers - TransitOps</title>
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
                <li class="nav-item"><a class="nav-link text-white active" href="drivers.php"><i class="fa-solid fa-user-group"></i> Drivers</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="trips.php"><i class="fa-solid fa-route"></i> Trips</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="maintenance.php"><i class="fa-solid fa-screwdriver-wrench"></i> Maintenance</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>
        <main class="flex-grow-1 p-4 bg-light">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Drivers</h2>
                <button type="button" class="btn btn-outline-secondary btn-sm theme-toggle">Toggle Theme</button>
            </div>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $editingDriver ? 'Edit Driver' : 'Add Driver'; ?></h5>
                    <form method="post" class="row g-3">
                        <input type="hidden" name="action" value="<?php echo $editingDriver ? 'update' : 'create'; ?>">
                        <?php if ($editingDriver): ?><input type="hidden" name="id" value="<?php echo (int)$editingDriver['id']; ?>"><?php endif; ?>
                        <div class="col-md-4"><input class="form-control" name="driver_name" placeholder="Driver Name" value="<?php echo htmlspecialchars($editingDriver['driver_name'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="employee_id" placeholder="Employee ID" value="<?php echo htmlspecialchars($editingDriver['employee_id'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="license_number" placeholder="License Number" value="<?php echo htmlspecialchars($editingDriver['license_number'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="license_category" placeholder="License Category" value="<?php echo htmlspecialchars($editingDriver['license_category'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="license_expiry" type="date" value="<?php echo htmlspecialchars($editingDriver['license_expiry'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="mobile" placeholder="Mobile" value="<?php echo htmlspecialchars($editingDriver['mobile'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="email" type="email" placeholder="Email" value="<?php echo htmlspecialchars($editingDriver['email'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="address" placeholder="Address" value="<?php echo htmlspecialchars($editingDriver['address'] ?? ''); ?>"></div>
                        <div class="col-md-4"><input class="form-control" name="experience" type="number" placeholder="Experience" value="<?php echo htmlspecialchars($editingDriver['experience'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="safety_score" type="number" placeholder="Safety Score" value="<?php echo htmlspecialchars($editingDriver['safety_score'] ?? ''); ?>" required></div>
                        <div class="col-md-4"><input class="form-control" name="emergency_contact" placeholder="Emergency Contact" value="<?php echo htmlspecialchars($editingDriver['emergency_contact'] ?? ''); ?>"></div>
                        <div class="col-md-4">
                            <select class="form-select" name="status">
                                <?php $statusValue = $editingDriver['status'] ?? 'Available'; ?>
                                <option value="Available" <?php echo $statusValue === 'Available' ? 'selected' : ''; ?>>Available</option>
                                <option value="On Trip" <?php echo $statusValue === 'On Trip' ? 'selected' : ''; ?>>On Trip</option>
                                <option value="Off Duty" <?php echo $statusValue === 'Off Duty' ? 'selected' : ''; ?>>Off Duty</option>
                                <option value="Suspended" <?php echo $statusValue === 'Suspended' ? 'selected' : ''; ?>>Suspended</option>
                            </select>
                        </div>
                        <div class="col-12"><button class="btn btn-success"><?php echo $editingDriver ? 'Update Driver' : 'Save Driver'; ?></button></div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Driver List</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Employee ID</th>
                                    <th>License</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($drivers as $driver): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($driver['driver_name']); ?></td>
                                        <td><?php echo htmlspecialchars($driver['employee_id']); ?></td>
                                        <td><?php echo htmlspecialchars($driver['license_number']); ?></td>
                                        <td><?php echo htmlspecialchars($driver['status']); ?></td>
                                        <td>
                                            <a href="drivers.php?edit=<?php echo (int)$driver['id']; ?>" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                                            <a href="drivers.php?action=delete&id=<?php echo (int)$driver['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this driver?')">Delete</a>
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