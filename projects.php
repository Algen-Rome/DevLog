<?php

include('includes/db.php');

$result = $conn->query("SELECT * FROM projects");
?>

<?php include('includes/header.php'); ?>

<h2 class="mb-4">My Projects</h2>

<div class="row">
    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo $row['name']; ?></h5>
                    <span class="badge bg-dark mb-2 align-self-start"><?php echo $row['engine']; ?></span>
                    <p class="card-text flex-grow-1"><?php echo $row['description']; ?></p>
                    <div class="mt-auto">
                        <a href="/devlog/project.php?id=<?php echo $row['id']; ?>" class="btn btn-dark w-100">View
                            Devlog</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<?php include('includes/footer.php'); ?>