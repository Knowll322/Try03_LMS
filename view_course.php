<?php
include 'config.php';


if (!isLoggedIn()) {
    redirect('login.php');
}


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('user_dashboard.php');
}

 $course_id = $_GET['id'];


 $course_sql = "SELECT c.id, c.title, c.description, u.full_name as creator, c.created_at 
              FROM courses c 
              JOIN users u ON c.created_by = u.id 
              WHERE c.id = ?";
 $course_stmt = mysqli_prepare($conn, $course_sql);
mysqli_stmt_bind_param($course_stmt, "i", $course_id);
mysqli_stmt_execute($course_stmt);
 $course_result = mysqli_stmt_get_result($course_stmt);

if (mysqli_num_rows($course_result) == 0) {
    redirect('user_dashboard.php');
}

 $course = mysqli_fetch_assoc($course_result);


 $materials_sql = "SELECT id, title, content, created_at FROM materials WHERE course_id = ? ORDER BY created_at DESC";
 $materials_stmt = mysqli_prepare($conn, $materials_sql);
mysqli_stmt_bind_param($materials_stmt, "i", $course_id);
mysqli_stmt_execute($materials_stmt);
 $materials_result = mysqli_stmt_get_result($materials_stmt);


 $quizzes_sql = "SELECT id, title, created_at FROM quizzes WHERE course_id = ? ORDER BY created_at DESC";
 $quizzes_stmt = mysqli_prepare($conn, $quizzes_sql);
mysqli_stmt_bind_param($quizzes_stmt, "i", $course_id);
mysqli_stmt_execute($quizzes_stmt);
 $quizzes_result = mysqli_stmt_get_result($quizzes_stmt);


 $assignments_result = null;
 $assignments_sql = "SELECT id, title, deadline FROM assignments WHERE course_id = ? ORDER BY deadline DESC";
 $assignments_stmt = mysqli_prepare($conn, $assignments_sql);
 if ($assignments_stmt) {
     mysqli_stmt_bind_param($assignments_stmt, "i", $course_id);
     mysqli_stmt_execute($assignments_stmt);
     $assignments_result = mysqli_stmt_get_result($assignments_stmt);
     mysqli_stmt_close($assignments_stmt);
 }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kursus - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Detail Kursus</h1>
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
            <div class="course-detail">
                <h2><?php echo $course['title']; ?></h2>
                <p class="course-meta">Dibuat oleh: <?php echo $course['creator']; ?> | Tanggal: <?php echo date('d/m/Y', strtotime($course['created_at'])); ?></p>
                <div class="course-description">
                    <h3>Deskripsi</h3>
                    <p><?php echo $course['description']; ?></p>
                </div>
                
                <div class="course-materials">
                    <h3>Materi</h3>
                    <?php if (mysqli_num_rows($materials_result) > 0): ?>
                        <ul class="materials-list">
                            <?php while ($material = mysqli_fetch_assoc($materials_result)): ?>
                                <li>
                                    <h4><?php echo $material['title']; ?></h4>
                                    <p><?php echo substr($material['content'], 0, 100) . '...'; ?></p>
                                    <a href="view_material.php?id=<?php echo $material['id']; ?>" class="btn">Lihat Materi</a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p>Belum ada materi untuk kursus ini.</p>
                    <?php endif; ?>
                </div>
                
                <?php if ($assignments_result && mysqli_num_rows($assignments_result) > 0): ?>
                    <div class="course-assignments">
                        <h3>Tugas</h3>
                        <ul class="assignments-list">
                            <?php while ($assignment = mysqli_fetch_assoc($assignments_result)): ?>
                                <li>
                                    <h4><?php echo $assignment['title']; ?></h4>
                                    <p>Batas Waktu: <?php echo date('d/m/Y H:i', strtotime($assignment['deadline'])); ?></p>
                                    <a href="submit_assignment.php?id=<?php echo $assignment['id']; ?>" class="btn">Kumpulkan Tugas</a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <div class="course-quizzes">
                    <h3>Kuis</h3>
                    <?php if (mysqli_num_rows($quizzes_result) > 0): ?>
                        <ul class="quizzes-list">
                            <?php while ($quiz = mysqli_fetch_assoc($quizzes_result)): ?>
                                <li>
                                    <h4><?php echo $quiz['title']; ?></h4>
                                    <p>Tanggal: <?php echo date('d/m/Y', strtotime($quiz['created_at'])); ?></p>
                                    <a href="take_quiz.php?id=<?php echo $quiz['id']; ?>" class="btn">Kerjakan Kuis</a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p>Belum ada kuis untuk kursus ini.</p>
                    <?php endif; ?>
                </div>
                
                <div class="course-discussion">
                    <h3>Forum Diskusi</h3>
                    <a href="discussion.php?course=<?php echo $course_id; ?>" class="btn">Buka Forum Diskusi</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>