</main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const adminToggle = document.querySelector('.admin-menu-toggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    
    if (adminToggle) {
        adminToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('active');
        });
    }
});
</script>

</body>
</html>