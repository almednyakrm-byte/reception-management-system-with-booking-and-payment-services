<?php
// Start session
session_start();

// Check if user is authenticated
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include 'db.php';

// Fetch stats from database
$appointments = mysqli_query($conn, "SELECT COUNT(*) as count FROM appointments");
$services = mysqli_query($conn, "SELECT COUNT(*) as count FROM services");
$employees = mysqli_query($conn, "SELECT COUNT(*) as count FROM employees");

// Fetch data
$appointments_count = mysqli_fetch_assoc($appointments)['count'];
$services_count = mysqli_fetch_assoc($services)['count'];
$employees_count = mysqli_fetch_assoc($employees)['count'];

// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مكاتب الاستقبال</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-indigo-500">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between">
            <h1 class="text-3xl font-bold">مرحباً!</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="window.location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg font-bold">مواعيد</h2>
                <p class="text-3xl font-bold" id="appointments-count"><?php echo $appointments_count; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg font-bold">خدمات</h2>
                <p class="text-3xl font-bold" id="services-count"><?php echo $services_count; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg font-bold">موظفون</h2>
                <p class="text-3xl font-bold" id="employees-count"><?php echo $employees_count; ?></p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
            <a href="appointments.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة مواعيد</a>
            <a href="services.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة خدمات</a>
            <a href="employees.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة موظفون</a>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        setInterval(() => {
            fetch('api/stats.php')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('appointments-count').innerText = data.appointments;
                    document.getElementById('services-count').innerText = data.services;
                    document.getElementById('employees-count').innerText = data.employees;
                });
        }, 1000);
    </script>
</body>
</html>