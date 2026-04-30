<?php
require_once '../includes/config.php';
requireLogin();

// Handle return request
if (isset($_GET['return']) && is_numeric($_GET['return'])) {
    $issued_id = (int)$_GET['return'];
    
    // Get issued book details
    $stmt = $conn->prepare("SELECT book_id, student_id FROM issued_books WHERE id = ? AND status = 'issued'");
    $stmt->bind_param("i", $issued_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $issued_book = $result->fetch_assoc();
        
        // Update issued book status
        $stmt = $conn->prepare("UPDATE issued_books SET status = 'returned', returned_at = NOW() WHERE id = ?");
        $stmt->bind_param("i", $issued_id);
        
        if ($stmt->execute()) {
            // Update book available quantity
            $stmt = $conn->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE id = ?");
            $stmt->bind_param("i", $issued_book['book_id']);
            $stmt->execute();
            
            setSuccessMessage('Book returned successfully!');
        } else {
            setErrorMessage('Error returning book. Please try again.');
        }
    } else {
        setErrorMessage('Invalid issued book ID.');
    }
    $stmt->close();
    header('Location: return_book.php');
    exit();
}

// Get all issued books
$stmt = $conn->prepare("SELECT ib.*, b.title, b.author, s.name as student_name, s.email as student_email
                       FROM issued_books ib
                       JOIN books b ON ib.book_id = b.id
                       JOIN students s ON ib.student_id = s.id
                       WHERE ib.status = 'issued'
                       ORDER BY ib.return_date ASC");
$stmt->execute();
$issued_books = $stmt->get_result();

$page_title = 'Return Book';
include '../includes/header.php';
?>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-box-arrow-in-left"></i> Return Issued Books
        </h6>
    </div>
    <div class="card-body">
        <?php if ($issued_books->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Student Name</th>
                            <th>Student Email</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($book = $issued_books->fetch_assoc()): 
                            $today = new DateTime();
                            $return_date = new DateTime($book['return_date']);
                            $is_overdue = $return_date < $today;
                        ?>
                            <tr class="<?php echo $is_overdue ? 'table-warning' : ''; ?>">
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                <td><?php echo htmlspecialchars($book['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($book['student_email']); ?></td>
                                <td><?php echo formatDate($book['issue_date']); ?></td>
                                <td>
                                    <?php echo formatDate($book['return_date']); ?>
                                    <?php if ($is_overdue): ?>
                                        <span class="badge bg-danger">Overdue</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-warning">Issued</span>
                                </td>
                                <td>
                                    <a href="return_book.php?return=<?php echo $book['id']; ?>" 
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('Are you sure you want to mark this book as returned?')"
                                       title="Return Book">
                                        <i class="bi bi-check-circle"></i> Return
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <i class="bi bi-check-circle text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No books are currently issued.</p>
                <a href="issue_book.php" class="btn btn-primary">Issue a Book</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Recently Returned Books -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">
                    <i class="bi bi-check2-square"></i> Recently Returned Books
                </h6>
            </div>
            <div class="card-body">
                <?php
                $stmt = $conn->prepare("SELECT ib.*, b.title, b.author, s.name as student_name
                                       FROM issued_books ib
                                       JOIN books b ON ib.book_id = b.id
                                       JOIN students s ON ib.student_id = s.id
                                       WHERE ib.status = 'returned'
                                       ORDER BY ib.returned_at DESC
                                       LIMIT 10");
                $stmt->execute();
                $recent_returned = $stmt->get_result();
                ?>
                
                <?php if ($recent_returned->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Book Title</th>
                                    <th>Student</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Returned Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recent_returned->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                        <td><?php echo formatDate($row['issue_date']); ?></td>
                                        <td><?php echo formatDate($row['return_date']); ?></td>
                                        <td><?php echo formatDate($row['returned_at']); ?></td>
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

<?php include '../includes/footer.php'; ?>
