<?php
// file: admin/books/add.php
require_once '../../includes/db_connect.php';
require_once '../includes/header.php';

$categories = getAllCategories($pdo);
?>

<div class="container-fluid">
    <h1 class="page-title">Add New Book</h1>

    <div class="card">
        <div class="card-body">
            <form action="../../actions/admin_book_add.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" class="form-control" id="author" name="author" required>
                </div>
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select class="form-control" id="category_id" name="category_id">
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                </div>
                <div class="form-group">
                    <label for="quantity">Stock Quantity</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" required>
                </div>
                 <div class="form-group">
                    <label for="year">Year</label>
                    <input type="number" class="form-control" id="year" name="year">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5"></textarea>
                </div>
                <div class="form-group">
                    <label for="cover">Cover Image</label>
                    <input type="file" class="form-control-file" id="cover" name="cover" required>
                </div>
                <button type="submit" class="btn btn-success">Add Book</button>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>