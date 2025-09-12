<?php
// file: index.php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// --- BẮT ĐẦU LOGIC PHÂN TRANG ---

// 1. Cài đặt các biến
$books_per_page = 10; // Số sách hiển thị trên mỗi trang

// 2. Lấy tổng số sách
$total_books = getTotalBookCount($pdo);

// 3. Tính tổng số trang
$total_pages = ceil($total_books / $books_per_page);

// 4. Xác định trang hiện tại (lấy từ URL, ví dụ: index.php?page=2)
$current_page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, [
    'options' => [
        'default' => 1, // Mặc định là trang 1
        'min_range' => 1,
        'max_range' => $total_pages
    ]
]);

// 5. Tính OFFSET cho câu lệnh SQL (vị trí bắt đầu lấy dữ liệu)
$offset = ($current_page - 1) * $books_per_page;

// 6. Lấy sách cho trang hiện tại
$books = getBooksByPage($pdo, $books_per_page, $offset);

// --- KẾT THÚC LOGIC PHÂN TRANG ---
?>

<div class="container">
    <h1 class="page-title">All Books</h1>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message">
            <?php 
            echo $_SESSION['success_message']; 
            unset($_SESSION['success_message']);
            ?>
        </div>
    <?php endif; ?>
    
    <div class="book-grid">
        <?php if (!empty($books)): ?>
            <?php foreach ($books as $book): ?>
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
                        <?php if ($book['quantity'] > 0): ?>
                            <form action="actions/cart_add.php" method="POST" style="display:inline;">
                                <input type="hidden" name="book_id" value="<?php echo htmlspecialchars($book['book_id']); ?>">
                                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <button class="out-of-stock-btn" disabled>Out of Stock</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No books are available at the moment. Please check back later.</p>
        <?php endif; ?>
    </div>

    <div class="pagination">
        <?php if ($total_pages > 1): ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
<a href="books.php?page=<?php echo $i; ?>" class="<?php echo ($i == $current_page) ? 'active' : ''; ?>">                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        <?php endif; ?>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>