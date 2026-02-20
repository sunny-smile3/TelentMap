<?php
session_start();
include("config/db.php");

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, role, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

       if($user['role'] == "student"){
    header("Location: company/dashboard.php"); 

} elseif($user['role'] == "company"){
    header("Location: student/dashboard.php"); 

} elseif($user['role'] == "admin"){
    header("Location: admin/dashboard.php");
}

        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login |TalentMap</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <header class="navbar">
        <h1 class="logo">TalentMap</h1>
        <nav>
            <a href="home.php">Home</a>
            <a href="register.php" class="btn">Registar</a>
</nav>
</header>

<main class="form-container">
    <h2>Entrar no TalentMap</h2>
    <form method="post" action="#">
        <label>Email</label>
        <input type="email" name="email" placeholder="exemplo@email.com" required>
        <label>Senha</label>
        <input type="password" name="password" id="password" required>
<button type="submit" class="btn primary">Entrar</button>
</form>
<p class="link">
    Ainda não tem uma conta?
    <a href="register.php">Registar</a>
</p>
</main>




<footer>
    <p>© 2026 TalentMap - Instituição</p>
</footer>
    

</body>
</html>