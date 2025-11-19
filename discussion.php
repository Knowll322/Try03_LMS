<?php
include 'config.php';


if (!isLoggedIn()) {
    redirect('login.php');
}

 $message = '';
 $course_id = isset($_GET['course']) ? $_GET['course'] : '';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_message'])) {
    $course_id = sanitizeInput($_POST['course_id']);
    $user_id = $_SESSION['user_id'];
    $message_text = sanitizeInput($_POST['message']);
    
    $sql = "INSERT INTO discussions (course_id, user_id, message) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iis", $course_id, $user_id, $message_text);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = "Pesan berhasil ditambahkan!";
    } else {
        $message = "Terjadi kesalahan: " . mysqli_error($conn);
    }
}

 $courses_sql = "SELECT id, title FROM courses ORDER BY title";
 $courses_result = mysqli_query($conn, $courses_sql);


if ($course_id) {
    $discussions_sql = "SELECT d.id, d.message, d.created_at, u.full_name, u.role 
                       FROM discussions d 
                       JOIN users u ON d.user_id = u.id 
                       WHERE d.course_id = ? 
                       ORDER BY d.created_at DESC";
    $discussions_stmt = mysqli_prepare($conn, $discussions_sql);
    mysqli_stmt_bind_param($discussions_stmt, "i", $course_id);
    mysqli_stmt_execute($discussions_stmt);
    $discussions_result = mysqli_stmt_get_result($discussions_stmt);
    
    
    $course_sql = "SELECT title FROM courses WHERE id = ?";
    $course_stmt = mysqli_prepare($conn, $course_sql);
    mysqli_stmt_bind_param($course_stmt, "i", $course_id);
    mysqli_stmt_execute($course_stmt);
    $course_result = mysqli_stmt_get_result($course_stmt);
    $course_name = mysqli_fetch_assoc($course_result)['title'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Diskusi - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Forum Diskusi</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['full_name']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>
        
        <nav>
            <ul>
                <?php if (isAdmin()): ?>
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="courses.php">Kelola Kursus</a></li>
                    <li><a href="users.php">Kelola Pengguna</a></li>
                    <li><a href="materials.php">Kelola Materi</a></li>
                    <li><a href="quiz.php">Kelola Kuis</a></li>
                <?php else: ?>
                    <li><a href="user_dashboard.php">Dashboard</a></li>
                    <li><a href="my_courses.php">Kursus Saya</a></li>
                    <li><a href="profile.php">Profil Saya</a></li>
                <?php endif; ?>
                <li><a href="discussion.php" class="active">Forum Diskusi</a></li>
            </ul>
        </nav>
        
        <main>
            <?php if (!empty($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="discussion-filter">
                <h2>Pilih Kursus</h2>
                <form action="discussion.php" method="get">
                    <select name="course" id="course" onchange="this.form.submit()">
                        <option value="">Pilih Kursus</option>
                        <?php while ($course = mysqli_fetch_assoc($courses_result)): ?>
                            <option value="<?php echo $course['id']; ?>" <?php echo ($course_id == $course['id']) ? 'selected' : ''; ?>>
                                <?php echo $course['title']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </form>
            </div>
            
            <?php if ($course_id): ?>
                <div class="discussion-container">
                    <h2>Forum Diskusi: <?php echo $course_name; ?></h2>
                    
                    <div class="add-message">
                        <h3>Tambah Pesan</h3>
                        <form action="discussion.php?course=<?php echo $course_id; ?>" method="post">
                            <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                            <div class="form-group">
                                <textarea name="message" rows="4" required></textarea>
                            </div>
                            <button type="submit" name="add_message" class="btn">Kirim Pesan</button>
                        </form>
                    </div>
                    
                    <div class="discussion-list">
                        <h3>Daftar Diskusi</h3>
                        <?php if (isset($discussions_result) && mysqli_num_rows($discussions_result) > 0): ?>
                            <?php while ($discussion = mysqli_fetch_assoc($discussions_result)): ?>
                                <div class="discussion-item">
                                    <div class="discussion-header">
                                        <span class="user-name"><?php echo $discussion['full_name']; ?></span>
                                        <span class="user-role"><?php echo $discussion['role']; ?></span>
                                        <span class="discussion-date"><?php echo date('d/m/Y H:i', strtotime($discussion['created_at'])); ?></span>
                                    </div>
                                    <div class="discussion-message">
                                        <?php echo $discussion['message']; ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p>Belum ada diskusi untuk kursus ini.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>