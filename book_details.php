<?php
// Include necessary files
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Get the book ID from the URL, validating it's an integer
$book_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Initialize book variable
$book = null;

if ($book_id) {
    // Fetch the book from the database
    $book = getBookById($pdo, $book_id);
}

?>

<div class="container">
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message">
            <?php 
            echo $_SESSION['success_message']; 
            unset($_SESSION['success_message']);
            ?>
        </div>
    <?php endif; ?>

    <?php if ($book): ?>
        <div class="book-details-layout">
            <div class="book-details-cover">
                <img src="uploads/books/<?php echo htmlspecialchars($book['cover']); ?>" alt="Cover of <?php echo htmlspecialchars($book['title']); ?>">
            </div>
            <div class="book-details-info">
                <h1 class="book-details-title"><?php echo htmlspecialchars($book['title']); ?></h1>
                <p class="book-details-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                <p class="book-details-category"><strong>Category:</strong> <?php echo htmlspecialchars($book['category_name'] ?? 'N/A'); ?></p>
                <p class="book-details-price">$<?php echo number_format($book['price'], 2); ?></p>
                <div class="book-details-description">
                    <h2>Description</h2>
                    <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                </div>
                <p><strong>Quantity in stock:</strong> <?php echo htmlspecialchars($book['quantity']); ?></p>

                <?php if ($book['quantity'] > 0): ?>
                    <form action="actions/cart_add.php" method="POST" class="add-to-cart-form">
                        <input type="hidden" name="book_id" value="<?php echo htmlspecialchars($book['book_id']); ?>">
                        <div class="quantity-selector">
                            <label for="quantity">Quantity:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo htmlspecialchars($book['quantity']); ?>">
                        </div>
                        <button type="submit" class="add-to-cart-btn large">Add to Cart</button>
                    </form>
                <?php else: ?>
                    <div class="out-of-stock-message">
                        <p>This book is currently out of stock.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <?php endif; ?>
</div>
<?php
// Include the footer
require_once 'includes/footer.php';
?>