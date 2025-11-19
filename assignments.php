<?php
include 'config.php';


if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$message = '';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_assignment'])) {
    $course_id = sanitizeInput($_POST['course_id']);
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $deadline = sanitizeInput($_POST['deadline']);
    
    $sql = "INSERT INTO assignments (course_id, title, description, deadline) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isss", $course_id, $title, $description, $deadline);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = "Tugas berhasil ditambahkan!";
    } else {
        $message = "Terjadi kesalahan: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}


if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $assignment_id = (int)$_GET['delete'];
    
   
    $del_subs_sql = "DELETE FROM submissions WHERE assignment_id = ?";
    $del_subs_stmt = mysqli_prepare($conn, $del_subs_sql);
    mysqli_stmt_bind_param($del_subs_stmt, "i", $assignment_id);
    mysqli_stmt_execute($del_subs_stmt);
    mysqli_stmt_close($del_subs_stmt);
    
   
    $delete_sql = "DELETE FROM assignments WHERE id = ?";
    $delete_stmt = mysqli_prepare($conn, $delete_sql);
    mysqli_stmt_bind_param($delete_stmt, "i", $assignment_id);
    
    if (mysqli_stmt_execute($delete_stmt)) {
        $message = "Tugas berhasil dihapus!";
    } else {
        $message = "Terjadi kesalahan: " . mysqli_error($conn);
    }
    mysqli_stmt_close($delete_stmt);
}


$courses_sql = "SELECT id, title FROM courses ORDER BY title";
$courses_result = mysqli_query($conn, $courses_sql);


$assignments_sql = "SELECT a.id, a.title, a.description, a.deadline, a.created_at, c.title as course_title 
                   FROM assignments a 
                   JOIN courses c ON a.course_id = c.id 
                   ORDER BY a.created_at DESC";
$assignments_result = mysqli_query($conn, $assignments_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tugas - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Kelola Tugas</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['full_name']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>
        
        <nav>
            <ul>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="courses.php">Kelola Kursus</a></li>
                <li><a href="users.php">Kelola Pengguna</a></li>
                <li><a href="materials.php">Kelola Materi</a></li>
                <li><a href="quiz.php">Kelola Kuis</a></li>
                <li><a href="assignments.php" class="active">Kelola Tugas</a></li>
                <li><a href="discussion.php">Forum Diskusi</a></li>
            </ul>
        </nav>
        
        <main>
            <?php if (!empty($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2>Tambah Tugas Baru</h2>
                <form action="assignments.php" method="post">
                    <div class="form-group">
                        <label for="course_id">Kursus</label>
                        <select id="course_id" name="course_id" required>
                            <option value="">Pilih Kursus</option>
                            <?php while ($course = mysqli_fetch_assoc($courses_result)): ?>
                                <option value="<?php echo $course['id']; ?>"><?php echo $course['title']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="title">Judul Tugas</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="deadline">Batas Waktu</label>
                        <input type="datetime-local" id="deadline" name="deadline" required>
                    </div>
                    <button type="submit" name="add_assignment" class="btn">Tambah Tugas</button>
                </form>
            </div>
            
            <div class="table-container">
                <h2>Daftar Tugas</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Kursus</th>
                            <th>Batas Waktu</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($assignments_result) > 0): ?>
                            <?php while ($assignment = mysqli_fetch_assoc($assignments_result)): ?>
                                <tr>
                                    <td><?php echo $assignment['id']; ?></td>
                                    <td><?php echo $assignment['title']; ?></td>
                                    <td><?php echo $assignment['course_title']; ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($assignment['deadline'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($assignment['created_at'])); ?></td>
                                    <td>
                                        <a href="view_submissions.php?assignment_id=<?php echo $assignment['id']; ?>" class="btn-edit">Lihat Pengumpulan</a>
                                        <a href="assignments.php?delete=<?php echo $assignment['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">Belum ada tugas</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
