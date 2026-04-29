<?php
require_once "../config/db_conn.php";
require_once "../config/auth_helper.php";

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT user_id, full_name, role, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Check if password is MD5 (old users) or hashed (new users)
            $is_md5 = (strlen($user['password']) === 32);
            $authenticated = false;

            if ($is_md5) {
                if (md5($password) === $user['password']) {
                    $authenticated = true;
                    // Auto-upgrade to password_hash
                    $new_hash = password_hash($password, PASSWORD_BCRYPT);
                    $upd = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                    $upd->bind_param("si", $new_hash, $user['user_id']);
                    $upd->execute();
                }
            } else {
                if (password_verify($password, $user['password'])) {
                    $authenticated = true;
                }
            }

            if ($authenticated) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
                
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Flow | Log In</title>
    <link rel="stylesheet" href="../assets/css/reset.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="login-page">
           <div class="logo">
        <div class="logo-container">
            <img src="../assets/images/sflogo3.png" alt="Stock Flow Logo" class="sf-logo">
        </div>
    </div>
    <div class="ims-data">
        <div class="ims-data-container">
        <img src="../assets/images/ims-photo.png" alt="Detail Image" class="ims-image">
        <p>Manage your inventory smarter, faster and more efficiently.</p>
        <div class="line"></div>
        <p>Track products, sales and stock all in one powerful dashboard.</p>
        </div>
    </div>

    <form action="login.php" method="POST" class="login-card">
        <div class="login-container">
            <h2>Login To Stock Flow</h2>

            <?php if ($error): ?>
                <div class="alert info">
                    <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

               <div class="email-field">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="Enter Your Email" class="txtemail" required>
               </div>

              <div class="password-field">
                <label for="password">Password</label>
                
                 <div class="pass-toggle">
                          <input type="password" name="password" id="password" placeholder="Enter Your Password" class="txtpass" required>
                            <i class="fa-regular fa-eye-slash" id="togglePassword"></i>
                        </div>
              </div>
           <div class="button-container">
                <button type="submit" class="btnlogin">
                    Login
                </button>
            </div>
            <div class="message-container">
                <a href="#">Forgot Password?</a>
            </div>
        </div>
    </form>
    </div>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function (e) {
            const password = document.getElementById('password');
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>
