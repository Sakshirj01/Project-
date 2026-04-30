<?php
require_once '../includes/config.php';
requireLogin();

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $student_id = (int)$_GET['delete'];
    
    // Check if student has issued books before deleting
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM issued_books WHERE student_id = ? AND status = 'issued'");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $issued_count = $result->fetch_assoc()['count'];
    
    if ($issued_count > 0) {
        setErrorMessage('Cannot delete student. They have books currently issued.');
    } else {
        // Delete the student
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $student_id);
        
        if ($stmt->execute()) {
            setSuccessMessage('Student deleted successfully!');
        } else {
            setErrorMessage('Error deleting student. Please try again.');
        }
    }
    $stmt->close();
    header('Location: manage_students.php');
    exit();
}

// Search functionality
$search = '';
$where_clause = '';
$params = [];
$types = '';

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = cleanInput($_GET['search']);
    $where_clause = "WHERE name LIKE ? OR email LIKE ? OR phone LIKE ?";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param];
    $types = 'sss';
}

// Get students with search
$sql = "SELECT s.*, 
               (SELECT COUNT(*) FROM issued_books WHERE student_id = s.id AND status = 'issued') as issued_count
        FROM students s $where_clause 
        ORDER BY s.created_at DESC";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$students = $stmt->get_result();

$page_title = 'Manage Students';
include '../includes/header.php';
?>

<!-- Search Bar -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-10">
                        <input type="text" class="form-control" name="search" 
                               value="<?php echo htmlspecialchars($search); ?>"
                               placeholder="Search by name, email, or phone...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Students Table -->
<div class="card shadow">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-people"></i> Students List
        </h6>
        <a href="add_student.php" class="btn btn-success btn-sm">
            <i class="bi bi-person-plus"></i> Add New Student
        </a>
    </div>
    <div class="card-body">
        <?php if ($students->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Books Issued</th>
                            <th>Registered Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($student = $students->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $student['id']; ?></td>
                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                <td>
                                    <?php if ($student['issued_count'] > 0): ?>
                                        <span class="badge bg-warning"><?php echo $student['issued_count']; ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success">0</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo formatDate($student['created_at']); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="edit_student.php?id=<?php echo $student['id']; ?>" 
                                           class="btn btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="manage_students.php?delete=<?php echo $student['id']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this student?')"
                                           title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">
                    <?php echo $search ? 'No students found matching your search.' : 'No students found in the system.'; ?>
                </p>
                <?php if ($search): ?>
                    <a href="manage_students.php" class="btn btn-primary">Clear Search</a>
                <?php else: ?>
                    <a href="add_student.php" class="btn btn-primary">Add First Student</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
