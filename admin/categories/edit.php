<?php
require_once '../../includes/db_connect.php';
require_once '../includes/header.php';

$category_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$category_id) { header('Location: index.php'); exit(); }

$category = getCategoryById($pdo, $category_id);
?>
<div class="container-fluid">
    <h1 class="page-title">Edit Category</h1>
    <div class="card">
        <div class="card-body">
            <form action="../../actions/admin_category_update.php" method="POST">
                <input type="hidden" name="category_id" value="<?php echo $category['category_id']; ?>">
                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Category</button>
            </form>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>