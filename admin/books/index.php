<?php
// file: admin/books/index.php
require_once '../../includes/db_connect.php';
require_once '../includes/header.php';

// Lấy tất cả sách để hiển thị (sử dụng lại hàm getBooksByPage nhưng không giới hạn)
$all_books = $pdo->query("SELECT b.*, c.name as category_name FROM books b LEFT JOIN category c ON b.category_id = c.category_id ORDER BY b.title ASC")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="page-title">Manage Books</h1>
    <a href="add.php" class="btn btn-success mb-3">Add New Book</a>
    
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message">
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_books as $book): ?>
                    <tr>
                        <td><img src="../../uploads/books/<?php echo htmlspecialchars($book['cover']); ?>" alt="" width="50"></td>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                        <td><?php echo htmlspecialchars($book['category_name'] ?? 'N/A'); ?></td>
                        <td>$<?php echo number_format($book['price'], 2); ?></td>
                        <td><?php echo $book['quantity']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $book['book_id']; ?>" class="btn btn-primary">Edit</a>
                            <a href="../../actions/admin_book_delete.php?id=<?php echo $book['book_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this book?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>