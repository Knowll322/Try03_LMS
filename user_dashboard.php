<?php
include 'config.php';


if (!isLoggedIn()) {
    redirect('login.php');
}

 $courses_sql = "SELECT c.id, c.title, c.description FROM courses c";
 $courses_result = mysqli_query($conn, $courses_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Dashboard Pengguna</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['full_name']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>
        
        <nav>
            <ul>
                <li><a href="user_dashboard.php" class="active">Dashboard</a></li>
                <li><a href="my_courses.php">Kursus Saya</a></li>
                <li><a href="discussion.php">Forum Diskusi</a></li>
                <li><a href="profile.php">Profil Saya</a></li>
            </ul>
        </nav>
        
        <main>
            <h2>Selamat datang, <?php echo $_SESSION['full_name']; ?>!</h2>
            
            <div class="courses-container">
                <h3>Kursus Tersedia</h3>
                <?php if (mysqli_num_rows($courses_result) > 0): ?>
                    <div class="course-grid">
                        <?php while ($course = mysqli_fetch_assoc($courses_result)): ?>
                            <div class="course-card">
                                <h4><?php echo $course['title']; ?></h4>
                                <p><?php echo substr($course['description'], 0, 100) . '...'; ?></p>
                                <a href="view_course.php?id=<?php echo $course['id']; ?>" class="btn">Lihat Detail</a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p>Belum ada kursus tersedia.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>