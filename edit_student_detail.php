<?php
session_start(); // Start session for login & messages

include "includes/db.php"; // Database connection file include

/* ================= MESSAGE FUNCTIONS ================= */

// Function to set message (success / error)
function setMessage($type, $text) {
    $_SESSION['msg'] = [
        'type' => $type,   // success or error
        'text' => $text    // message text
    ];
}

// Function to display message
function showMessage() {
    if (isset($_SESSION['msg'])) {

        $type = $_SESSION['msg']['type'];
        $text = $_SESSION['msg']['text'];

        // Set colors based on message type
        $bg = ($type == 'success') ? '#d4edda' : '#f8d7da';
        $color = ($type == 'success') ? '#155724' : '#721c24';

        // Print message box
        echo "<div style='padding:12px; margin-bottom:15px; border-radius:8px; background:$bg; color:$color; font-weight:bold;'>"
            . htmlspecialchars($text) .
            "</div>";

        unset($_SESSION['msg']); // Remove message after showing
    }
}

/* ===================================================== */


/* ================= AUTH CHECK ================= */

// Check if admin or teacher is logged in
if (!isset($_SESSION['admin']) && !isset($_SESSION['teacher'])) {
    header("Location: index.php"); // Redirect to login page
    exit();
}

// Decide back button link
$back_link = isset($_SESSION['admin']) 
    ? "admin_dashboard.php" 
    : "teacher_dashboard.php";

/* ============================================== */


/* ================= DELETE STUDENT ================= */

// Check if delete request is sent
if (isset($_GET['delete_id'])) {

    $delete_id = (int) $_GET['delete_id']; // Convert to integer for safety

    // Delete student from main table
    $delete_student = mysqli_query($conn, 
        "DELETE FROM student WHERE student_id = $delete_id"
    );

    if ($delete_student) {

        // Delete related data from other tables
        mysqli_query($conn, "DELETE FROM student_attendance WHERE student_id = $delete_id");
        mysqli_query($conn, "DELETE FROM student_help_requests WHERE student_id = $delete_id");
        mysqli_query($conn, "DELETE FROM student_notifications WHERE student_id = $delete_id");

        // Success message
        setMessage("success", "Student deleted successfully.");

    } else {
        // Error message
        setMessage("error", "Failed to delete student.");
    }

    // Redirect to avoid resubmission
    header("Location: edit_student_detail.php");
    exit();
}

/* ==================================================== */


/* ================= SEARCH ================= */

// Get search value from URL
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Prevent SQL injection
$safe_search = mysqli_real_escape_string($conn, $search);

// Base query
$sql = "SELECT * FROM student";

// Apply search filter if input is not empty
if ($search !== "") {
    $sql .= " WHERE name LIKE '%$safe_search%' 
              OR roll_number LIKE '%$safe_search%' 
              OR student_id LIKE '%$safe_search%'";
}

// Order latest first
$sql .= " ORDER BY student_id DESC";

// Execute query
$students = mysqli_query($conn, $sql);

/* ========================================== */
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Students</title>

<link rel="stylesheet" href="css/style.css">

<style>
/* Page background */
body { background: #f4f6f9; }

/* Main container */
.page-wrap { padding: 24px; }

/* Card layout */
.page-card {
    background: white;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    padding: 22px;
}

/* Title */
.page-title {
    font-size: 24px;
    color: #1d3557;
    margin-bottom: 18px;
    font-weight: bold;
}

/* Top toolbar */
.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

/* Search form */
.toolbar form {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

/* Input box */
.toolbar input {
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    min-width: 220px;
}

/* Buttons */
.toolbar a, .toolbar button, .table-action {
    text-decoration: none;
    border: none;
    border-radius: 8px;
    padding: 10px 14px;
    cursor: pointer;
    font-size: 14px;
}

/* Button styles */
.primary-btn { background: #1d3557; color: white; }
.secondary-btn { background: #198754; color: white; }
.danger-btn { background: #dc3545; color: white; }

/* Table wrapper */
.table-wrap { overflow-x: auto; }

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

/* Table cells */
th, td {
    padding: 12px 10px;
    border-bottom: 1px solid #e2e8f0;
}

/* Table header */
th {
    background: #1d3557;
    color: white;
}
</style>
</head>

<body>

<!-- Navbar include -->
<?php include "teacher_navbar.php"; ?>

<!-- Back button -->
<div style="background:#1d3557; padding:8px 20px;">
    <a href="<?php echo $back_link; ?>" style="color:white; text-decoration:none;">
        Back to Dashboard
    </a>
</div>

<div class="page-wrap">
<div class="page-card">

<!-- Page title -->
<div class="page-title">Manage Students</div>

<!-- Show success/error message -->
<?php showMessage(); ?>

<!-- Toolbar -->
<div class="toolbar">

    <!-- Search form -->
    <form method="GET">
        <input type="text" name="search"
            placeholder="Search by name, roll number, or student ID"
            value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="primary-btn">Search</button>
    </form>

    <!-- Add new student button -->
    <a href="add_new_student.php" class="secondary-btn">
        Add New Student
    </a>
</div>

<!-- Table -->
<div class="table-wrap">
<table>

<tr>
    <th>Student ID</th>
    <th>Roll Number</th>
    <th>Name</th>
    <th>Father Name</th>
    <th>Mobile</th>
    <th>Email</th>
    <th>Actions</th>
</tr>

<?php 
// Check if students exist
if ($students && mysqli_num_rows($students) > 0) { 

    // Loop through students
    while ($row = mysqli_fetch_assoc($students)) { ?>
<tr>
    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
    <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['father_name']); ?></td>
    <td><?php echo htmlspecialchars($row['mobile_number']); ?></td>
    <td><?php echo htmlspecialchars($row['email_id']); ?></td>

    <td>
        <!-- Edit button -->
        <a href="update_student.php?id=<?php echo $row['student_id']; ?>" 
           class="table-action primary-btn">
            Edit
        </a>

        <!-- Delete button -->
        <a href="edit_student_detail.php?delete_id=<?php echo $row['student_id']; ?>"
           class="table-action danger-btn"
           onclick="return confirm('Delete this student?');">
            Delete
        </a>
    </td>
</tr>
<?php } } else { ?>

<!-- If no data -->
<tr>
    <td colspan="7" style="text-align:center;">No students found.</td>
</tr>

<?php } ?>

</table>
</div>

</div>
</div>

</body>
</html>