<?php
require_once '../includes/config.php';
requireLogin();

// Get dashboard statistics
$total_books = 0;
$total_students = 0;
$issued_books = 0;
$returned_books = 0;
$available_books = 0;

// Total books
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM books");
$stmt->execute();
$result = $stmt->get_result();
$total_books = $result->fetch_assoc()['count'];

// Total students
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM students");
$stmt->execute();
$result = $stmt->get_result();
$total_students = $result->fetch_assoc()['count'];

// Issued books
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM issued_books WHERE status = 'issued'");
$stmt->execute();
$result = $stmt->get_result();
$issued_books = $result->fetch_assoc()['count'];

// Returned books
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM issued_books WHERE status = 'returned'");
$stmt->execute();
$result = $stmt->get_result();
$returned_books = $result->fetch_assoc()['count'];

// Available books (sum of available quantities)
$stmt = $conn->prepare("SELECT SUM(available_quantity) as count FROM books");
$stmt->execute();
$result = $stmt->get_result();
$available_books = $result->fetch_assoc()['count'];

// Get recent issued books
$stmt = $conn->prepare("SELECT ib.*, b.title, s.name as student_name 
                        FROM issued_books ib 
                        JOIN books b ON ib.book_id = b.id 
                        JOIN students s ON ib.student_id = s.id 
                        WHERE ib.status = 'issued' 
                        ORDER BY ib.issue_date DESC 
                        LIMIT 5");
$stmt->execute();
$recent_issued = $stmt->get_result();

// Get recent returned books
$stmt = $conn->prepare("SELECT ib.*, b.title, s.name as student_name 
                        FROM issued_books ib 
                        JOIN books b ON ib.book_id = b.id 
                        JOIN students s ON ib.student_id = s.id 
                        WHERE ib.status = 'returned' 
                        ORDER BY ib.returned_at DESC 
                        LIMIT 5");
$stmt->execute();
$recent_returned = $stmt->get_result();

$page_title = 'Dashboard';
include '../includes/header.php';
?>

<!-- Dashboard Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Books
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_books; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-book fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Students
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_students; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Issued Books
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $issued_books; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-box-arrow-right fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Available Books
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $available_books; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-clock-history"></i> Recent Issued Books
                </h6>
            </div>
            <div class="card-body">
                <?php if ($recent_issued->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Book Title</th>
                                    <th>Student</th>
                                    <th>Issue Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recent_issued->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                        <td><?php echo formatDate($row['issue_date']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No books issued recently.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">
                    <i class="bi bi-check2-square"></i> Recent Returned Books
                </h6>
            </div>
            <div class="card-body">
                <?php if ($recent_returned->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Book Title</th>
                                    <th>Student</th>
                                    <th>Return Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recent_returned->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                        <td><?php echo $row['returned_at'] ? formatDate($row['returned_at']) : 'N/A'; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No books returned recently.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">
                    <i class="bi bi-lightning"></i> Quick Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="add_book.php" class="btn btn-primary btn-block">
                            <i class="bi bi-plus-circle"></i> Add New Book
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="add_student.php" class="btn btn-success btn-block">
                            <i class="bi bi-person-plus"></i> Add Student
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="issue_book.php" class="btn btn-info btn-block">
                            <i class="bi bi-box-arrow-right"></i> Issue Book
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="return_book.php" class="btn btn-warning btn-block">
                            <i class="bi bi-box-arrow-in-left"></i> Return Book
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
