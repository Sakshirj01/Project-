<?php
require_once '../includes/config.php';
requireLogin();

// Get student ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    setErrorMessage('Invalid student ID.');
    header('Location: manage_students.php');
    exit();
}

$student_id = (int)$_GET['id'];

// Get student details
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    setErrorMessage('Student not found.');
    header('Location: manage_students.php');
    exit();
}

$student = $result->fetch_assoc();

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
        // Check if email already exists (excluding current student)
        $stmt = $conn->prepare("SELECT id FROM students WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            setErrorMessage('A student with this email already exists.');
        } else {
            // Update student
            $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, phone = ? WHERE id = ?");
            $stmt->bind_param("sssi", $name, $email, $phone, $student_id);
            
            if ($stmt->execute()) {
                setSuccessMessage('Student updated successfully!');
                header('Location: manage_students.php');
                exit();
            } else {
                setErrorMessage('Error updating student. Please try again.');
            }
        }
        $stmt->close();
    }
}

$page_title = 'Edit Student';
include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-pencil"></i> Edit Student
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="name" class="form-label">Student Name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo htmlspecialchars($student['name']); ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($student['email']); ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number *</label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($student['phone']); ?>"
                               placeholder="123-456-7890" required>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="manage_students.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Students
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
