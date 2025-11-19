<?php
include 'config.php';


if (!isLoggedIn()) {
    redirect('login.php');
}


 $user_id = $_SESSION['user_id'];
 $user_sql = "SELECT username, full_name, email, role, created_at FROM users WHERE id = ?";
 $user_stmt = mysqli_prepare($conn, $user_sql);
mysqli_stmt_bind_param($user_stmt, "i", $user_id);
mysqli_stmt_execute($user_stmt);
 $user_result = mysqli_stmt_get_result($user_stmt);

if (mysqli_num_rows($user_result) == 0) {
   
    redirect('logout.php');
}

 $user = mysqli_fetch_assoc($user_result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Profil Saya</h1>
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
                <li><a href="profile.php" class="active">Profil Saya</a></li>
            </ul>
        </nav>
        
        <main>
            <div class="profile-container">
                <h2>Informasi Profil</h2>
                
                <div class="profile-details">
                    <div class="detail-group">
                        <label>Username</label>
                        <p><?php echo htmlspecialchars($user['username']); ?></p>
                    </div>
                    
                    <div class="detail-group">
                        <label>Nama Lengkap</label>
                        <p><?php echo htmlspecialchars($user['full_name']); ?></p>
                    </div>
                    
                    <div class="detail-group">
                        <label>Email</label>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    
                    <div class="detail-group">
                        <label>Peran</label>
                        <p><?php echo ucfirst($user['role']); ?></p>
                    </div>
                    
                    <div class="detail-group">
                        <label>Bergabung Sejak</label>
                        <p><?php echo date('d F Y', strtotime($user['created_at'])); ?></p>
                    </div>
                </div>
                
                <div class="profile-actions">
                   
                    <button class="btn" disabled>Edit Profil (Tidak Tersedia)</button>
                </div>
            </div>
        </main>
    </div>
</body>
</html>