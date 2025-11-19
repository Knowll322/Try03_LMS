<?php
include 'config.php';


if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

 $message = '';


if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $user_id_to_delete = $_GET['delete'];
    
    
    if ($user_id_to_delete == $_SESSION['user_id']) {
        $message = "Anda tidak dapat menghapus akun Anda sendiri!";
    } else {
        $delete_sql = "DELETE FROM users WHERE id = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_sql);
        mysqli_stmt_bind_param($delete_stmt, "i", $user_id_to_delete);
        
        if (mysqli_stmt_execute($delete_stmt)) {
            $message = "Pengguna berhasil dihapus!";
        } else {
            $message = "Terjadi kesalahan: " . mysqli_error($conn);
        }
    }
}


 $users_sql = "SELECT id, username, full_name, email, role, created_at FROM users ORDER BY created_at DESC";
 $users_result = mysqli_query($conn, $users_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Kelola Pengguna</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['full_name']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>
        
        <nav>
            <ul>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="courses.php">Kelola Kursus</a></li>
                <li><a href="users.php" class="active">Kelola Pengguna</a></li>
                <li><a href="materials.php">Kelola Materi</a></li>
                <li><a href="quiz.php">Kelola Kuis</a></li>
                <li><a href="discussion.php">Forum Diskusi</a></li>
            </ul>
        </nav>
        
        <main>
            <?php if (!empty($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="info-box">
                <p>Untuk menambah pengguna baru, mereka dapat mendaftar melalui halaman <a href="register.php">Registrasi</a>.</p>
            </div>
            
            <div class="table-container">
                <h2>Daftar Pengguna</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($users_result) > 0): ?>
                            <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo $user['username']; ?></td>
                                    <td><?php echo $user['full_name']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><?php echo ucfirst($user['role']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <a href="users.php?delete=<?php echo $user['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">Hapus</a>
                                        <?php else: ?>
                                            <span style="color: #888;">Anda</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">Belum ada pengguna terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>