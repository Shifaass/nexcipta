<?php
session_start();

// Database connection
$host = "localhost"; // usually 'localhost'
$user = "root";      // default XAMPP user
$pass = "";          // default XAMPP password is empty
$dbname = "nexcipta_db"; // use your actual database name

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$errors = [];
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  if (empty($email) || empty($password)) {
    $errors[] = "Both fields are required.";
  } else {
    // Fetch user from database
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
      $user = $result->fetch_assoc();

      // Verify hashed password
      if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: profile.php");
        exit;
      } else {
        $errors[] = "Invalid email or password.";
      }
    } else {
      $errors[] = "Invalid email or password.";
    }
  }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>NexCipta | Log In</title>
  <link rel="icon" type="image/png" href="IMG\logo head.png">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body{
      font-family: Arial, Helvetica, sans-serif;
      background-image: url('IMG/bg.png');
      background-size: cover;
      background-repeat: repeat;
      background-position: center;
      margin: 0;
      padding: 0;
    }

    .container{
      max-width: 900px;
      margin: 50px auto;
      background: white;
      border-radius: 20px;
      box-shadow: 0 6px 18px rgba(0,0,0,.2);
      display: flex;
      overflow: hidden;
    }

    .container .left{
      flex: 1;
      background-image: url('IMG/bg2.png');
      background-size: cover;
      background-position: center;
    }

    .container .right{
      flex: 1;
      padding: 40px;
    }

    .container h2{
      margin-top: 0;
      margin-bottom: 20px;
      color: #333;
    }

    .container input{
      display: block;
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }

    .container button{
      background:#851d1dff;
      border:0;
      color:#fff;
      padding:12px;
      width: 100%;
      border-radius: 6px;
      font-size: 16px;
      cursor:pointer;
      margin-top: 10px;
    }

    .errors{
      color:#b00020;
      margin-bottom:10px;
    }

    .container p{
      margin-top: 15px;
      text-align: center;
    }

    .container a{
      color: #851d1dff;
      text-decoration: none;
      font-weight: bold;
    }

    @media (max-width: 768px){
      .container{
        flex-direction: column;
      }
      .container .left{
        height: 200px;
      }
    }
  </style>
</head>
<body>
  <br><br><br><Br><br><br><Br><br><br>
  <div class="container">
    <div class="left"></div>
    <div class="right">
      <h2>Log In</h2>

      <?php if (!empty($errors)): ?>
        <div class="errors">
          <ul>
            <?php foreach ($errors as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="login.php" novalidate>
        <input type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($email) ?>">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Log In</button>
      </form>

      <p>Don't have an account? <a href="signup.php">Sign up</a></p>
    </div>
  </div>
</body>
</html>
