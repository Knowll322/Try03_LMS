<?php
include 'config.php';


if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}


if (!isset($_GET['assignment_id']) || !is_numeric($_GET['assignment_id'])) {
    redirect('assignments.php');
}

$assignment_id = $_GET['assignment_id'];


$assignment_sql = "SELECT id, title, deadline FROM assignments WHERE id = ?";
$assignment_stmt = mysqli_prepare($conn, $assignment_sql);
mysqli_stmt_bind_param($assignment_stmt, "i", $assignment_id);
mysqli_stmt_execute($assignment_stmt);
$assignment_result = mysqli_stmt_get_result($assignment_stmt);

if (mysqli_num_rows($assignment_result) == 0) {
    redirect('assignments.php');
}

$assignment = mysqli_fetch_assoc($assignment_result);
mysqli_stmt_close($assignment_stmt);


$submissions_sql = "SELECT s.id, s.file_path, s.submitted_at, u.full_name, u.username 
                   FROM submissions s 
                   JOIN users u ON s.user_id = u.id 
                   WHERE s.assignment_id = ? 
                   ORDER BY s.submitted_at DESC";
$submissions_stmt = mysqli_prepare($conn, $submissions_sql);
mysqli_stmt_bind_param($submissions_stmt, "i", $assignment_id);
mysqli_stmt_execute($submissions_stmt);
$submissions_result = mysqli_stmt_get_result($submissions_stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Pengumpulan - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Lihat Pengumpulan Tugas</h1>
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
            <div class="submissions-container">
                <h2><?php echo htmlspecialchars($assignment['title']); ?></h2>
                <p class="assignment-meta">Batas Waktu: <?php echo date('d/m/Y H:i', strtotime($assignment['deadline'])); ?></p>
                
                <div class="table-container">
                    <h3>Daftar Pengumpulan</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Username</th>
                                <th>Waktu Pengumpulan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($submissions_result) > 0): ?>
                                <?php while ($submission = mysqli_fetch_assoc($submissions_result)): ?>
                                    <?php 
                                        $is_late = strtotime($submission['submitted_at']) > strtotime($assignment['deadline']);
                                        $status = $is_late ? '⚠ Terlambat' : '✓ Tepat Waktu';
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($submission['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($submission['username']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($submission['submitted_at'])); ?></td>
                                        <td><?php echo $status; ?></td>
                                        <td>
                                            <a href="<?php echo htmlspecialchars($submission['file_path']); ?>" class="btn" download>Unduh</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">Belum ada pengumpulan</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="submission-actions">
                    <a href="assignments.php" class="btn">Kembali ke Daftar Tugas</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
