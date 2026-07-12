<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$expense_type = $_POST['expense_type'] ?? '';
$date = $_POST['date'] ?? '';
$vehicle_id = $_POST['vehicle_id'] ?? null;
$amount = $_POST['amount'] ?? 0;
$remarks = $_POST['remarks'] ?? '';

$stmt = $pdo->prepare('INSERT INTO expenses (expense_type, date, vehicle_id, amount, remarks) VALUES (?, ?, ?, ?, ?)');
$stmt->execute([$expense_type, $date, $vehicle_id, $amount, $remarks]);

header('Content-Type: application/json');
echo json_encode(['success' => true, 'message' => 'Expense saved']);
