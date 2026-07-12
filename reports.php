<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/auth.php';
requireLogin();

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $rows = [
        ['Metric', 'Value'],
        ['Vehicles', $pdo->query('SELECT COUNT(*) FROM vehicles')->fetchColumn()],
        ['Drivers', $pdo->query('SELECT COUNT(*) FROM drivers')->fetchColumn()],
        ['Trips', $pdo->query('SELECT COUNT(*) FROM trips')->fetchColumn()],
        ['Expenses', $pdo->query('SELECT COALESCE(SUM(amount),0) FROM expenses')->fetchColumn()],
        ['Maintenance Cost', $pdo->query('SELECT COALESCE(SUM(cost),0) FROM maintenance')->fetchColumn()],
    ];

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=transitops-report.csv');
    $out = fopen('php://output', 'w');
    foreach ($rows as $row) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

$vehicleCount = $pdo->query('SELECT COUNT(*) FROM vehicles')->fetchColumn();
$driverCount = $pdo->query('SELECT COUNT(*) FROM drivers')->fetchColumn();
$tripCount = $pdo->query('SELECT COUNT(*) FROM trips')->fetchColumn();
$expenseTotal = $pdo->query('SELECT COALESCE(SUM(amount),0) FROM expenses')->fetchColumn();
$maintenanceTotal = $pdo->query('SELECT COALESCE(SUM(cost),0) FROM maintenance')->fetchColumn();
$recentExpenses = $pdo->query('SELECT e.*, v.registration_number FROM expenses e LEFT JOIN vehicles v ON e.vehicle_id=v.id ORDER BY e.id DESC LIMIT 5')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - TransitOps</title>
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
                <li class="nav-item"><a class="nav-link text-white" href="maintenance.php"><i class="fa-solid fa-screwdriver-wrench"></i> Maintenance</a></li>
                <li class="nav-item"><a class="nav-link text-white active" href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>
        <main class="flex-grow-1 p-4 bg-light">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Reports</h2>
                <div>
                    <a href="reports.php?export=csv" class="btn btn-outline-primary btn-sm me-2">Export CSV</a>
                    <button type="button" class="btn btn-outline-secondary btn-sm theme-toggle">Toggle Theme</button>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card p-3">
                        <h6>Vehicles</h6>
                        <h3><?php echo $vehicleCount; ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <h6>Drivers</h6>
                        <h3><?php echo $driverCount; ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <h6>Trips</h6>
                        <h3><?php echo $tripCount; ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <h6>Expenses</h6>
                        <h3>$<?php echo number_format($expenseTotal, 2); ?></h3>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-body">
                    <h5 class="card-title">Operational Summary</h5>
                    <p>Maintenance costs: $<?php echo number_format($maintenanceTotal, 2); ?></p>
                    <p>Fleet utilization is based on active and available vehicle status.</p>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Expense Type</th>
                                    <th>Vehicle</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentExpenses as $expense): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($expense['expense_type']); ?></td>
                                        <td><?php echo htmlspecialchars($expense['registration_number'] ?? ''); ?></td>
                                        <td>$<?php echo number_format($expense['amount'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($expense['date']); ?></td>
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