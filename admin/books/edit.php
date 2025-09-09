<?php
// file: admin/books/edit.php
require_once '../../includes/db_connect.php';
require_once '../includes/header.php';

$book_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$book_id) {
    header('Location: index.php');
    exit();
}

$book = getBookById($pdo, $book_id);
$categories = getAllCategories($pdo);
?>

<div class="container-fluid">
    <h1 class="page-title">Edit Book</h1>

    <div class="card">
        <div class="card-body">
            <form action="../../actions/admin_book_update.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" class="form-control" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select class="form-control" id="category_id" name="category_id">
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['category_id']; ?>" <?php echo ($category['category_id'] == $book['category_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo $book['price']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="quantity">Stock Quantity</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" value="<?php echo $book['quantity']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="year">Year</label>
                    <input type="number" class="form-control" id="year" name="year" value="<?php echo $book['year']; ?>">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5"><?php echo htmlspecialchars($book['description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Current Cover</label>
                    <div><img src="../../uploads/books/<?php echo htmlspecialchars($book['cover']); ?>" alt="" width="100"></div>
                </div>
                <div class="form-group">
                    <label for="cover">New Cover Image (optional)</label>
                    <input type="file" class="form-control-file" id="cover" name="cover">
                </div>
                <button type="submit" class="btn btn-primary">Update Book</button>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>