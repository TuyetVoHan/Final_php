<?php
// file: search.php (Đã sửa lỗi)
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Khởi tạo các biến
$query = '';
$results = [];

// ✅ SỬA LỖI: Lấy trực tiếp từ khóa và loại bỏ khoảng trắng thừa
if (isset($_GET['query'])) {
    // Dùng trim() để xóa các khoảng trắng ở đầu và cuối từ khóa
    $query = trim($_GET['query']);
}

// Chỉ thực hiện tìm kiếm nếu từ khóa không rỗng
if (!empty($query)) {
    // Gọi hàm tìm kiếm
    $results = searchBooks($pdo, $query);
}
?>

<div class="container">
    <h1 class="page-title">Search Results for "<?php echo htmlspecialchars($query); ?>"</h1>
    <p><?php echo count($results); ?> book(s) found.</p>

    <div class="book-grid">
        <?php if (!empty($results)): ?>
            <?php foreach ($results as $book): ?>
                <div class="book-card">
                    <a href="book_details.php?id=<?php echo htmlspecialchars($book['book_id']); ?>">
                        <img src="uploads/books/<?php echo htmlspecialchars($book['cover']); ?>" alt="Cover of <?php echo htmlspecialchars($book['title']); ?>" class="book-cover">
                    </a>
                    <div class="book-info">
                        <h3 class="book-title">
                            <a href="book_details.php?id=<?php echo htmlspecialchars($book['book_id']); ?>">
                                <?php echo htmlspecialchars($book['title']); ?>
                            </a>
                        </h3>
                        <p class="book-author">
                            <a href="book_details.php?id=<?php echo htmlspecialchars($book['book_id']); ?>">
                                <?php echo htmlspecialchars($book['author']); ?>
                            </a>
                        </p>
                        <p class="book-price">$<?php echo number_format($book['price'], 2); ?></p>
                        <form action="actions/cart_add.php" method="POST" style="display:inline;">
                            <input type="hidden" name="book_id" value="<?php echo htmlspecialchars($book['book_id']); ?>">
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php elseif (!empty($query)): ?>
            <p>No books matched your search criteria. Please try a different keyword.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>