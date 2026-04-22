<?php
// --- Database connection ---
$host = "localhost"; // usually 'localhost'
$user = "root";      // default XAMPP user
$pass = "";          // default XAMPP password is empty
$dbname = "nexcipta_db"; // your database name

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// --- Variable setup ---
$errors = [];
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm'] ?? '';

// --- If form submitted ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Validation
  if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
    $errors[] = "All fields are required.";
  } elseif ($password !== $confirm) {
    $errors[] = "Passwords do not match.";
  } else {
    // Check if email already exists
    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();
    if ($result->num_rows > 0) {
      $errors[] = "Email already registered.";
    } else {
      // Insert into database
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $name, $email, $hashed);
      if ($stmt->execute()) {
        header("Location: login.php");
        exit;
      } else {
        $errors[] = "Something went wrong. Please try again.";
      }
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>NexCipta | Sign Up</title>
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
  <br><br><br><br><br><br>
  <div class="container">

    <!-- Left image -->
    <div class="left"></div>

    <!-- Right form -->
    <div class="right">
      <h2>Create an account</h2>

      <?php if (!empty($errors)): ?>
        <div class="errors">
          <ul><?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul>
        </div>
      <?php endif; ?>

      <form method="post" action="signup.php" novalidate>
        <input type="text" name="name" placeholder="Full name" required value="<?= htmlspecialchars($name) ?>">
        <input type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($email) ?>">
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Confirm password" required>
        <button type="submit">Sign Up</button>
      </form>

      <p>Already have an account? <a href="login.php">Log in</a></p>
    </div>

  </div>
</body>
</html>
