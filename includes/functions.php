<?php
// This file will contain functions shared across the website.

/**
 * Gets all books from the database.
 *
 * @param PDO $pdo The PDO connection object.
 * @return array An array containing all book records.
 */
function getAllBooks(PDO $pdo): array
{
    try {
        // 1. Prepare the SQL statement
        $stmt = $pdo->prepare("SELECT book_id, title, author, price, cover FROM books ORDER BY title ASC");

        // 2. Execute the statement
        $stmt->execute();

        // 3. Fetch all results and return them
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        // Handle errors if the query fails
        // In a real application, you should log this error instead of displaying it
        error_log("Database query failed: " . $e->getMessage());
        return []; // Return an empty array on error
    }
}

/**
 * Gets a single book by its ID, including category name. (VERSION ĐÃ CẬP NHẬT)
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $id The ID of the book to retrieve.
 * @return array|false An array with the book's data, or false if not found.
 */
function getBookById(PDO $pdo, int $id)
{
    try {
        // Sử dụng LEFT JOIN để kết nối với bảng category và lấy tên danh mục
        $stmt = $pdo->prepare("
            SELECT b.*, c.name as category_name 
            FROM books b
            LEFT JOIN category c ON b.category_id = c.category_id
            WHERE b.book_id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Finds a user by their username.
 *
 * @param PDO $pdo The PDO connection object.
 * @param string $username The username to search for.
 * @return array|false The user's data or false if not found.
 */
function findUserByUsername(PDO $pdo, string $username)
{
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Creates a new user in the database.
 *
 * @param PDO $pdo The PDO connection object.
 * @param string $name The user's name.
 * @param string $email The user's email.
 * @param string $passwordHash The hashed password.
 * @param string $username The user's chosen username. // <-- THAM SỐ MỚI
 * @return bool True on success, false on failure.
 */
function createUser(PDO $pdo, string $name, string $email, string $passwordHash, string $username): bool // <-- THÊM $username
{
    try {
        // ✅ CẬP NHẬT CÂU LỆNH INSERT
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, username) VALUES (?, ?, ?, ?)");
        
        // ✅ THÊM BIẾN $username VÀO THỰC THI
        return $stmt->execute([$name, $email, $passwordHash, $username]);
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Finds a user by their email address.
 *
 * @param PDO $pdo The PDO connection object.
 * @param string $email The email to search for.
 * @return array|false The user's data or false if not found.
 */
function findUserByEmail(PDO $pdo, string $email) // <-- CHÚNG TA VẪN CẦN HÀM NÀY
{
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Counts the total number of books in the database.
 *
 * @param PDO $pdo The PDO connection object.
 * @return int The total number of books.
 */
function getTotalBookCount(PDO $pdo): int
{
    try {
        $stmt = $pdo->prepare("SELECT COUNT(book_id) FROM books");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        return 0;
    }
}

/**
 * Gets a specific "page" of books from the database.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $limit The number of books per page.
 * @param int $offset The starting point for the query.
 * @return array An array of book records for the current page.
 */
function getBooksByPage(PDO $pdo, int $limit, int $offset): array
{
    try {
        // Sử dụng LIMIT và OFFSET để lấy đúng số lượng sách cho trang hiện tại
        $stmt = $pdo->prepare("SELECT book_id, title, author, price, cover, quantity FROM books ORDER BY title ASC LIMIT :limit OFFSET :offset");
        
        // Gán các giá trị vào câu lệnh prepared statement
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        return [];
    }
}

/**
 * Gets the bestselling books from the database.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $limit The number of bestselling books to retrieve.
 * @return array An array of the bestselling book records.
 */
function getBestsellingBooks(PDO $pdo, int $limit = 8): array
{
    try {
        // Câu lệnh SQL này kết hợp 3 bảng:
        // 1. Đếm tổng số lượng (quantity) của mỗi book_id trong bảng `order_items`.
        // 2. Sắp xếp theo tổng số lượng giảm dần.
        // 3. Kết nối với bảng `books` để lấy thông tin chi tiết của sách.
        // 4. Giới hạn số lượng sách trả về.
        $stmt = $pdo->prepare("
            SELECT b.book_id, b.title, b.author, b.price, b.cover, b.quantity, SUM(oi.quantity) as total_sold
            FROM order_items oi
            JOIN books b ON oi.book_id = b.book_id
            GROUP BY oi.book_id
            ORDER BY total_sold DESC
            LIMIT :limit
        ");
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        return [];
    }
}

/**
 * Creates a new order, including shipping details, and updates stock. (VERSION ĐÃ CẬP NHẬT)
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $userId The ID of the user placing the order.
 * @param array $shippingDetails An array with name, phone, and address.
 * @param array $cart The shopping cart session array.
 * @param float $total The total amount of the order.
 * @return int|false The new order ID on success, or false on failure.
 */
function createOrder(PDO $pdo, int $userId, array $shippingDetails, array $cart, float $total)
{
    try {
        $pdo->beginTransaction();

        // 1. Chèn vào bảng `orders`, bao gồm cả thông tin giao hàng
        $stmtOrder = $pdo->prepare(
            "INSERT INTO orders (user_id, shipping_name, shipping_phone, shipping_address, total, status) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmtOrder->execute([
            $userId,
            $shippingDetails['name'],
            $shippingDetails['phone'],
            $shippingDetails['address'],
            $total,
            'Processing'
        ]);
        
        $orderId = $pdo->lastInsertId();

        // Chuẩn bị các câu lệnh cho vòng lặp
        $stmtItems = $pdo->prepare("INSERT INTO order_items (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmtUpdateStock = $pdo->prepare("UPDATE books SET quantity = quantity - ? WHERE book_id = ?");

        // 2. Chèn từng sản phẩm vào `order_items` VÀ cập nhật kho
        foreach ($cart as $item) {
            $stmtItems->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);
            $stmtUpdateStock->execute([$item['quantity'], $item['id']]);
        }

        $pdo->commit();
        return $orderId;

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Order creation failed: " . $e->getMessage());
        return false;
    }
}


/**
 * Checks if the current user is logged in and has an 'admin' role.
 * If not, it redirects them to the login page and terminates the script.
 */
function checkAdmin()
{
    // session_start() must be called before accessing $_SESSION
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        $_SESSION['error_message'] = 'You do not have permission to access this page.';
        // Chuyển hướng về trang đăng nhập ở thư mục gốc
        header('Location: ../login.php');
        exit();
    }
}

function getTotalUserCount(PDO $pdo): int
{
    return (int)$pdo->query("SELECT COUNT(user_id) FROM users WHERE role = 'customer'")->fetchColumn();
}

function getTotalOrderCount(PDO $pdo): int
{
    return (int)$pdo->query("SELECT COUNT(order_id) FROM orders")->fetchColumn();
}

function getTotalSales(PDO $pdo): float
{
    // Chỉ tính tổng doanh thu từ các đơn hàng đã giao thành công (ví dụ)
    $total = $pdo->query("SELECT SUM(total) FROM orders WHERE status = 'Delivered'")->fetchColumn();
    return (float)$total;
}

function getRecentOrders(PDO $pdo, int $limit = 5): array
{
    $stmt = $pdo->prepare("
        SELECT o.order_id, o.total, o.status, o.created_at, u.name as user_name
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        ORDER BY o.created_at DESC
        LIMIT :limit
    ");
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Gets all categories from the database.
 *
 * @param PDO $pdo The PDO connection object.
 * @return array An array of all categories.
 */
function getAllCategories(PDO $pdo): array
{
    try {
        $stmt = $pdo->query("SELECT * FROM category ORDER BY name ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        return [];
    }
}

/**
 * Creates a new book in the database.
 *
 * @param PDO $pdo The PDO connection object.
 * @param array $data An associative array of book data.
 * @return bool True on success, false on failure.
 */
function createBook(PDO $pdo, array $data): bool
{
    try {
        $sql = "INSERT INTO books (title, author, category_id, year, price, quantity, description, cover) 
                VALUES (:title, :author, :category_id, :year, :price, :quantity, :description, :cover)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($data);
    } catch (PDOException $e) {
        error_log("Create book failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Updates an existing book in the database. (VERSION ĐÃ SỬA LỖI)
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $bookId The ID of the book to update.
 * @param array $data An associative array of book data to update.
 * @return bool True on success, false on failure.
 */
function updateBook(PDO $pdo, int $bookId, array $data): bool
{
    // Bắt đầu câu lệnh SQL
    $sql = "UPDATE books SET ";
    $params = [];
    
    // Xây dựng phần SET của câu lệnh một cách linh hoạt
    foreach ($data as $key => $value) {
        $sql .= "$key = :$key, ";
        $params[":$key"] = $value;
    }
    
    // Xóa dấu phẩy và khoảng trắng cuối cùng
    $sql = rtrim($sql, ', ');
    
    // Thêm điều kiện WHERE
    $sql .= " WHERE book_id = :book_id";
    $params[':book_id'] = $bookId;
    
    try {
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    } catch (PDOException $e) {
        error_log("Update book failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Deletes a book from the database.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $id The ID of the book to delete.
 * @return bool True on success, false on failure.
 */
function deleteBook(PDO $pdo, int $id): bool
{
    try {
        $stmt = $pdo->prepare("DELETE FROM books WHERE book_id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Delete book failed: " . $e->getMessage());
        return false;
    }
}

function getCategoryById(PDO $pdo, int $id)
{
    $stmt = $pdo->prepare("SELECT * FROM category WHERE category_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function createCategory(PDO $pdo, string $name): bool
{
    try {
        $stmt = $pdo->prepare("INSERT INTO category (name) VALUES (?)");
        return $stmt->execute([$name]);
    } catch (PDOException $e) {
        error_log("Create category failed: " . $e->getMessage());
        return false;
    }
}

function updateCategory(PDO $pdo, int $id, string $name): bool
{
    try {
        $stmt = $pdo->prepare("UPDATE category SET name = ? WHERE category_id = ?");
        return $stmt->execute([$name, $id]);
    } catch (PDOException $e) {
        error_log("Update category failed: " . $e->getMessage());
        return false;
    }
}

function deleteCategory(PDO $pdo, int $id): bool
{
    try {
        $stmt = $pdo->prepare("DELETE FROM category WHERE category_id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Delete category failed: " . $e->getMessage());
        return false;
    }
}

function getAllUsers(PDO $pdo): array
{
    return $pdo->query("SELECT user_id, name, username, email, role FROM users ORDER BY name ASC")->fetchAll();
}

function getUserById(PDO $pdo, int $id)
{
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function updateUserByAdmin(PDO $pdo, int $id, array $data): bool
{
    try {
        $stmt = $pdo->prepare("UPDATE users SET name = :name, username = :username, email = :email, role = :role WHERE user_id = :user_id");
        $data['user_id'] = $id;
        return $stmt->execute($data);
    } catch (PDOException $e) {
        error_log("Admin update user failed: " . $e->getMessage());
        return false;
    }
}

function deleteUser(PDO $pdo, int $id): bool
{
    // Cẩn thận: nên có cơ chế không cho xóa user đã có đơn hàng, hoặc gán đơn hàng cho user "ẩn danh"
    // Ví dụ đơn giản là xóa trực tiếp
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Delete user failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Checks if a user has any existing orders.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $userId The ID of the user to check.
 * @return bool True if the user has orders, false otherwise.
 */
function checkUserHasOrders(PDO $pdo, int $userId): bool
{
    $stmt = $pdo->prepare("SELECT COUNT(order_id) FROM orders WHERE user_id = ?");
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn() > 0;
}

/**
 * Gets all orders with customer names for the admin panel.
 *
 * @param PDO $pdo The PDO connection object.
 * @return array An array of all orders.
 */
function getAllOrders(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT o.order_id, o.total, o.status, o.created_at, u.name as customer_name
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        ORDER BY o.created_at DESC
    ");
    return $stmt->fetchAll();
}

/**
 * Gets detailed information for a single order, including its items. (VERSION ĐÃ SỬA LỖI)
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $orderId The ID of the order to retrieve.
 * @return array|false An associative array with 'details' and 'items', or false if not found.
 */
function getOrderDetailsById(PDO $pdo, int $orderId)
{
    // Lấy thông tin chính của đơn hàng và thông tin khách hàng
    $stmtDetails = $pdo->prepare("
        SELECT 
            o.*,
            u.email
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        WHERE o.order_id = ?
    ");
    $stmtDetails->execute([$orderId]);
    $details = $stmtDetails->fetch();

    if (!$details) {
        return false;
    }

    // Lấy các sản phẩm trong đơn hàng (phần này giữ nguyên)
    $stmtItems = $pdo->prepare("
        SELECT oi.quantity, oi.price, b.title
        FROM order_items oi
        JOIN books b ON oi.book_id = b.book_id
        WHERE oi.order_id = ?
    ");
    $stmtItems->execute([$orderId]);
    $items = $stmtItems->fetchAll();

    return ['details' => $details, 'items' => $items];
}

/**
 * Updates the status of an order.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $orderId The ID of the order to update.
 * @param string $status The new status.
 * @return bool True on success, false on failure.
 */
function updateOrderStatus(PDO $pdo, int $orderId, string $status): bool
{
    try {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        return $stmt->execute([$status, $orderId]);
    } catch (PDOException $e) {
        error_log("Update order status failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Updates a user's own profile information.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $userId The ID of the user to update.
 * @param array $data An associative array of data to update (name, phone, address).
 * @return bool True on success, false on failure.
 */
function updateUserProfile(PDO $pdo, int $userId, array $data): bool
{
    try {
        // Lưu ý: Không cho phép người dùng tự đổi email, username, hoặc role ở đây.
        // Mật khẩu nên được xử lý trong một form riêng biệt.
        $sql = "UPDATE users SET name = :name, phone = :phone, address = :address WHERE user_id = :user_id";
        
        $params = [
            ':name'    => $data['name'],
            ':phone'   => $data['phone'],
            ':address' => $data['address'],
            ':user_id' => $userId
        ];

        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    } catch (PDOException $e) {
        error_log("User profile update failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Gets all orders for a specific user.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $userId The ID of the user whose orders to retrieve.
 * @return array An array of the user's orders.
 */
function getOrdersByUserId(PDO $pdo, int $userId): array
{
    try {
        $stmt = $pdo->prepare("
            SELECT order_id, total, status, created_at 
            FROM orders 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get orders by user ID failed: " . $e->getMessage());
        return [];
    }
}

/**
 * Searches for books by title or author. (VERSION ĐÃ SỬA LỖI)
 *
 * @param PDO $pdo The PDO connection object.
 * @param string $query The search term.
 * @return array An array of books matching the query.
 */
function searchBooks(PDO $pdo, string $query): array
{
    try {
        // ✅ SỬA LỖI: Thêm các ký tự đại diện (%) vào biến PHP, không phải trong SQL
        $searchTerm = '%' . $query . '%'; 
        
        $stmt = $pdo->prepare("
            SELECT * FROM books 
            WHERE title LIKE ? OR author LIKE ? 
            ORDER BY title ASC
        ");

        // Thực thi câu lệnh với mảng tham số
        $stmt->execute([$searchTerm, $searchTerm]);
        
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Search query failed: " . $e->getMessage());
        return [];
    }
}

/**
 * Checks if a user has purchased a specific book.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $userId The user's ID.
 * @param int $bookId The book's ID.
 * @return bool True if the user has purchased the book, false otherwise.
 */
function hasUserPurchasedBook(PDO $pdo, int $userId, int $bookId): bool
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM orders o
        JOIN order_items oi ON o.order_id = oi.order_id
        WHERE o.user_id = ? AND oi.book_id = ? AND o.status = 'Delivered'
    ");
    $stmt->execute([$userId, $bookId]);
    return (int)$stmt->fetchColumn() > 0;
}

/**
 * Gets all reviews for a specific book, including the user's name.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $bookId The ID of the book.
 * @return array An array of reviews.
 */
function getReviewsByBookId(PDO $pdo, int $bookId): array
{
    $stmt = $pdo->prepare("
        SELECT r.rating, r.comment, r.created_at, u.name as user_name
        FROM reviews r
        JOIN users u ON r.user_id = u.user_id
        WHERE r.book_id = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$bookId]);
    return $stmt->fetchAll();
}

/**
 * Adds a new review to the database.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $bookId The book's ID.
 * @param int $userId The user's ID.
 * @param int $rating The rating (1-5).
 * @param string $comment The user's comment.
 * @return bool True on success, false on failure.
 */
function addReview(PDO $pdo, int $bookId, int $userId, int $rating, string $comment): bool
{
    try {
        $stmt = $pdo->prepare("INSERT INTO reviews (book_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$bookId, $userId, $rating, $comment]);
    } catch (PDOException $e) {
        error_log("Add review failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Calculates the average rating and total review count for a book.
 *
 * @param PDO $pdo The PDO connection object.
 * @param int $bookId The ID of the book.
 * @return array An array containing 'avg_rating' and 'review_count'.
 */
function getAverageRatingByBookId(PDO $pdo, int $bookId): array
{
    $stmt = $pdo->prepare("
        SELECT 
            AVG(rating) as avg_rating, 
            COUNT(review_id) as review_count 
        FROM reviews 
        WHERE book_id = ?
    ");
    $stmt->execute([$bookId]);
    $result = $stmt->fetch();

    return [
        'avg_rating' => $result['avg_rating'] ?? 0,
        'review_count' => $result['review_count'] ?? 0
    ];
}