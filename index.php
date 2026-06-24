<?php

include('includes/db.php');

$result = $conn->query('SELECT entries.*, projects.NAME as project_name, projects.id as project_id_ref FROM entries JOIN projects ON entries.project_id = projects.id ORDER BY created_at DESC');
?>

<?php include('includes/header.php'); ?>

<h2 class="mb-4">Latest Devlog Entries</h2>

<div class="row">
    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if (!empty($row['image_path'])) { ?>
                    <img src="/devlog/assets/img/<?php echo $row['image_path']; ?>" class="card-img-top"
                        style="height: 150px; object-fit: cover;" alt="<?php echo $row['title']; ?>">
                <?php } else { ?>
                    <div class="card-img-top bg-secondary" style="height: 150px;"></div>
                <?php } ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo $row['title']; ?></h5>
                    <p class="card-text flex-grow-1"><?php echo substr($row['content'], 0, 150) . '...'; ?></p>
                    <div class="mt-auto">
                        <a href="/devlog/project.php?id=<?php echo $row['project_id_ref']; ?>"
                            class="badge bg-secondary text-decoration-none"><?php echo $row['project_name']; ?></a>
                        <small class="text-muted d-block mt-1"><?php echo $row['created_at']; ?></small>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<?php include('includes/footer.php'); ?>