<?php
require_once 'config.php';
requireLogin();

$pageTitle = "Home";

// Fetch Categories
$categories = ['Education', 'Healthcare', 'Business', 'Government', 'Environment', 'Agriculture', 'Tourism', 'Technology', 'Finance', 'Transportation', 'Security', 'Entertainment', 'Others'];

// Fetch unique School Years for filter
$years_stmt = $pdo->query("SELECT DISTINCT school_year FROM capstone_projects ORDER BY school_year DESC");
$school_years = $years_stmt->fetchAll(PDO::FETCH_COLUMN);

// Statistics Logic
$total_projects = $pdo->query("SELECT COUNT(*) FROM capstone_projects")->fetchColumn();

$top_cat_stmt = $pdo->query("SELECT category, COUNT(*) as count FROM capstone_projects GROUP BY category ORDER BY count DESC LIMIT 1");
$top_category_data = $top_cat_stmt->fetch();
$top_category = $top_category_data ? $top_category_data['category'] : 'None';

// Total Researchers (unique by student number)
$members_stmt = $pdo->query("SELECT members FROM capstone_projects");
$all_members_json = $members_stmt->fetchAll(PDO::FETCH_COLUMN);
$unique_student_numbers = [];
foreach ($all_members_json as $json) {
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        foreach ($decoded as $member) {
            if (!empty($member['student_number'])) {
                $unique_student_numbers[] = $member['student_number'];
            }
        }
    }
}
$total_researchers = count(array_unique($unique_student_numbers));

// Search and Filter logic
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$school_year = $_GET['school_year'] ?? '';

$query = "SELECT p.*, u.fullname as uploader FROM capstone_projects p JOIN users u ON p.user_id = u.id WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (p.title LIKE ? OR p.abstract LIKE ? OR p.technologies LIKE ? OR p.members LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
}

if ($category) {
    $query .= " AND p.category = ?";
    $params[] = $category;
}

if ($school_year) {
    $query .= " AND p.school_year = ?";
    $params[] = $school_year;
}

$query .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$projects = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="row mb-5">
    <div class="col-12">
        <div class="hero-section rounded-4 p-5 text-white shadow-lg overflow-hidden position-relative" style="background: linear-gradient(135deg, #000080 0%, #0000cd 100%);">
            <div class="position-absolute top-0 end-0 p-5 opacity-10">
                <i class="fas fa-archive fa-10x"></i>
            </div>
            <div class="row align-items-center position-relative">
                <div class="col-lg-8">
                    <h1 class="display-3 fw-bold mb-3">UA-CIT <span class="text-info">CapstoneHub</span></h1>
                    <p class="lead mb-4 opacity-90 fs-4">UA CIT CapstoneHub is a web-based repository system designed for the University of the Assumption College of Information Technology. It allows students to upload, browse, and explore capstone projects in one centralized platform.</p>
                    <div class="d-flex gap-3">
                        <a href="#projects" class="btn btn-light btn-lg px-4 fw-bold text-primary">Explore Projects</a>
                        <?php if (!isLoggedIn()): ?>
                            <a href="login.php" class="btn btn-outline-light btn-lg px-4">Get Started</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="projects"></div>

<!-- Statistics Dashboard -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 mb-3 bg-white rounded-3">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 bg-primary-subtle p-3 rounded-3 text-primary me-3">
                    <i class="fas fa-file-alt fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Projects</h6>
                    <h4 class="fw-bold mb-0"><?php echo $total_projects; ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 mb-3 bg-white rounded-3">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 bg-success-subtle p-3 rounded-3 text-success me-3">
                    <i class="fas fa-tag fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Top Category</h6>
                    <h4 class="fw-bold mb-0"><?php echo htmlspecialchars($top_category); ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 mb-3 bg-white rounded-3">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 bg-info-subtle p-3 rounded-3 text-info me-3">
                    <i class="fas fa-user-graduate fa-2x"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Researchers</h6>
                    <h4 class="fw-bold mb-0"><?php echo $total_researchers; ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filter -->
<div class="card mb-4 p-3 bg-light border-0 rounded-3">
    <form action="index.php" method="GET" class="row g-3">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Search projects..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat; ?>" <?php echo $category == $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="school_year" class="form-select">
                <option value="">All School Years</option>
                <?php foreach ($school_years as $sy): ?>
                    <option value="<?php echo $sy; ?>" <?php echo $school_year == $sy ? 'selected' : ''; ?>><?php echo $sy; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
</div>

<!-- Projects Grid -->
<div class="row">
    <?php if (empty($projects)): ?>
        <div class="col-12 text-center py-5">
            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
            <p class="text-muted">No projects found.</p>
        </div>
    <?php else: ?>
        <?php foreach ($projects as $project): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?php echo $project['image'] ? 'uploads/images/' . $project['image'] : 'https://via.placeholder.com/400x250?text=No+Image'; ?>" class="card-img-top" alt="Project Image" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <span class="badge mb-2" style="width: fit-content; background-color: <?php echo getCategoryColor($project['category']); ?>;"><?php echo $project['category']; ?></span>
                        <h5 class="card-title fw-bold text-truncate" title="<?php echo htmlspecialchars($project['title']); ?>"><?php echo htmlspecialchars($project['title']); ?></h5>
                        <p class="card-text text-muted small mb-3">
                            <i class="fas fa-users me-1"></i> 
                            <?php 
                            $members_data = json_decode($project['members'], true) ?: [];
                            if (empty($members_data)) {
                                echo htmlspecialchars($project['members']);
                            } else {
                                $names = array_map(function($m) { return $m['firstname'] . ' ' . $m['lastname']; }, $members_data);
                                echo htmlspecialchars(implode(', ', $names));
                            }
                            ?><br>
                            <i class="fas fa-calendar-alt me-1"></i> <?php echo htmlspecialchars($project['school_year']); ?>
                        </p>
                        <p class="card-text text-muted small flex-grow-1">
                            <?php echo substr(htmlspecialchars($project['abstract']), 0, 100) . '...'; ?>
                        </p>
                        <a href="project-details.php?id=<?php echo $project['id']; ?>" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
