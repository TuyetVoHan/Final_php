<?php
// file: book_details.php (Đã sửa lỗi cú pháp)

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

    <?php if ($book): // Bắt đầu kiểm tra xem sách có tồn tại không ?>
        <div class="book-details-layout">
            <div class="book-details-cover">
                <img src="uploads/books/<?php echo htmlspecialchars($book['cover']); ?>" alt="Cover of <?php echo htmlspecialchars($book['title']); ?>">
            </div>
            <div class="book-details-info">
                <h1 class="book-details-title"><?php echo htmlspecialchars($book['title']); ?></h1>
                <p class="book-details-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                <?php
                // Lấy thông tin đánh giá
                $ratingInfo = getAverageRatingByBookId($pdo, $book['book_id']);
                $avg_rating = $ratingInfo['avg_rating'];
                $review_count = $ratingInfo['review_count'];
                ?>
                <div class="book-average-rating">
                    <?php if ($review_count > 0): ?>
                        <span class="rating-score"><?php echo number_format($avg_rating, 1); ?></span>
                        <div class="review-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?php echo ($i <= round($avg_rating)) ? 'filled' : ''; ?>">&#9733;</span>
                            <?php endfor; ?>
                        </div>
                        <span class="review-count">(<?php echo $review_count; ?> reviews)</span>
                    <?php else: ?>
                        <span class="review-count">No reviews yet</span>
                    <?php endif; ?>
                </div>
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

        <div class="reviews-section">
            <h2 class="section-title">Ratings & Reviews</h2>
            
            <?php
            $reviews = getReviewsByBookId($pdo, $book_id);
            $can_review = false;
            if (isset($_SESSION['user_id'])) {
                $can_review = hasUserPurchasedBook($pdo, $_SESSION['user_id'], $book_id);
            }
            ?>

            <?php if ($can_review): ?>
                <div class="review-form-container card">
                    <h3>Write a Review</h3>
                    <form action="actions/add_review.php" method="POST">
                        <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
                        <div class="form-group rating-stars">
                            <input type="radio" id="star5" name="rating" value="5" required/><label for="star5" title="5 stars"></label>
                            <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="4 stars"></label>
                            <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="3 stars"></label>
                            <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="2 stars"></label>
                            <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="1 star"></label>
                        </div>
                        <div class="form-group">
                            <label for="comment">Your Comment:</label>
                            <textarea name="comment" id="comment" rows="4" class="form-control"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                    </form>
                </div>
            <?php elseif(isset($_SESSION['user_id'])): ?>
                <p>You must purchase this book to leave a review.</p>
            <?php else: ?>
                <p><a href="login.php">Log in</a> to write a review.</p>
            <?php endif; ?>

            <div class="reviews-list">
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-card card">
                            <div class="review-author"><strong><?php echo htmlspecialchars($review['user_name']); ?></strong></div>
                            <div class="review-rating">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <span class="star <?php echo ($i < $review['rating']) ? 'filled' : ''; ?>">&#9733;</span>
                                <?php endfor; ?>
                            </div>
                            <div class="review-comment"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></div>
                            <div class="review-date"><?php echo date('F j, Y', strtotime($review['created_at'])); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>This book has no reviews yet.</p>
                <?php endif; ?>
            </div>
        </div>

    <?php else: // Trường hợp không tìm thấy sách ?>
        <h1 class="page-title">Book Not Found</h1>
        <p>Sorry, the book you are looking for does not exist.</p>
    <?php endif; // Đóng thẻ if ($book) ?>
</div>

<?php
require_once 'includes/footer.php';
?>