<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $expense_type = $_POST['expense_type'] ?? '';
    $date = $_POST['date'] ?? '';
    $vehicle_id = $_POST['vehicle_id'] ?? null;
    $amount = $_POST['amount'] ?? 0;
    $remarks = $_POST['remarks'] ?? '';

    $stmt = $pdo->prepare('INSERT INTO expenses (expense_type, date, vehicle_id, amount, remarks) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$expense_type, $date, $vehicle_id, $amount, $remarks]);
    header('Location: expenses.php');
    exit;
}

$vehicles = $pdo->query('SELECT * FROM vehicles')->fetchAll();
$expenses = $pdo->query('SELECT e.*, v.registration_number FROM expenses e LEFT JOIN vehicles v ON e.vehicle_id=v.id ORDER BY e.id DESC')->fetchAll();
$total = $pdo->query('SELECT COALESCE(SUM(amount),0) FROM expenses')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses - TransitOps</title>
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
                <li class="nav-item"><a class="nav-link text-white active" href="expenses.php"><i class="fa-solid fa-file-invoice-dollar"></i> Expenses</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>
        <main class="flex-grow-1 p-4 bg-light">
            <h2 class="mb-4">Expenses</h2>
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card p-3">
                        <h6>Total Operational Cost</h6>
                        <h3>$<?php echo number_format($total, 2); ?></h3>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title">Add Expense</h5>
                    <form method="post" class="row g-3">
                        <div class="col-md-4">
                            <select class="form-select" name="expense_type" required>
                                <option>Toll</option>
                                <option>Parking</option>
                                <option>Repairs</option>
                                <option>Insurance</option>
                                <option>Tax</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4"><input class="form-control" type="date" name="date" required></div>
                        <div class="col-md-4">
                            <select class="form-select" name="vehicle_id">
                                <option value="">Select Vehicle</option>
                                <?php foreach ($vehicles as $vehicle): ?><option value="<?php echo $vehicle['id']; ?>"><?php echo htmlspecialchars($vehicle['registration_number']); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><input class="form-control" type="number" step="0.01" name="amount" placeholder="Amount" required></div>
                        <div class="col-md-8"><input class="form-control" name="remarks" placeholder="Remarks"></div>
                        <div class="col-12"><button class="btn btn-primary">Save Expense</button></div>
                    </form>
                </div>
            </div>
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Expense History</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Amount</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($expenses as $expense): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($expense['expense_type']); ?></td>
                                        <td><?php echo htmlspecialchars($expense['date']); ?></td>
                                        <td><?php echo htmlspecialchars($expense['registration_number'] ?? ''); ?></td>
                                        <td>$<?php echo number_format($expense['amount'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($expense['remarks']); ?></td>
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