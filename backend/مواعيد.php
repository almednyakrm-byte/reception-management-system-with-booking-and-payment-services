<?php
require_once 'db.php';

// Initialize PDO connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);

// Function to check if user is logged in
function isLoggedIn() {
    // Implement your own logic to check if user is logged in
    // For demonstration purposes, assume a session variable 'logged_in' is set
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

// Function to check if user is admin
function isAdmin() {
    // Implement your own logic to check if user is admin
    // For demonstration purposes, assume a session variable 'is_admin' is set
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

// Handle HTTP requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check if user is logged in
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    // SQL query to select مواعيد
    $sql = 'SELECT * FROM مواعيد';
    if ($id !== null) {
        $sql .= ' WHERE id = :id';
    }
    
    // Prepare and execute query
    $stmt = $pdo->prepare($sql);
    if ($id !== null) {
        $stmt->bindParam(':id', $id);
    }
    $stmt->execute();
    
    // Process output
    $result = $stmt->fetchAll();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($result);
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input
    $title = filter_var($data['title'] ?? null, FILTER_SANITIZE_STRING);
    $date = filter_var($data['date'] ?? null, FILTER_SANITIZE_STRING);
    
    // Check for required fields
    if ($title === null || $date === null) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    // SQL query to insert مواعيد
    $sql = 'INSERT INTO مواعيد (title, date) VALUES (:title, :date)';
    
    // Prepare and execute query
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':date', $date);
    $stmt->execute();
    
    // Process output
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'مواعيد created successfully']);
}

elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $title = filter_var($data['title'] ?? null, FILTER_SANITIZE_STRING);
    $date = filter_var($data['date'] ?? null, FILTER_SANITIZE_STRING);
    
    // Check for required fields
    if ($id === null || $title === null || $date === null) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    // SQL query to update مواعيد
    $sql = 'UPDATE مواعيد SET title = :title, date = :date WHERE id = :id';
    
    // Prepare and execute query
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':date', $date);
    $stmt->execute();
    
    // Process output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'مواعيد updated successfully']);
}

elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is logged in and admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check for required fields
    if ($id === null) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    // SQL query to delete مواعيد
    $sql = 'DELETE FROM مواعيد WHERE id = :id';
    
    // Prepare and execute query
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // Process output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'مواعيد deleted successfully']);
}

else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}