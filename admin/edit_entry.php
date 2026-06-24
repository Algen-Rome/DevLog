<?php

include_once("../includes/auth_check.php");
include_once("../includes/db.php");

$id = (int) $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM entries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$entry = $stmt->get_result()->fetch_assoc();

$projects = $conn->query("SELECT * FROM projects");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $project_id = $_POST['project_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("UPDATE entries SET project_id = ?, title = ?, content = ? WHERE id = ?");
    $stmt->bind_param("issi", $project_id, $title, $content, $id);
    $stmt->execute();

    header('Location: dashboard.php');
    exit();
}

?>

<?php include_once("../includes/header.php"); ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Edit Entry</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Project</label>
                        <select name="project_id" class="form-select">
                            <?php while ($row = $projects->fetch_assoc()) { ?>
                                <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $entry['project_id']) ? 'selected' : ''; ?>>
                                    <?php echo $row['name']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo $entry['title']; ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="6"
                            required><?php echo $entry['content']; ?></textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" name="submit" class="btn btn-warning">Update Entry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once("../includes/footer.php"); ?>