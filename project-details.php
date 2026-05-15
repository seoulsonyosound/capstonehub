<?php
require_once 'config.php';
requireLogin();

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT p.*, u.fullname as uploader FROM capstone_projects p JOIN users u ON p.user_id = u.id WHERE p.id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if (!$project) {
    header('Location: index.php');
    exit;
}

$pageTitle = $project['title'];
include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Project Details</li>
            </ol>
        </nav>
        
        <img src="<?php echo $project['image'] ? 'uploads/images/' . $project['image'] : 'https://via.placeholder.com/800x450?text=No+Image'; ?>" class="img-fluid rounded-3 mb-4 w-100" alt="Project Image" style="max-height: 450px; object-fit: cover;">
        
        <h1 class="fw-bold mb-3"><?php echo htmlspecialchars($project['title']); ?></h1>
        
        <div class="mb-4">
            <span class="badge px-3 py-2" style="background-color: <?php echo getCategoryColor($project['category']); ?>;"><?php echo $project['category']; ?></span>
            <span class="badge bg-secondary px-3 py-2 ms-2"><?php echo $project['school_year']; ?></span>
        </div>

        <h4 class="fw-bold mt-4">Abstract</h4>
        <p class="text-muted" style="text-align: justify; line-height: 1.8;">
            <?php echo nl2br(htmlspecialchars($project['abstract'])); ?>
        </p>

        <h4 class="fw-bold mt-4">Technologies Used</h4>
        <div class="d-flex flex-wrap gap-2 mb-4">
            <?php 
            $techs = explode(',', $project['technologies']);
            foreach ($techs as $tech): 
            ?>
                <span class="badge bg-light text-dark border"><?php echo htmlspecialchars(trim($tech)); ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold mb-3">Project Information</h5>
            <div class="mb-3">
                <label class="text-muted small d-block mb-1">Researchers / Group Members</label>
                <div class="list-group list-group-flush border rounded">
                    <?php 
                    $members_data = json_decode($project['members'], true) ?: [];
                    if (empty($members_data)) {
                        echo '<p class="p-2 mb-0">' . htmlspecialchars($project['members']) . '</p>';
                    } else {
                        foreach ($members_data as $m): 
                    ?>
                        <div class="list-group-item py-2">
                            <div class="fw-bold"><?php echo htmlspecialchars($m['firstname'] . ' ' . $m['lastname']); ?></div>
                            <small class="text-muted">Student No: <?php echo htmlspecialchars($m['student_number']); ?></small>
                        </div>
                    <?php 
                        endforeach;
                    } 
                    ?>
                </div>
            </div>
            <div class="mb-3">
                <label class="text-muted small d-block">Adviser</label>
                <p class="fw-bold mb-0"><?php echo htmlspecialchars($project['adviser']); ?></p>
            </div>
            <div class="mb-3">
                <label class="text-muted small d-block">Uploaded By</label>
                <div class="d-flex align-items-center mt-1">
                    <i class="fas fa-user-circle me-2"></i>
                    <span class="fw-bold"><?php echo htmlspecialchars($project['uploader']); ?></span>
                </div>
            </div>
            <hr>
            <?php if ($project['document']): ?>
                <a href="uploads/documents/<?php echo $project['document']; ?>" class="btn btn-primary w-100" download>
                    <i class="fas fa-download me-2"></i>Download Documentation
                </a>
            <?php else: ?>
                <button class="btn btn-secondary w-100" disabled>
                    <i class="fas fa-file-alt me-2"></i>No Documentation Available
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
