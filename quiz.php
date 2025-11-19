<?php
include 'config.php';


if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

 $message = '';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_quiz'])) {
    $course_id = sanitizeInput($_POST['course_id']);
    $title = sanitizeInput($_POST['title']);
    
   
    $questions = array();
    for ($i = 1; $i <= 5; $i++) {
        if (isset($_POST["question_$i"]) && !empty($_POST["question_$i"])) {
            $question = array(
                'question' => sanitizeInput($_POST["question_$i"]),
                'options' => array(
                    sanitizeInput($_POST["option_{$i}_1"]),
                    sanitizeInput($_POST["option_{$i}_2"]),
                    sanitizeInput($_POST["option_{$i}_3"]),
                    sanitizeInput($_POST["option_{$i}_4"])
                ),
                'correct' => sanitizeInput($_POST["correct_$i"])
            );
            $questions[] = $question;
        }
    }
    
    $questions_json = json_encode($questions);
    
    $sql = "INSERT INTO quizzes (course_id, title, questions) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iss", $course_id, $title, $questions_json);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = "Kuis berhasil ditambahkan!";
    } else {
        $message = "Terjadi kesalahan: " . mysqli_error($conn);
    }
}


if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $quiz_id = $_GET['delete'];
    
    $delete_sql = "DELETE FROM quizzes WHERE id = ?";
    $delete_stmt = mysqli_prepare($conn, $delete_sql);
    mysqli_stmt_bind_param($delete_stmt, "i", $quiz_id);
    
    if (mysqli_stmt_execute($delete_stmt)) {
        $message = "Kuis berhasil dihapus!";
    } else {
        $message = "Terjadi kesalahan: " . mysqli_error($conn);
    }
}


 $courses_sql = "SELECT id, title FROM courses ORDER BY title";
 $courses_result = mysqli_query($conn, $courses_sql);


 $quizzes_sql = "SELECT q.id, q.title, q.created_at, c.title as course_title 
               FROM quizzes q 
               JOIN courses c ON q.course_id = c.id 
               ORDER BY q.created_at DESC";
 $quizzes_result = mysqli_query($conn, $quizzes_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kuis - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Kelola Kuis</h1>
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
                <li><a href="quiz.php" class="active">Kelola Kuis</a></li>
                <li><a href="discussion.php">Forum Diskusi</a></li>
            </ul>
        </nav>
        
        <main>
            <?php if (!empty($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2>Tambah Kuis Baru</h2>
                <form action="quiz.php" method="post">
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
                        <label for="title">Judul Kuis</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    
                    <div class="quiz-questions">
                        <h3>Pertanyaan</h3>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <div class="question-block">
                                <h4>Pertanyaan <?php echo $i; ?></h4>
                                <div class="form-group">
                                    <label for="question_<?php echo $i; ?>">Pertanyaan</label>
                                    <input type="text" id="question_<?php echo $i; ?>" name="question_<?php echo $i; ?>">
                                </div>
                                <div class="form-group">
                                    <label>Pilihan Jawaban</label>
                                    <div class="options">
                                        <input type="text" name="option_<?php echo $i; ?>_1" placeholder="Pilihan A">
                                        <input type="text" name="option_<?php echo $i; ?>_2" placeholder="Pilihan B">
                                        <input type="text" name="option_<?php echo $i; ?>_3" placeholder="Pilihan C">
                                        <input type="text" name="option_<?php echo $i; ?>_4" placeholder="Pilihan D">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="correct_<?php echo $i; ?>">Jawaban Benar (A/B/C/D)</label>
                                    <input type="text" id="correct_<?php echo $i; ?>" name="correct_<?php echo $i; ?>" maxlength="1">
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                    
                    <button type="submit" name="add_quiz" class="btn">Tambah Kuis</button>
                </form>
            </div>
            
            <div class="table-container">
                <h2>Daftar Kuis</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Kursus</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($quizzes_result) > 0): ?>
                            <?php while ($quiz = mysqli_fetch_assoc($quizzes_result)): ?>
                                <tr>
                                    <td><?php echo $quiz['id']; ?></td>
                                    <td><?php echo $quiz['title']; ?></td>
                                    <td><?php echo $quiz['course_title']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($quiz['created_at'])); ?></td>
                                    <td>
                                        <a href="edit_quiz.php?id=<?php echo $quiz['id']; ?>" class="btn-edit">Edit</a>
                                        <a href="quiz.php?delete=<?php echo $quiz['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus kuis ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">Belum ada kuis</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>