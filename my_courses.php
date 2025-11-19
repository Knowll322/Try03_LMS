<?php
include 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

 $courses_sql = "SELECT c.id, c.title, c.description, u.full_name as creator, c.created_at 
                FROM courses c 
                JOIN users u ON c.created_by = u.id 
                ORDER BY c.created_at DESC";
 $courses_result = mysqli_query($conn, $courses_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kursus Saya - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Kursus Saya</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['full_name']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>
        
        <nav>
            <ul>
                <li><a href="user_dashboard.php">Dashboard</a></li>
                <li><a href="my_courses.php" class="active">Kursus Saya</a></li>
                <li><a href="discussion.php">Forum Diskusi</a></li>
                <li><a href="profile.php">Profil Saya</a></li>
            </ul>
        </nav>
        
        <main>
            <h2>Daftar Kursus Tersedia</h2>
            
            <?php if (mysqli_num_rows($courses_result) > 0): ?>
                <div class="course-grid">
                    <?php while ($course = mysqli_fetch_assoc($courses_result)): ?>
                        <div class="course-card">
                            <h4><?php echo $course['title']; ?></h4>
                            <p class="course-meta">Pengajar: <?php echo $course['creator']; ?></p>
                            <p><?php echo substr($course['description'], 0, 100) . '...'; ?></p>
                            <div class="course-actions">
                                <a href="view_course.php?id=<?php echo $course['id']; ?>" class="btn">Lihat Detail</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>Belum ada kursus yang tersedia saat ini. Silakan periksa kembali nanti.</p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>