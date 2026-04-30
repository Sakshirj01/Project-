<?php
require_once '../includes/config.php';
requireLogin();

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $book_id = (int)$_GET['delete'];
    
    // Check if book is issued before deleting
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM issued_books WHERE book_id = ? AND status = 'issued'");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $issued_count = $result->fetch_assoc()['count'];
    
    if ($issued_count > 0) {
        setErrorMessage('Cannot delete book. It is currently issued to students.');
    } else {
        // Delete the book
        $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
        $stmt->bind_param("i", $book_id);
        
        if ($stmt->execute()) {
            setSuccessMessage('Book deleted successfully!');
        } else {
            setErrorMessage('Error deleting book. Please try again.');
        }
    }
    $stmt->close();
    header('Location: manage_books.php');
    exit();
}

// Search functionality
$search = '';
$where_clause = '';
$params = [];
$types = '';

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = cleanInput($_GET['search']);
    $where_clause = "WHERE title LIKE ? OR author LIKE ? OR category LIKE ? OR isbn LIKE ?";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param, $search_param];
    $types = 'ssss';
}

// Get books with search
$sql = "SELECT * FROM books $where_clause ORDER BY added_date DESC";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$books = $stmt->get_result();

$page_title = 'Manage Books';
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
                               placeholder="Search by title, author, category, or ISBN...">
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

<!-- Books Table -->
<div class="card shadow">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-book"></i> Books List
        </h6>
        <a href="add_book.php" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle"></i> Add New Book
        </a>
    </div>
    <div class="card-body">
        <?php if ($books->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>ISBN</th>
                            <th>Total Qty</th>
                            <th>Available</th>
                            <th>Added Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($book = $books->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $book['id']; ?></td>
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                <td>
                                    <span class="badge bg-info"><?php echo htmlspecialchars($book['category']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                                <td><?php echo $book['quantity']; ?></td>
                                <td>
                                    <?php if ($book['available_quantity'] > 0): ?>
                                        <span class="badge bg-success"><?php echo $book['available_quantity']; ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><?php echo $book['available_quantity']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo formatDate($book['added_date']); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="edit_book.php?id=<?php echo $book['id']; ?>" 
                                           class="btn btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="manage_books.php?delete=<?php echo $book['id']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this book?')"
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
                <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">
                    <?php echo $search ? 'No books found matching your search.' : 'No books found in the library.'; ?>
                </p>
                <?php if ($search): ?>
                    <a href="manage_books.php" class="btn btn-primary">Clear Search</a>
                <?php else: ?>
                    <a href="add_book.php" class="btn btn-primary">Add First Book</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
