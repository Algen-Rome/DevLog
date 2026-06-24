<?php

include_once "../includes/auth_check.php";
include_once "../includes/db.php";

$result = $conn->query("SELECT entries.*, projects.name as project_name FROM entries JOIN projects ON entries.project_id = projects.id");

include_once "../includes/header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard</h2>
    <div>
        <a href="add_entry.php" class="btn btn-primary me-2">+ Add Entry</a>
        <a href="add_project.php" class="btn btn-secondary">+ Add Project</a>
        <a href="../logout.php" class="btn btn-outline-danger ms-2">Logout</a>
    </div>
</div>

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Title</th>
            <th>Project</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['title']; ?></td>
                <td><span class="badge bg-secondary"><?php echo $row['project_name']; ?></span></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a href="edit_entry.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                        onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php include_once "../includes/footer.php"; ?>