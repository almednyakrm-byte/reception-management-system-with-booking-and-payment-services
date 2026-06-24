<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Define module slug
$mod_slug = 'مواعيد';

// Define page title
$page_title = 'Create مواعيد';

// Include header
include 'header.php';
?>

<main class="h-full overflow-y-auto p-4">
    <div class="container mx-auto">
        <div class="grid w-full gap-5 md:grid-cols-2 xl:grid-cols-4">
            <div class="col-span-2">
                <h2 class="text-lg font-medium text-slate-900">Create مواعيد</h2>
            </div>
        </div>
        <div class="mt-5">
            <form id="create-form" method="post">
                <div class="grid w-full gap-5 md:grid-cols-2 xl:grid-cols-4">
                    <div class="col-span-2">
                        <label for="title" class="block text-sm font-medium text-slate-900">Title</label>
                        <input type="text" id="title" name="title" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="col-span-2">
                        <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
                        <textarea id="description" name="description" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div class="col-span-2">
                        <label for="start_date" class="block text-sm font-medium text-slate-900">Start Date</label>
                        <input type="date" id="start_date" name="start_date" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="col-span-2">
                        <label for="end_date" class="block text-sm font-medium text-slate-900">End Date</label>
                        <input type="date" id="end_date" name="end_date" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="col-span-2">
                        <label for="time" class="block text-sm font-medium text-slate-900">Time</label>
                        <input type="time" id="time" name="time" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <button type="submit" class="mt-5 w-full rounded-lg bg-indigo-500 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-300 sm:w-auto">Create</button>
            </form>
        </div>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/مواعيد.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_مواعيد.php';
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>