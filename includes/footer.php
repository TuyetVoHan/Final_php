
</main> <footer>
    <div class="footer-content">
        <p>&copy; <?php echo date("Y"); ?> Online Bookstore. All rights reserved.</p>
        <p>A product for learning purposes.</p>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tìm tất cả các phần tử thông báo
    const flashMessages = document.querySelectorAll('.success-message, .error-message');

    flashMessages.forEach(function(message) {
        // Đặt hẹn giờ để thêm class fade-out sau 3 giây
        setTimeout(() => {
            message.classList.add('fade-out');
        }, 3000);

        // Xóa hẳn phần tử khỏi DOM sau khi hiệu ứng kết thúc
        setTimeout(() => {
            message.remove();
        }, 3500); // 3000ms chờ + 500ms hiệu ứng
    });
});
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navContent = document.querySelector('.nav-content');

    hamburger.addEventListener('click', function() {
        navContent.classList.toggle('active');
    });
});
</script>

</body>
</html>