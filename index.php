<?php
// file: index.php (nội dung mới)
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Lấy 8 cuốn sách bán chạy nhất
$bestselling_books = getBestsellingBooks($pdo, 8);
?>

<div class="container">
    <div class="hero-section">
        <h1>Welcome to Our Bookstore</h1>
        <p>Discover your next great read from our curated collection.</p>
    </div>

    <h2 class="section-title">Bestselling Books</h2>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message">
            <?php 
            echo $_SESSION['success_message']; 
            unset($_SESSION['success_message']);
            ?>
        </div>
    <?php endif; ?>
    
    <div class="book-grid">
        <?php if (!empty($bestselling_books)): ?>
            <?php foreach ($bestselling_books as $book): ?>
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
            <p>Bestsellers are not available at the moment. Please check back later.</p>
        <?php endif; ?>
    </div>
    
    <div class="view-more-container">
        <a href="books.php" class="view-more-btn">View More Books</a>
    </div>

</div>

<?php
require_once 'includes/footer.php';
?>