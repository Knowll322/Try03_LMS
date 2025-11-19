<?php
include 'config.php';


if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

 $message = '';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_course'])) {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $created_by = $_SESSION['user_id'];
    
    $sql = "INSERT INTO courses (title, description, created_by) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $title, $description, $created_by);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = "Kursus berhasil ditambahkan!";
    } else {
        $message = "Terjadi kesalahan: " . mysqli_error($conn);
    }
}


if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $course_id = $_GET['delete'];
    
    mysqli_query($conn, "DELETE FROM materials WHERE course_id = $course_id");
    mysqli_query($conn, "DELETE FROM quizzes WHERE course_id = $course_id");
    
    
    $delete_sql = "DELETE FROM courses WHERE id = ?";
    $delete_stmt = mysqli_prepare($conn, $delete_sql);
    mysqli_stmt_bind_param($delete_stmt, "i", $course_id);
    
    if (mysqli_stmt_execute($delete_stmt)) {
        $message = "Kursus berhasil dihapus!";
    } else {
        $message = "Terjadi kesalahan: " . mysqli_error($conn);
    }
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
    <title>Kelola Kursus - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Kelola Kursus</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['full_name']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>
        
        <nav>
            <ul>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="courses.php" class="active">Kelola Kursus</a></li>
                <li><a href="users.php">Kelola Pengguna</a></li>
                <li><a href="materials.php">Kelola Materi</a></li>
                <li><a href="quiz.php">Kelola Kuis</a></li>
                <li><a href="discussion.php">Forum Diskusi</a></li>
            </ul>
        </nav>
        
        <main>
            <?php if (!empty($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2>Tambah Kursus Baru</h2>
                <form action="courses.php" method="post">
                    <div class="form-group">
                        <label for="title">Judul Kursus</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" required></textarea>
                    </div>
                    <button type="submit" name="add_course" class="btn">Tambah Kursus</button>
                </form>
            </div>
            
            <div class="table-container">
                <h2>Daftar Kursus</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Pembuat</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($courses_result) > 0): ?>
                            <?php while ($course = mysqli_fetch_assoc($courses_result)): ?>
                                <tr>
                                    <td><?php echo $course['id']; ?></td>
                                    <td><?php echo $course['title']; ?></td>
                                    <td><?php echo substr($course['description'], 0, 50) . '...'; ?></td>
                                    <td><?php echo $course['creator']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($course['created_at'])); ?></td>
                                    <td>
                                        <a href="courses.php?delete=<?php echo $course['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus kursus ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">Belum ada kursus</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>