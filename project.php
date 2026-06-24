<?php

include_once 'includes/db.php';

$id = (int) $_GET['id'];

$project = $conn->query("SELECT id, name, engine, description FROM projects WHERE id = $id")->fetch_assoc();

$entriesResult = $conn->query("SELECT * FROM entries WHERE project_id = $id ORDER BY created_at DESC");
?>

<?php include('includes/header.php'); ?>

<div class="mb-5">
    <h2><?php echo $project['name']; ?></h2>
    <span class="badge bg-dark mb-2"><?php echo $project['engine']; ?></span>
    <p class="lead"><?php echo $project['description']; ?></p>
    <hr>
</div>

<h4 class="mb-4">Devlog Entries</h4>

<div class="row">
    <?php while ($row = $entriesResult->fetch_assoc()) { ?>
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
                        <small class="text-muted"><?php echo $row['created_at']; ?></small>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<?php include('includes/footer.php'); ?>