<?php
include("config/db.php");

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = $_POST['user_type'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password){
        echo "<script>alert('As senhas não coincidem!');</script>";
    } else {

        // Verificar se email já existe
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){
            echo "<script>alert('Este email já está registado!');</script>";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert = $conn->prepare("INSERT INTO users (role, name, email, password) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $role, $name, $email, $hashed_password);

            if($insert->execute()){
                header("Location: login.php");
                exit();
            } else {
                echo "Erro: " . $conn->error;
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
    <title>Registo |TalentMap</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/register.css"
</head>
<body>
    
<header class="navbar">
    <h1 class="logo">TalentMap</h1>
    <nav>
        <a href="home.php">Home</a>
        <a href="login.php" class="btn">Entrar</a>
</nav>
</header>

<main class="form-container">
    <h2>Criar conta</h2>
    <form method="post" action="#" id="registerForm">
        <label>Tipo de Utilizador</label>
        <select name="user_type" required>
            <option value="">Selecione</option>
            <option value="student">Estudante</option>
            <option value="company">Empresa</option>
</select>
<label>Nome</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Senha</label>
<input type="password" id="password" name="password" required>

<label>Confirmar Senha</label>
<input type="password" id="confirm_password" name="confirm_password" required>

<button type="submit" class="btn primary">Registar</button>
</form>

<p class="link">
    Já tem uma conta?
    <a href="login.php">Entrar</a>
</p>
</main>

<footer>
    <p>© 2026 TalentMap - Instituição</p>
</footer>
<script src="assets/js/main.js"></script>
</body>
</html>