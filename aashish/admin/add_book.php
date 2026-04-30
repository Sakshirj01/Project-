<?php
require_once '../includes/config.php';
requireLogin();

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
        // Check if ISBN already exists
        $stmt = $conn->prepare("SELECT id FROM books WHERE isbn = ?");
        $stmt->bind_param("s", $isbn);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            setErrorMessage('A book with this ISBN already exists.');
        } else {
            // Insert new book
            $stmt = $conn->prepare("INSERT INTO books (title, author, category, isbn, quantity, available_quantity) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssii", $title, $author, $category, $isbn, $quantity, $quantity);
            
            if ($stmt->execute()) {
                setSuccessMessage('Book added successfully!');
                header('Location: manage_books.php');
                exit();
            } else {
                setErrorMessage('Error adding book. Please try again.');
            }
        }
        $stmt->close();
    }
}

$page_title = 'Add Book';
include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-plus-circle"></i> Add New Book
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Book Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>"
                                   required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Author *</label>
                            <input type="text" class="form-control" id="author" name="author" 
                                   value="<?php echo isset($_POST['author']) ? htmlspecialchars($_POST['author']) : ''; ?>"
                                   required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Fiction" <?php echo isset($_POST['category']) && $_POST['category'] == 'Fiction' ? 'selected' : ''; ?>>Fiction</option>
                                <option value="Non-Fiction" <?php echo isset($_POST['category']) && $_POST['category'] == 'Non-Fiction' ? 'selected' : ''; ?>>Non-Fiction</option>
                                <option value="Science Fiction" <?php echo isset($_POST['category']) && $_POST['category'] == 'Science Fiction' ? 'selected' : ''; ?>>Science Fiction</option>
                                <option value="Romance" <?php echo isset($_POST['category']) && $_POST['category'] == 'Romance' ? 'selected' : ''; ?>>Romance</option>
                                <option value="Mystery" <?php echo isset($_POST['category']) && $_POST['category'] == 'Mystery' ? 'selected' : ''; ?>>Mystery</option>
                                <option value="Biography" <?php echo isset($_POST['category']) && $_POST['category'] == 'Biography' ? 'selected' : ''; ?>>Biography</option>
                                <option value="History" <?php echo isset($_POST['category']) && $_POST['category'] == 'History' ? 'selected' : ''; ?>>History</option>
                                <option value="Science" <?php echo isset($_POST['category']) && $_POST['category'] == 'Science' ? 'selected' : ''; ?>>Science</option>
                                <option value="Technology" <?php echo isset($_POST['category']) && $_POST['category'] == 'Technology' ? 'selected' : ''; ?>>Technology</option>
                                <option value="Education" <?php echo isset($_POST['category']) && $_POST['category'] == 'Education' ? 'selected' : ''; ?>>Education</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="isbn" class="form-label">ISBN *</label>
                            <input type="text" class="form-control" id="isbn" name="isbn" 
                                   value="<?php echo isset($_POST['isbn']) ? htmlspecialchars($_POST['isbn']) : ''; ?>"
                                   placeholder="978-0-123456-78-9" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">Quantity *</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   value="<?php echo isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : '1'; ?>"
                                   min="1" required>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="manage_books.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Books
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Add Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
