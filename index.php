<?php
require_once 'includes/dbh.inc.php';
require_once 'includes/configSessions.inc.php';
require_once 'includes/signup_view.inc.php';
require_once 'includes/signin_view.inc.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="from-section">
        <div class="container">
            <div class="form-wrapper">
                <div class="forms">
                    <div class="login-form active-form">
                        <form action="includes/signin.inc.php" method="post" >
                            <input type="text" placeholder="Username" name="username" autocomplete="off
                        ">
                            <input type="password" placeholder="Password" name="password">
                            <button>Submit</button>
                        </form>
                    </div>
                    <div class="signup-form ">
                         <form action="includes/signup.inc.php" method="post">
                            <input type="text" placeholder="Username" name="username">
                            <input type="text" placeholder="Email" name="email">
                            <input type="password" placeholder="Password" name="password">
                            <button>Submit</button>
                        </form>
                    </div>
                </div>
                 <div class="tabs">
                    <div class="login-tab tab">
                        <p>Login</p>
                    </div>
                    <div class="signup-tab tab">
                        <p>Sign Up</p>
                    </div>
                </div>
                <?php
                show_errors();
                 login_inputs_error();
                ?>
            </div>
        </div>
    </section>
    <script src="script.js"></script>
</body>
</html>
