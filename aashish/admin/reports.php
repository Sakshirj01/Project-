<?php
require_once '../includes/config.php';
requireLogin();

// Get filter parameters
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Build WHERE clause
$where_clause = "";
$params = [];
$types = "";

if ($filter == 'custom' && !empty($start_date) && !empty($end_date)) {
    $where_clause = "WHERE ib.issue_date BETWEEN ? AND ?";
    $params = [$start_date, $end_date];
    $types = "ss";
}

// Get issued books
$sql = "SELECT ib.*, b.title, b.author, s.name as student_name, s.email as student_email
        FROM issued_books ib
        JOIN books b ON ib.book_id = b.id
        JOIN students s ON ib.student_id = s.id
        $where_clause
        ORDER BY ib.issue_date DESC";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$all_books = $stmt->get_result();

// Get issued books count
$issued_sql = "SELECT COUNT(*) as count FROM issued_books ib $where_clause AND ib.status = 'issued'";
$stmt = $conn->prepare($issued_sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$issued_count = $stmt->get_result()->fetch_assoc()['count'];

// Get returned books count
$returned_sql = "SELECT COUNT(*) as count FROM issued_books ib $where_clause AND ib.status = 'returned'";
$stmt = $conn->prepare($returned_sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$returned_count = $stmt->get_result()->fetch_assoc()['count'];

// Get overdue books
$today = date('Y-m-d');
$overdue_sql = "SELECT COUNT(*) as count FROM issued_books ib 
                JOIN books b ON ib.book_id = b.id
                JOIN students s ON ib.student_id = s.id
                WHERE ib.status = 'issued' AND ib.return_date < ?";
$stmt = $conn->prepare($overdue_sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$overdue_count = $stmt->get_result()->fetch_assoc()['count'];

$page_title = 'Reports';
include '../includes/header.php';
?>

<!-- Report Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-funnel"></i> Report Filters
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-3">
                        <label for="filter" class="form-label">Filter Type</label>
                        <select class="form-select" id="filter" name="filter" onchange="toggleDateFields()">
                            <option value="all" <?php echo $filter == 'all' ? 'selected' : ''; ?>>All Records</option>
                            <option value="custom" <?php echo $filter == 'custom' ? 'selected' : ''; ?>>Date Range</option>
                        </select>
                    </div>
                    <div class="col-md-3" id="start_date_field" style="display: <?php echo $filter == 'custom' ? 'block' : 'none'; ?>;">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="<?php echo htmlspecialchars($start_date); ?>">
                    </div>
                    <div class="col-md-3" id="end_date_field" style="display: <?php echo $filter == 'custom' ? 'block' : 'none'; ?>;">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="<?php echo htmlspecialchars($end_date); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Apply Filter
                            </button>
                            <a href="reports.php" class="btn btn-secondary">Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Issued
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $issued_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-box-arrow-right fa-2x text-gray-300"></i>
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
                            Total Returned
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $returned_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-check-circle fa-2x text-gray-300"></i>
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
                            Overdue Books
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $overdue_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Records
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $all_books->num_rows; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-file-earmark-text fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reports Table -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-file-earmark-text"></i> Library Reports
        </h6>
    </div>
    <div class="card-body">
        <?php if ($all_books->num_rows > 0): ?>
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
                            <th>Returned Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($book = $all_books->fetch_assoc()): 
                            $today = new DateTime();
                            $return_date = new DateTime($book['return_date']);
                            $is_overdue = $return_date < $today && $book['status'] == 'issued';
                        ?>
                            <tr class="<?php echo $is_overdue ? 'table-warning' : ''; ?>">
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                <td><?php echo htmlspecialchars($book['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($book['student_email']); ?></td>
                                <td><?php echo formatDate($book['issue_date']); ?></td>
                                <td><?php echo formatDate($book['return_date']); ?></td>
                                <td>
                                    <?php if ($book['status'] == 'issued'): ?>
                                        <span class="badge bg-warning">Issued</span>
                                        <?php if ($is_overdue): ?>
                                            <span class="badge bg-danger">Overdue</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-success">Returned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo $book['returned_at'] ? formatDate($book['returned_at']) : 'N/A'; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <i class="bi bi-file-earmark-text text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">
                    <?php echo $filter == 'custom' && !empty($start_date) && !empty($end_date) ? 
                        'No records found in the selected date range.' : 
                        'No records found in the library.'; ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleDateFields() {
    var filter = document.getElementById('filter').value;
    var startField = document.getElementById('start_date_field');
    var endField = document.getElementById('end_date_field');
    
    if (filter === 'custom') {
        startField.style.display = 'block';
        endField.style.display = 'block';
    } else {
        startField.style.display = 'none';
        endField.style.display = 'none';
    }
}
</script>

<?php include '../includes/footer.php'; ?>
