<?php
session_start();
// Redirect to dashboard if already logged in
if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="../assets/css/main.css" />
    <noscript><link rel="stylesheet" href="../assets/css/noscript.css" /></noscript>

    <style>
        .guest-link {
            display: block;
            margin-top: 1rem;
            text-align: center;
            color: rgba(255,255,255,0.5); /* subtle visibility */
            font-size: 0.85rem;
            text-decoration: underline;
            transition: 0.2s ease-in-out;
        }

        .guest-link:hover {
            color: rgba(255,255,255,0.9); /* brightens when hovered */
        }
    </style>
</head>
<body class="is-preload">
    <!-- Wrapper -->
    <div id="wrapper">
        <!-- Main -->
        <div id="main">
            <article id="login" class="active">
                <h2 class="major">Admin Login</h2>

                <form method="post" action="auth.php">
                    <div class="fields">
                        <div class="field">
                            <label for="username">Username</label>
                            <input type="text" name="username" id="username" required />
                        </div>
                        <div class="field">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" required />
                        </div>
                    </div>

                    <ul class="actions">
                        <li><input type="submit" value="Login" class="primary" /></li>
                    </ul>
                </form>

                <!-- Guest Hyperlink -->
                <a href="../index.php" class="guest-link">Continue as Guest</a>

                <?php
                if(isset($_SESSION['login_error'])){
                    echo "<p style='color: red;'>" . $_SESSION['login_error'] . "</p>";
                    unset($_SESSION['login_error']);
                }
                ?>
            </article>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/browser.min.js"></script>
    <script src="../assets/js/breakpoints.min.js"></script>
    <script src="../assets/js/util.js"></script>
</body>
</html>
