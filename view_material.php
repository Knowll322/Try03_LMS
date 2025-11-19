<?php
include 'config.php';


if (!isLoggedIn()) {
    redirect('login.php');
}


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('user_dashboard.php');
}

$material_id = $_GET['id'];


$material_sql = "SELECT m.id, m.title, m.content, m.file_path, m.created_at, c.id as course_id, c.title as course_title 
                FROM materials m 
                JOIN courses c ON m.course_id = c.id 
                WHERE m.id = ?";
$material_stmt = mysqli_prepare($conn, $material_sql);
mysqli_stmt_bind_param($material_stmt, "i", $material_id);
mysqli_stmt_execute($material_stmt);
$material_result = mysqli_stmt_get_result($material_stmt);

if (mysqli_num_rows($material_result) == 0) {
    redirect('user_dashboard.php');
}

$material = mysqli_fetch_assoc($material_result);
mysqli_stmt_close($material_stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Materi - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Lihat Materi</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['full_name']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>
        
        <nav>
            <ul>
                <li><a href="user_dashboard.php">Dashboard</a></li>
                <li><a href="my_courses.php">Kursus Saya</a></li>
                <li><a href="discussion.php">Forum Diskusi</a></li>
                <li><a href="profile.php">Profil Saya</a></li>
            </ul>
        </nav>
        
        <main>
            <div class="material-detail">
                <h2><?php echo htmlspecialchars($material['title']); ?></h2>
                <p class="material-meta">
                    Kursus: <a href="view_course.php?id=<?php echo $material['course_id']; ?>"><?php echo htmlspecialchars($material['course_title']); ?></a> | 
                    Tanggal: <?php echo date('d/m/Y H:i', strtotime($material['created_at'])); ?>
                </p>
                
                <div class="material-content">
                    <h3>Konten</h3>
                    <p><?php echo nl2br(htmlspecialchars($material['content'])); ?></p>
                </div>
                
                <?php if (!empty($material['file_path'])): ?>
                    <div class="material-file">
                        <h3>File Materi</h3>
                        <a href="<?php echo htmlspecialchars($material['file_path']); ?>" class="btn" download>
                            Unduh File
                        </a>
                    </div>
                <?php endif; ?>
                
                <div class="material-actions">
                    <a href="view_course.php?id=<?php echo $material['course_id']; ?>" class="btn">Kembali ke Kursus</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
