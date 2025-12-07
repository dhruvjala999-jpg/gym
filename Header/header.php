<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gym Shark& Supplements</title>
    <!-- <link rel="stylesheet" href="./css/index.css"> -->
    <style>

        
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(0, 0, 0, 0.7);
    padding: 20px 40px;
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 100;
}

.logo {
    font-size: 1.8rem;
    font-weight: bold;
    color:#FFD333;
}

nav ul {
    list-style: none;
    display: flex;
    gap: 20px;
}

nav a {
    color: white;
    text-decoration: none;
    font-weight: 600;
}

.login-btn {
    background-color: #FFD333;
    color: black;
    padding: 5px 10px;
    border-radius: 4px;
}
    </style>
</head>
<body>
    <header>
        <div class="logo">GYM SHARK</div>
        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="workout.php">Workouts</a></li>
                <li><a href="supplements.php">Protein Powders</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="login.php" class="login-btn">Login</a></li>
            </ul>
        </nav>
    </header>
</body>
</html>