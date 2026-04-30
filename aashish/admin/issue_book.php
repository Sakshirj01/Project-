<?php
require_once '../includes/config.php';
requireLogin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = (int)$_POST['student_id'];
    $book_id = (int)$_POST['book_id'];
    $issue_date = $_POST['issue_date'];
    $return_date = $_POST['return_date'];
    
    // Validate input
    if (empty($student_id) || empty($book_id) || empty($issue_date) || empty($return_date)) {
        setErrorMessage('Please fill all required fields.');
    } elseif ($return_date <= $issue_date) {
        setErrorMessage('Return date must be after issue date.');
    } else {
        // Check if book is available
        $stmt = $conn->prepare("SELECT available_quantity FROM books WHERE id = ? AND available_quantity > 0");
        $stmt->bind_param("i", $book_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            setErrorMessage('Book is not available for issuing.');
        } else {
            // Check if student already has this book issued
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM issued_books WHERE student_id = ? AND book_id = ? AND status = 'issued'");
            $stmt->bind_param("ii", $student_id, $book_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $already_issued = $result->fetch_assoc()['count'];
            
            if ($already_issued > 0) {
                setErrorMessage('This student already has this book issued.');
            } else {
                // Issue the book
                $stmt = $conn->prepare("INSERT INTO issued_books (student_id, book_id, issue_date, return_date, status) VALUES (?, ?, ?, ?, 'issued')");
                $stmt->bind_param("iiss", $student_id, $book_id, $issue_date, $return_date);
                
                if ($stmt->execute()) {
                    // Update book available quantity
                    $stmt = $conn->prepare("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?");
                    $stmt->bind_param("i", $book_id);
                    $stmt->execute();
                    
                    setSuccessMessage('Book issued successfully!');
                    header('Location: issue_book.php');
                    exit();
                } else {
                    setErrorMessage('Error issuing book. Please try again.');
                }
            }
        }
        $stmt->close();
    }
}

// Get all students
$stmt = $conn->prepare("SELECT id, name, email FROM students ORDER BY name");
$stmt->execute();
$students = $stmt->get_result();

// Get all available books
$stmt = $conn->prepare("SELECT id, title, author, available_quantity FROM books WHERE available_quantity > 0 ORDER BY title");
$stmt->execute();
$available_books = $stmt->get_result();

$page_title = 'Issue Book';
include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-box-arrow-right"></i> Issue Book to Student
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="student_id" class="form-label">Select Student *</label>
                        <select class="form-select" id="student_id" name="student_id" required>
                            <option value="">Choose a student...</option>
                            <?php while ($student = $students->fetch_assoc()): ?>
                                <option value="<?php echo $student['id']; ?>"
                                        <?php echo isset($_POST['student_id']) && $_POST['student_id'] == $student['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($student['name']); ?> (<?php echo htmlspecialchars($student['email']); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="book_id" class="form-label">Select Book *</label>
                        <select class="form-select" id="book_id" name="book_id" required>
                            <option value="">Choose a book...</option>
                            <?php while ($book = $available_books->fetch_assoc()): ?>
                                <option value="<?php echo $book['id']; ?>"
                                        <?php echo isset($_POST['book_id']) && $_POST['book_id'] == $book['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($book['title']); ?> by <?php echo htmlspecialchars($book['author']); ?>
                                    (<?php echo $book['available_quantity']; ?> available)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="issue_date" class="form-label">Issue Date *</label>
                            <input type="date" class="form-control" id="issue_date" name="issue_date" 
                                   value="<?php echo isset($_POST['issue_date']) ? htmlspecialchars($_POST['issue_date']) : date('Y-m-d'); ?>"
                                   required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="return_date" class="form-label">Return Date *</label>
                            <input type="date" class="form-control" id="return_date" name="return_date" 
                                   value="<?php echo isset($_POST['return_date']) ? htmlspecialchars($_POST['return_date']) : date('Y-m-d', strtotime('+14 days')); ?>"
                                   required>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Dashboard
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-box-arrow-right"></i> Issue Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Recently Issued Books -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">
                    <i class="bi bi-clock-history"></i> Recently Issued Books
                </h6>
            </div>
            <div class="card-body">
                <?php
                $stmt = $conn->prepare("SELECT ib.*, b.title, b.author, s.name as student_name, s.email as student_email
                                       FROM issued_books ib
                                       JOIN books b ON ib.book_id = b.id
                                       JOIN students s ON ib.student_id = s.id
                                       WHERE ib.status = 'issued'
                                       ORDER BY ib.issue_date DESC
                                       LIMIT 10");
                $stmt->execute();
                $recent_issued = $stmt->get_result();
                ?>
                
                <?php if ($recent_issued->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Book Title</th>
                                    <th>Student</th>
                                    <th>Issue Date</th>
                                    <th>Return Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recent_issued->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                        <td><?php echo formatDate($row['issue_date']); ?></td>
                                        <td><?php echo formatDate($row['return_date']); ?></td>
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
</div>

<?php include '../includes/footer.php'; ?>
