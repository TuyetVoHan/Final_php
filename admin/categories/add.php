<?php require_once '../includes/header.php'; ?>
<div class="container-fluid">
    <h1 class="page-title">Add New Category</h1>
    <div class="card">
        <div class="card-body">
            <form action="../../actions/admin_category_add.php" method="POST">
                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <button type="submit" class="btn btn-success">Add Category</button>
            </form>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>