<?php
require_once 'config.php';
requireLogin();

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: dashboard.php');
    exit;
}

// Fetch Project and ensure it belongs to the user
$stmt = $pdo->prepare("SELECT * FROM capstone_projects WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$project = $stmt->fetch();

if (!$project) {
    header('Location: dashboard.php');
    exit;
}

$pageTitle = "Edit Project";
$categories = ['Education', 'Healthcare', 'Business', 'Government', 'Environment', 'Agriculture', 'Tourism', 'Technology', 'Finance', 'Transportation', 'Security', 'Entertainment', 'Others'];

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $adviser = $_POST['adviser'];
    $school_year = $_POST['school_year'];
    $category = $_POST['category'];
    $abstract = $_POST['abstract'];
    $technologies = $_POST['technologies'];

    // Process Members
    $firstnames = $_POST['member_firstname'] ?? [];
    $lastnames = $_POST['member_lastname'] ?? [];
    $student_numbers = $_POST['member_student_number'] ?? [];
    $members_array = [];

    for ($i = 0; $i < count($firstnames); $i++) {
        if (!empty($firstnames[$i]) && !empty($lastnames[$i])) {
            $members_array[] = [
                'firstname' => $firstnames[$i],
                'lastname' => $lastnames[$i],
                'student_number' => $student_numbers[$i]
            ];
        }
    }
    $members = json_encode($members_array);
    
    $image_name = $project['image'];
    $doc_name = $project['document'];

    // Handle Image Update
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if ($_FILES['image']['size'] <= 2 * 1024 * 1024) { // 2MB
                // Delete old image
                if ($project['image'] && file_exists('uploads/images/' . $project['image'])) {
                    unlink('uploads/images/' . $project['image']);
                }
                $image_name = time() . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/images/' . $image_name);
            } else {
                $error = "Image size exceeds 2MB limit.";
            }
        } else {
            $error = "Invalid image format.";
        }
    }

    // Handle Document Update
    if (empty($error) && isset($_FILES['document']) && $_FILES['document']['error'] == 0) {
        $allowed = ['pdf'];
        $filename = $_FILES['document']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if ($_FILES['document']['size'] <= 10 * 1024 * 1024) { // 10MB
                // Delete old document
                if ($project['document'] && file_exists('uploads/documents/' . $project['document'])) {
                    unlink('uploads/documents/' . $project['document']);
                }
                $doc_name = time() . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['document']['tmp_name'], 'uploads/documents/' . $doc_name);
            } else {
                $error = "Document size exceeds 10MB limit.";
            }
        } else {
            $error = "Invalid document format.";
        }
    }

    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("UPDATE capstone_projects SET title = ?, members = ?, adviser = ?, school_year = ?, category = ?, abstract = ?, technologies = ?, image = ?, document = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$title, $members, $adviser, $school_year, $category, $abstract, $technologies, $image_name, $doc_name, $id, $_SESSION['user_id']]);
            $success = "Project updated successfully!";
            header("Refresh: 2; url=dashboard.php");
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h3 class="fw-bold mb-4">Edit Project</h3>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="edit-project.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-bold">Project Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($project['title']); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Researchers / Group Members</label>
                    <div id="members-container">
                        <?php 
                        $members_data = json_decode($project['members'], true) ?: [];
                        if (empty($members_data)) {
                            $members_data = [['firstname' => '', 'lastname' => '', 'student_number' => '']];
                        }
                        foreach ($members_data as $index => $m): 
                        ?>
                        <div class="member-entry row g-2 mb-2">
                            <div class="col-md-4">
                                <input type="text" name="member_firstname[]" class="form-control" placeholder="First Name" value="<?php echo htmlspecialchars($m['firstname']); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="member_lastname[]" class="form-control" placeholder="Last Name" value="<?php echo htmlspecialchars($m['lastname']); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="member_student_number[]" class="form-control" placeholder="Student Number" value="<?php echo htmlspecialchars($m['student_number']); ?>" required>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-outline-danger w-100 remove-member" <?php echo count($members_data) <= 1 ? 'disabled' : ''; ?>><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" id="add-member" class="btn btn-outline-secondary btn-sm mt-2">
                        <i class="fas fa-plus me-1"></i> Add Member
                    </button>
                </div>
                
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Adviser</label>
                        <input type="text" name="adviser" class="form-control" value="<?php echo htmlspecialchars($project['adviser']); ?>" required>
                    </div>
                </div>

                <script>
                document.getElementById('add-member').addEventListener('click', function() {
                    const container = document.getElementById('members-container');
                    const entries = container.querySelectorAll('.member-entry');
                    const firstEntry = entries[0];
                    const newEntry = firstEntry.cloneNode(true);
                    
                    // Clear inputs
                    newEntry.querySelectorAll('input').forEach(input => input.value = '');
                    
                    // Enable remove button
                    const removeBtn = newEntry.querySelector('.remove-member');
                    removeBtn.disabled = false;
                    removeBtn.addEventListener('click', function() {
                        newEntry.remove();
                    });
                    
                    container.appendChild(newEntry);
                });

                document.querySelectorAll('.remove-member').forEach(btn => {
                    btn.addEventListener('click', function() {
                        if (document.querySelectorAll('.member-entry').length > 1) {
                            this.closest('.member-entry').remove();
                        }
                    });
                });
                </script>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">School Year</label>
                        <input type="text" name="school_year" class="form-control" value="<?php echo htmlspecialchars($project['school_year']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat; ?>" <?php echo $project['category'] == $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Abstract / Description</label>
                    <textarea name="abstract" class="form-control" rows="5" required><?php echo htmlspecialchars($project['abstract']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Technologies Used</label>
                    <input type="text" name="technologies" class="form-control" value="<?php echo htmlspecialchars($project['technologies']); ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Project Image (Leave blank to keep current)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <?php if ($project['image']): ?>
                            <small class="text-muted">Current: <?php echo $project['image']; ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Documentation (Leave blank to keep current)</label>
                        <input type="file" name="document" class="form-control" accept="application/pdf">
                        <?php if ($project['document']): ?>
                            <small class="text-muted">Current: <?php echo $project['document']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4" style="background-color: #000080; border-color: #000080;">Update Project</button>
                    <a href="dashboard.php" class="btn btn-light px-4 ms-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
