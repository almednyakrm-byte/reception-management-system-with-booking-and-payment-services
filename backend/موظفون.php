<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (isset($_POST['action']) && in_array($_POST['action'], array('edit', 'delete'))) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

// Validate input data
if (!isset($input['action'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Handle CRUD operations
switch ($input['action']) {
    case 'get':
        // Get all employees
        $stmt = $pdo->prepare("SELECT * FROM موظفون");
        $stmt->execute();
        $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($employees);
        break;
    case 'create':
        // Create new employee
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);
        $stmt = $pdo->prepare("INSERT INTO موظفون (name, email, phone) VALUES (:name, :email, :phone)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(array('message' => 'Employee created successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to create employee'));
        }
        break;
    case 'edit':
        // Edit existing employee
        $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);
        $stmt = $pdo->prepare("UPDATE موظفون SET name = :name, email = :email, phone = :phone WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(array('message' => 'Employee updated successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to update employee'));
        }
        break;
    case 'delete':
        // Delete employee
        $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
        $stmt = $pdo->prepare("DELETE FROM موظفون WHERE id = :id");
        $stmt->bindParam(':id', $id);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(array('message' => 'Employee deleted successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to delete employee'));
        }
        break;
    default:
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        break;
}