<?php
require_once '../includes/config.php';
requireLogin();

// Get book ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    setErrorMessage('Invalid book ID.');
    header('Location: manage_books.php');
    exit();
}

$book_id = (int)$_GET['id'];

// Get book details
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    setErrorMessage('Book not found.');
    header('Location: manage_books.php');
    exit();
}

$book = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = cleanInput($_POST['title']);
    $author = cleanInput($_POST['author']);
    $category = cleanInput($_POST['category']);
    $isbn = cleanInput($_POST['isbn']);
    $quantity = (int)$_POST['quantity'];
    
    // Validate input
    if (empty($title) || empty($author) || empty($category) || empty($isbn) || $quantity < 1) {
        setErrorMessage('Please fill all required fields and ensure quantity is at least 1.');
    } else {
        // Check if ISBN already exists (excluding current book)
        $stmt = $conn->prepare("SELECT id FROM books WHERE isbn = ? AND id != ?");
        $stmt->bind_param("si", $isbn, $book_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            setErrorMessage('A book with this ISBN already exists.');
        } else {
            // Get current available quantity
            $current_available = $book['available_quantity'];
            $current_total = $book['quantity'];
            
            // Calculate new available quantity
            $issued_count = $current_total - $current_available;
            $new_available = max(0, $quantity - $issued_count);
            
            // Update book
            $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, category = ?, isbn = ?, quantity = ?, available_quantity = ? WHERE id = ?");
            $stmt->bind_param("ssssiii", $title, $author, $category, $isbn, $quantity, $new_available, $book_id);
            
            if ($stmt->execute()) {
                setSuccessMessage('Book updated successfully!');
                header('Location: manage_books.php');
                exit();
            } else {
                setErrorMessage('Error updating book. Please try again.');
            }
        }
        $stmt->close();
    }
}

$page_title = 'Edit Book';
include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-pencil"></i> Edit Book
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Book Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo htmlspecialchars($book['title']); ?>"
                                   required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Author *</label>
                            <input type="text" class="form-control" id="author" name="author" 
                                   value="<?php echo htmlspecialchars($book['author']); ?>"
                                   required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Fiction" <?php echo $book['category'] == 'Fiction' ? 'selected' : ''; ?>>Fiction</option>
                                <option value="Non-Fiction" <?php echo $book['category'] == 'Non-Fiction' ? 'selected' : ''; ?>>Non-Fiction</option>
                                <option value="Science Fiction" <?php echo $book['category'] == 'Science Fiction' ? 'selected' : ''; ?>>Science Fiction</option>
                                <option value="Romance" <?php echo $book['category'] == 'Romance' ? 'selected' : ''; ?>>Romance</option>
                                <option value="Mystery" <?php echo $book['category'] == 'Mystery' ? 'selected' : ''; ?>>Mystery</option>
                                <option value="Biography" <?php echo $book['category'] == 'Biography' ? 'selected' : ''; ?>>Biography</option>
                                <option value="History" <?php echo $book['category'] == 'History' ? 'selected' : ''; ?>>History</option>
                                <option value="Science" <?php echo $book['category'] == 'Science' ? 'selected' : ''; ?>>Science</option>
                                <option value="Technology" <?php echo $book['category'] == 'Technology' ? 'selected' : ''; ?>>Technology</option>
                                <option value="Education" <?php echo $book['category'] == 'Education' ? 'selected' : ''; ?>>Education</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="isbn" class="form-label">ISBN *</label>
                            <input type="text" class="form-control" id="isbn" name="isbn" 
                                   value="<?php echo htmlspecialchars($book['isbn']); ?>"
                                   placeholder="978-0-123456-78-9" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">Quantity *</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   value="<?php echo $book['quantity']; ?>"
                                   min="<?php echo ($book['quantity'] - $book['available_quantity']) + 1; ?>" 
                                   required>
                            <small class="text-muted">
                                Currently <?php echo ($book['quantity'] - $book['available_quantity']); ?> books are issued.
                            </small>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="manage_books.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Books
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
