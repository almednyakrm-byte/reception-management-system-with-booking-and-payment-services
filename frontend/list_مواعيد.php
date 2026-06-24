**list_مواعيد.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مواعيد</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }
        .header .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .header .nav-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header .nav-links li {
            margin-right: 20px;
        }
        .header .nav-links a {
            color: #fff;
            text-decoration: none;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .table th {
            background-color: #1a1d23;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }
        .search-bar:focus {
            outline: none;
            border-color: #aaa;
        }
        .btn {
            background-color: #1a1d23;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="logo">مواعيد</h1>
        <ul class="nav-links">
            <li><a href="index.php">الرئيسية</a></li>
            <li><a href="profile.php"><?= $_SESSION['username'] ?></a></li>
            <li><a href="logout.php">تسجيل خروج</a></li>
        </ul>
    </div>
    <div class="container mx-auto p-4">
        <h2 class="text-2xl font-bold mb-4">قائمة المواعيد</h2>
        <div class="flex justify-between mb-4">
            <input type="search" class="search-bar" placeholder="بحث" id="search-input">
            <button class="btn" id="add-btn">إضافة جديد</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المواعيد</th>
                    <th>تاريخ المواعيد</th>
                    <th>حذف</th>
                    <th>تعديل</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Table rows will be populated here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        const tableBody = document.getElementById('table-body');
        const addBtn = document.getElementById('add-btn');

        // Search functionality
        searchInput.addEventListener('input', () => {
            const searchTerm = searchInput.value.toLowerCase();
            const tableRows = tableBody.children;
            for (let i = 0; i < tableRows.length; i++) {
                const row = tableRows[i];
                const rowText = row.textContent.toLowerCase();
                if (rowText.includes(searchTerm)) {
                    row.style.display = 'table-row';
                } else {
                    row.style.display = 'none';
                }
            }
        });

        // Add new item button click event
        addBtn.addEventListener('click', () => {
            window.location.href = 'create_مواعيد.php';
        });

        // Delete item button click event
        tableBody.addEventListener('click', (e) => {
            if (e.target.classList.contains('delete-btn')) {
                const deleteBtn = e.target;
                const row = deleteBtn.parentNode.parentNode;
                const id = row.dataset.id;
                fetch(`../backend/مواعيد.php?delete&id=${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success) {
                        row.remove();
                    } else {
                        console.error(data.error);
                    }
                })
                .catch((error) => console.error(error));
            }
        });

        // Fetch data from backend
        fetch('../backend/مواعيد.php')
        .then((response) => response.json())
        .then((data) => {
            data.forEach((item) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.اسم_المواعيد}</td>
                    <td>${item.تاريخ_المواعيد}</td>
                    <td><button class="delete-btn" data-id="${item.id}">حذف</button></td>
                    <td><a href="edit_مواعيد.php?id=${item.id}">تعديل</a></td>
                `;
                tableBody.appendChild(row);
            });
        })
        .catch((error) => console.error(error));
    </script>
</body>
</html>

This code includes a premium Tailwind UI design with a specific color palette matching the theme. It also includes session validation, a table showing a list of records with actions, an "Add New Item" button, a search bar, and AJAX JavaScript code for fetching and deleting records.