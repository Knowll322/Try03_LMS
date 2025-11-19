<?php
include 'config.php';


if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

 $message = '';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_material'])) {
    $course_id = sanitizeInput($_POST['course_id']);
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    
    
    $file_path = '';
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
       
        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

      
        $original_name = basename($_FILES['file']['name']);
        $original_name = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $original_name);
        $ext = pathinfo($original_name, PATHINFO_EXTENSION);
        $new_name = uniqid('mat_', true) . ($ext ? '.' . $ext : '');
        $target_file = $upload_dir . $new_name;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            
            $file_path = 'uploads/' . $new_name;
        } else {
            $message = "Unggah file gagal.";
        }
    }
    
    $sql = "INSERT INTO materials (course_id, title, content, file_path) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isss", $course_id, $title, $content, $file_path);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = "Materi berhasil ditambahkan!";
    } else {
        $message = "Terjadi kesalahan: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}


if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $material_id = (int)$_GET['delete'];

 
    $fp_sql = "SELECT file_path FROM materials WHERE id = ?";
    $fp_stmt = mysqli_prepare($conn, $fp_sql);
    mysqli_stmt_bind_param($fp_stmt, "i", $material_id);
    mysqli_stmt_execute($fp_stmt);
    mysqli_stmt_bind_result($fp_stmt, $existing_file);
    mysqli_stmt_fetch($fp_stmt);
    mysqli_stmt_close($fp_stmt);

    if (!empty($existing_file)) {
        $full_path = __DIR__ . '/' . ltrim($existing_file, '/');
        if (file_exists($full_path)) {
            @unlink($full_path);
        }
    }

    $delete_sql = "DELETE FROM materials WHERE id = ?";
    $delete_stmt = mysqli_prepare($conn, $delete_sql);
    mysqli_stmt_bind_param($delete_stmt, "i", $material_id);
    
    if (mysqli_stmt_execute($delete_stmt)) {
        $message = "Materi berhasil dihapus!";
    } else {
        $message = "Terjadi kesalahan: " . mysqli_error($conn);
    }
    mysqli_stmt_close($delete_stmt);
}


 $courses_sql = "SELECT id, title FROM courses ORDER BY title";
 $courses_result = mysqli_query($conn, $courses_sql);


 $materials_sql = "SELECT m.id, m.title, m.content, m.file_path, m.created_at, c.title as course_title 
                 FROM materials m 
                 JOIN courses c ON m.course_id = c.id 
                 ORDER BY m.created_at DESC";
 $materials_result = mysqli_query($conn, $materials_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Materi - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Kelola Materi</h1>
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
                <li><a href="materials.php" class="active">Kelola Materi</a></li>
                <li><a href="quiz.php">Kelola Kuis</a></li>
                <li><a href="discussion.php">Forum Diskusi</a></li>
            </ul>
        </nav>
        
        <main>
            <?php if (!empty($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2>Tambah Materi Baru</h2>
                <form action="materials.php" method="post" enctype="multipart/form-data">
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
                        <label for="title">Judul Materi</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="content">Konten</label>
                        <textarea id="content" name="content" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="file">File (Opsional)</label>
                        <input type="file" id="file" name="file">
                    </div>
                    <button type="submit" name="add_material" class="btn">Tambah Materi</button>
                </form>
            </div>
            
            <div class="table-container">
                <h2>Daftar Materi</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Kursus</th>
                            <th>Konten</th>
                            <th>File</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($materials_result) > 0): ?>
                            <?php while ($material = mysqli_fetch_assoc($materials_result)): ?>
                                <tr>
                                    <td><?php echo $material['id']; ?></td>
                                    <td><?php echo $material['title']; ?></td>
                                    <td><?php echo $material['course_title']; ?></td>
                                    <td><?php echo substr($material['content'], 0, 50) . '...'; ?></td>
                                    <td>
                                        <?php if (!empty($material['file_path'])): ?>
                                            <a href="<?php echo $material['file_path']; ?>" target="_blank">Lihat File</a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($material['created_at'])); ?></td>
                                    <td>
                                        <a href="edit_material.php?id=<?php echo $material['id']; ?>" class="btn-edit">Edit</a>
                                        <a href="materials.php?delete=<?php echo $material['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">Belum ada materi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>