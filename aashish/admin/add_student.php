<?php
require_once '../includes/config.php';
requireLogin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = cleanInput($_POST['name']);
    $email = cleanInput($_POST['email']);
    $phone = cleanInput($_POST['phone']);
    
    // Validate input
    if (empty($name) || empty($email) || empty($phone)) {
        setErrorMessage('Please fill all required fields.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setErrorMessage('Please enter a valid email address.');
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            setErrorMessage('A student with this email already exists.');
        } else {
            // Insert new student
            $stmt = $conn->prepare("INSERT INTO students (name, email, phone) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $phone);
            
            if ($stmt->execute()) {
                setSuccessMessage('Student added successfully!');
                header('Location: manage_students.php');
                exit();
            } else {
                setErrorMessage('Error adding student. Please try again.');
            }
        }
        $stmt->close();
    }
}

$page_title = 'Add Student';
include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-person-plus"></i> Add New Student
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="name" class="form-label">Student Name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number *</label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                               placeholder="123-456-7890" required>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="manage_students.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Students
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Add Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
