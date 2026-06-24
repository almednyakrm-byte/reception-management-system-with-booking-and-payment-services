<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    'GET' => array('/' => 'getServices'),
    'POST' => array('/' => 'createService'),
    'PUT' => array('/' => 'updateService'),
    'DELETE' => array('/' => 'deleteService')
);

// Get route
$method = $_SERVER['REQUEST_METHOD'];
$route = isset($routes[$method][$_SERVER['REQUEST_URI']]) ? $routes[$method][$_SERVER['REQUEST_URI']] : 'notFound';

// Call route function
call_user_func(array($this, $route), $input);

// Route functions
function getServices($input) {
    global $db;
    
    // Validate input
    if (!isset($input['limit']) || !isset($input['offset'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $limit = (int) $input['limit'];
    $offset = (int) $input['offset'];
    
    // SQL query
    $stmt = $db->prepare("SELECT * FROM services ORDER BY id LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    // Get results
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($results);
}

function createService($input) {
    global $db;
    
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $description = htmlspecialchars($input['description']);
    
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // SQL query
    $stmt = $db->prepare("INSERT INTO services (name, description) VALUES (:name, :description)");
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->execute();
    
    // Get ID of newly created service
    $id = $db->lastInsertId();
    
    // Output
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $id));
}

function updateService($input) {
    global $db;
    
    // Validate input
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $id = (int) $input['id'];
    $name = htmlspecialchars($input['name']);
    $description = htmlspecialchars($input['description']);
    
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // SQL query
    $stmt = $db->prepare("UPDATE services SET name = :name, description = :description WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->execute();
    
    // Output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Service updated successfully'));
}

function deleteService($input) {
    global $db;
    
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $id = (int) $input['id'];
    
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // SQL query
    $stmt = $db->prepare("DELETE FROM services WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    // Output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Service deleted successfully'));
}

function notFound() {
    http_response_code(404);
    echo json_encode(array('error' => 'Not found'));
}
?>