<?php
include 'config.php';


if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}


 $courses_sql = "SELECT COUNT(*) as count FROM courses";
 $courses_result = mysqli_query($conn, $courses_sql);
 $courses_count = mysqli_fetch_assoc($courses_result)['count'];


 $users_sql = "SELECT COUNT(*) as count FROM users WHERE role = 'user'";
 $users_result = mysqli_query($conn, $users_sql);
 $users_count = mysqli_fetch_assoc($users_result)['count'];


 $materials_sql = "SELECT COUNT(*) as count FROM materials";
 $materials_result = mysqli_query($conn, $materials_sql);
 $materials_count = mysqli_fetch_assoc($materials_result)['count'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Dashboard Admin</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['full_name']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>
        
        <nav>
            <ul>
                <li><a href="admin_dashboard.php" class="active">Dashboard</a></li>
                <li><a href="courses.php">Kelola Kursus</a></li>
                <li><a href="users.php">Kelola Pengguna</a></li>
                <li><a href="materials.php">Kelola Materi</a></li>
                <li><a href="quiz.php">Kelola Kuis</a></li>
                <li><a href="assignments.php">Kelola Tugas</a></li>
                <li><a href="discussion.php">Forum Diskusi</a></li>
            </ul>
        </nav>
        
        <main>
            <h2>Selamat datang, <?php echo $_SESSION['full_name']; ?>!</h2>
            
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Total Kursus</h3>
                    <p><?php echo $courses_count; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Pengguna</h3>
                    <p><?php echo $users_count; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Materi</h3>
                    <p><?php echo $materials_count; ?></p>
                </div>
            </div>
            
            <div class="recent-activity">
                <h3>Aktivitas Terbaru</h3>
                <ul>
                    <li>Pengguna baru mendaftar</li>
                    <li>Kursus baru ditambahkan</li>
                    <li>Materi baru diunggah</li>
                </ul>
            </div>
        </main>
    </div>
</body>
</html>