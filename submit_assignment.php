<?php
include 'config.php';


if (!isLoggedIn()) {
    redirect('login.php');
}


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('user_dashboard.php');
}

$assignment_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$message = '';


$assignment_sql = "SELECT a.id, a.title, a.description, a.deadline, c.id as course_id, c.title as course_title 
                  FROM assignments a 
                  JOIN courses c ON a.course_id = c.id 
                  WHERE a.id = ?";
$assignment_stmt = mysqli_prepare($conn, $assignment_sql);
mysqli_stmt_bind_param($assignment_stmt, "i", $assignment_id);
mysqli_stmt_execute($assignment_stmt);
$assignment_result = mysqli_stmt_get_result($assignment_stmt);

if (mysqli_num_rows($assignment_result) == 0) {
    redirect('user_dashboard.php');
}

$assignment = mysqli_fetch_assoc($assignment_result);
mysqli_stmt_close($assignment_stmt);


$check_sql = "SELECT id, file_path FROM submissions WHERE assignment_id = ? AND user_id = ?";
$check_stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($check_stmt, "ii", $assignment_id, $user_id);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);
$existing_submission = mysqli_fetch_assoc($check_result);
mysqli_stmt_close($check_stmt);


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_assignment'])) {
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
      
        $upload_dir = __DIR__ . '/submissions/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

       
        $original_name = basename($_FILES['file']['name']);
        $original_name = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $original_name);
        $ext = pathinfo($original_name, PATHINFO_EXTENSION);
        $new_name = 'submit_' . $user_id . '_' . time() . ($ext ? '.' . $ext : '');
        $target_file = $upload_dir . $new_name;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            $file_path = 'submissions/' . $new_name;
            
          
            if (!empty($existing_submission['file_path'])) {
                $old_file = __DIR__ . '/' . ltrim($existing_submission['file_path'], '/');
                if (file_exists($old_file)) {
                    @unlink($old_file);
                }
            }
            
            if (!empty($existing_submission)) {
                
                $sql = "UPDATE submissions SET file_path = ?, submitted_at = NOW() WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "si", $file_path, $existing_submission['id']);
            } else {
               
                $sql = "INSERT INTO submissions (assignment_id, user_id, file_path) VALUES (?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "iis", $assignment_id, $user_id, $file_path);
            }
            
            if (mysqli_stmt_execute($stmt)) {
                $message = "Tugas berhasil dikumpulkan!";
                
                header("refresh:2;url=submit_assignment.php?id=$assignment_id");
            } else {
                $message = "Terjadi kesalahan: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            $message = "Unggah file gagal.";
        }
    } else {
        $message = "Silakan pilih file untuk diunggah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kumpul Tugas - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Kumpul Tugas</h1>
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
            <?php if (!empty($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="assignment-container">
                <h2><?php echo htmlspecialchars($assignment['title']); ?></h2>
                <p class="assignment-meta">
                    Kursus: <a href="view_course.php?id=<?php echo $assignment['course_id']; ?>"><?php echo htmlspecialchars($assignment['course_title']); ?></a> | 
                    Batas Waktu: <?php echo date('d/m/Y H:i', strtotime($assignment['deadline'])); ?>
                </p>
                
                <div class="assignment-description">
                    <h3>Deskripsi</h3>
                    <p><?php echo nl2br(htmlspecialchars($assignment['description'])); ?></p>
                </div>
                
                <div class="form-container">
                    <h3>Upload Tugas Anda</h3>
                    <form action="submit_assignment.php?id=<?php echo $assignment_id; ?>" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="file">Pilih File</label>
                            <input type="file" id="file" name="file" required>
                        </div>
                        <button type="submit" name="submit_assignment" class="btn">Kumpulkan Tugas</button>
                    </form>
                </div>
                
                <?php if (!empty($existing_submission)): ?>
                    <div class="submission-status">
                        <h3>Status Pengumpulan</h3>
                        <p>✓ Anda sudah mengumpulkan tugas ini.</p>
                        <a href="<?php echo htmlspecialchars($existing_submission['file_path']); ?>" class="btn" download>Unduh File Anda</a>
                    </div>
                <?php endif; ?>
                
                <div class="assignment-actions">
                    <a href="view_course.php?id=<?php echo $assignment['course_id']; ?>" class="btn">Kembali ke Kursus</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
