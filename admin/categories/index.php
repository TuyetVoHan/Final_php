<?php
require_once '../../includes/db_connect.php';
require_once '../includes/header.php';

$categories = getAllCategories($pdo);
?>
<div class="container-fluid">
    <h1 class="page-title">Manage Categories</h1>
    <a href="add.php" class="btn btn-success mb-3">Add New Category</a>
    
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Name</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?php echo $category['category_id']; ?></td>
                        <td><?php echo htmlspecialchars($category['name']); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $category['category_id']; ?>" class="btn btn-primary">Edit</a>
                            <a href="../../actions/admin_category_delete.php?id=<?php echo $category['category_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>