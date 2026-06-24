<?php

include_once "../includes/auth_check.php";
include_once "../includes/db.php";

$projects = $conn->query("SELECT * FROM projects");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $project_id = $_POST['project_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $created_at = date('Y-m-d');
    $image_path = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $upload_path = '../assets/img/' . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            $image_path = $filename;
        }
    }

    $stmt = $conn->prepare("INSERT INTO entries (project_id, title, content, image_path, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $project_id, $title, $content, $image_path, $created_at);
    $stmt->execute();

    header('Location: dashboard.php');
    exit();
}

include_once "../includes/header.php";
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Add New Entry</h4>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Project</label>
                        <select name="project_id" class="form-select">
                            <?php while ($row = $projects->fetch_assoc()) { ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Entry title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="6" placeholder="What did you work on?"
                            required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Screenshot (optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" name="submit" class="btn btn-primary">Add Entry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once "../includes/footer.php"; ?>