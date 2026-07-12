<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $message = $_POST['message'] ?? '';
    $type = $_POST['type'] ?? 'info';

    $stmt = $pdo->prepare('INSERT INTO notifications (title, message, type) VALUES (?, ?, ?)');
    $stmt->execute([$title, $message, $type]);
    header('Location: notifications.php');
    exit;
}

$notifications = $pdo->query('SELECT * FROM notifications ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - TransitOps</title>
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
                <li class="nav-item"><a class="nav-link text-white active" href="notifications.php"><i class="fa-solid fa-bell"></i> Notifications</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>
        <main class="flex-grow-1 p-4 bg-light">
            <h2 class="mb-4">Notifications</h2>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title">Create Notification</h5>
                    <form method="post" class="row g-3">
                        <div class="col-md-4"><input class="form-control" name="title" placeholder="Title" required></div>
                        <div class="col-md-4"><input class="form-control" name="message" placeholder="Message" required></div>
                        <div class="col-md-4">
                            <select class="form-select" name="type">
                                <option value="info">Info</option>
                                <option value="warning">Warning</option>
                                <option value="danger">Danger</option>
                            </select>
                        </div>
                        <div class="col-12"><button class="btn btn-info text-white">Save Notification</button></div>
                    </form>
                </div>
            </div>
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Notification Center</h5>
                    <ul class="list-group">
                        <?php foreach ($notifications as $notification): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div>
                                    <strong><?php echo htmlspecialchars($notification['title']); ?></strong>
                                    <div class="text-muted"><?php echo htmlspecialchars($notification['message']); ?></div>
                                </div>
                                <span class="badge bg-<?php echo $notification['type'] === 'danger' ? 'danger' : ($notification['type'] === 'warning' ? 'warning' : 'info'); ?>"><?php echo htmlspecialchars($notification['type']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </main>
    </div>
</body>

</html>