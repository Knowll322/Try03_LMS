<?php
include 'config.php';


if (!isLoggedIn()) {
    redirect('login.php');
}


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('user_dashboard.php');
}

 $quiz_id = $_GET['id'];


 $quiz_sql = "SELECT q.id, q.title, q.questions, c.title as course_title 
            FROM quizzes q 
            JOIN courses c ON q.course_id = c.id 
            WHERE q.id = ?";
 $quiz_stmt = mysqli_prepare($conn, $quiz_sql);
mysqli_stmt_bind_param($quiz_stmt, "i", $quiz_id);
mysqli_stmt_execute($quiz_stmt);
 $quiz_result = mysqli_stmt_get_result($quiz_stmt);

if (mysqli_num_rows($quiz_result) == 0) {
    redirect('user_dashboard.php');
}

 $quiz = mysqli_fetch_assoc($quiz_result);
 $questions = json_decode($quiz['questions'], true);

 $message = '';
 $score = 0;


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_quiz'])) {
    $correct_answers = 0;
    $total_questions = count($questions);
    
    foreach ($questions as $index => $question) {
        $question_num = $index + 1;
        $user_answer = isset($_POST["answer_$question_num"]) ? $_POST["answer_$question_num"] : '';
        
        if ($user_answer === $question['correct']) {
            $correct_answers++;
        }
    }
    
    $score = round(($correct_answers / $total_questions) * 100);
    $message = "Skor Anda: $score% ($correct_answers dari $total_questions jawaban benar)";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kerjakan Kuis - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Kerjakan Kuis</h1>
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
            <div class="quiz-container">
                <h2><?php echo $quiz['title']; ?></h2>
                <p class="quiz-meta">Kursus: <?php echo $quiz['course_title']; ?></p>
                
                <?php if ($message): ?>
                    <div class="message"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <?php if (!$message): ?>
                    <form action="take_quiz.php?id=<?php echo $quiz_id; ?>" method="post">
                        <?php foreach ($questions as $index => $question): ?>
                            <div class="question-block">
                                <h3>Pertanyaan <?php echo $index + 1; ?></h3>
                                <p><?php echo $question['question']; ?></p>
                                <div class="options">
                                    <?php foreach ($question['options'] as $option_index => $option): ?>
                                        <div class="option">
                                            <input type="radio" id="answer_<?php echo $index + 1; ?>_<?php echo chr(65 + $option_index); ?>" 
                                                   name="answer_<?php echo $index + 1; ?>" 
                                                   value="<?php echo chr(65 + $option_index); ?>">
                                            <label for="answer_<?php echo $index + 1; ?>_<?php echo chr(65 + $option_index); ?>">
                                                <?php echo chr(65 + $option_index); ?>. <?php echo $option; ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <button type="submit" name="submit_quiz" class="btn">Kirim Jawaban</button>
                    </form>
                <?php endif; ?>
                
                <div class="quiz-actions">
                    <a href="view_course.php?id=<?php echo $quiz_id; ?>" class="btn">Kembali ke Kursus</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>