<?php

include_once("../includes/auth_check.php");
include_once("../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $engine = $_POST['engine'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO projects (name, engine, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $engine, $description);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}

include_once("../includes/header.php");
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Add New Project</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Project Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Flame Platformer"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Engine</label>
                        <input type="text" name="engine" class="form-control"
                            placeholder="e.g. Flutter/Flame, Godot, Unity" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4"
                            placeholder="Brief description of the project" required></textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" name="submit" class="btn btn-primary">Add Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once "../includes/footer.php"; ?>