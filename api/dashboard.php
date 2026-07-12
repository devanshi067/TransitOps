<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/auth.php';
requireLogin();

$data = [
    'vehicles' => (int)$pdo->query('SELECT COUNT(*) FROM vehicles')->fetchColumn(),
    'drivers' => (int)$pdo->query('SELECT COUNT(*) FROM drivers')->fetchColumn(),
    'activeTrips' => (int)$pdo->query("SELECT COUNT(*) FROM trips WHERE status IN ('Dispatched','On Trip')")->fetchColumn(),
    'fuelCost' => (float)$pdo->query('SELECT COALESCE(SUM(cost),0) FROM fuel_logs')->fetchColumn(),
    'maintenanceCost' => (float)$pdo->query('SELECT COALESCE(SUM(cost),0) FROM maintenance')->fetchColumn(),
];

header('Content-Type: application/json');
echo json_encode($data);
