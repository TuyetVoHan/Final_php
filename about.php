<?php
// file: about.php (Giao diện mới)
require_once 'includes/header.php';
?>

<div class="container">
    <div class="about-page-wrapper">
        <div class="about-header">
            <h1>About This Project</h1>
            <p>An Online Bookstore built for the Web Programming course.</p>
        </div>

        <div class="about-grid">
            <div class="about-card">
                <h2>Project Topic</h2>
                <p>Develop a dynamic Online Bookstore application using PHP, MySQL, HTML, CSS, and JavaScript.</p>
                
                <h3>Technologies Used</h3>
                <div class="tech-tags">
                    <span>PHP</span>
                    <span>MySQL</span>
                    <span>HTML</span>
                    <span>CSS</span>
                    <span>JavaScript</span>
                </div>
            </div>

            <div class="about-card student-card">
                <h2>Student Information</h2>
                <ul class="student-info-list">
                    <li><strong>Student Name:</strong> Hoang Quoc Cuong</li>
                    <li><strong>Student ID:</strong> 20221216</li>
                    <li><strong>Email:</strong> 20221216@eaut.edu.vn</li>
                    <li><strong>Subject:</strong> Web Programming (PHP)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>