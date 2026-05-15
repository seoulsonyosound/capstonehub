<?php
require_once 'config.php';
requireLogin();

$pageTitle = "Dashboard";

// Fetch User's Projects
$stmt = $pdo->prepare("SELECT * FROM capstone_projects WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$user_projects = $stmt->fetchAll();

// Statistics
$total_projects = $pdo->query("SELECT COUNT(*) FROM capstone_projects")->fetchColumn();
$user_project_count = count($user_projects);

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
        <p class="text-muted">Manage your uploaded capstone projects here.</p>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-6 mb-3">
        <div class="card text-white p-4" style="background-color: #0d6efd;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Total Projects in Repo</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_projects; ?></h2>
                </div>
                <i class="fas fa-archive fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card bg-success text-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Your Uploaded Projects</h6>
                    <h2 class="fw-bold mb-0"><?php echo $user_project_count; ?></h2>
                </div>
                <i class="fas fa-upload fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">My Projects</h4>
    <a href="add-project.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add New Project</a>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Project Title</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Created At</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($user_projects)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <p class="text-muted mb-0">You haven't uploaded any projects yet.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($user_projects as $project): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold d-block text-truncate" style="max-width: 300px;"><?php echo htmlspecialchars($project['title']); ?></span>
                                <small class="text-muted">
                                    <?php 
                                    $members_data = json_decode($project['members'], true) ?: [];
                                    if (empty($members_data)) {
                                        echo htmlspecialchars($project['members']);
                                    } else {
                                        $names = array_map(function($m) { return $m['firstname'] . ' ' . $m['lastname']; }, $members_data);
                                        echo htmlspecialchars(implode(', ', $names));
                                    }
                                    ?>
                                </small>
                            </td>
                            <td><span class="badge" style="background-color: <?php echo getCategoryColor($project['category']); ?>;"><?php echo $project['category']; ?></span></td>
                            <td><?php echo $project['school_year']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                            <td class="text-end pe-4">
                                <a href="project-details.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                                <a href="edit-project.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-outline-primary ms-1" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="delete-project.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-outline-danger ms-1" onclick="return confirm('Are you sure you want to delete this project?')" title="Delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
