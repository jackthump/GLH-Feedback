<?php
// User account page for signup/login and access to dashboard.
include 'templates/header.php';
?>

<h1 class="account-title">Your Account</h1>

<div class="account-content">

<?php if (!isset($_SESSION['user_id'])): ?>

    <div class="account-box">
        <h2>Create an Account</h2>

        <?php if (isset($_GET['signup'])): ?>
            <?php if ($_GET['signup'] === 'failed'): ?>
                <p style="color: #c0392b; margin-top: 10px;">Please fill in all required fields before submitting.</p>
            <?php elseif ($_GET['signup'] === 'duplicate'): ?>
                <p style="color: #c0392b; margin-top: 10px;">Username or email already exists. Please choose a different username/email.</p>
            <?php else: ?>
                <p style="color: #c0392b; margin-top: 10px;">Signup failed. Please try again.</p>
            <?php endif; ?>
        <?php endif; ?>

        <form action="signupProcess.php" method="POST">

            <label for="firstName">First Name</label>
            <input id="firstName" type="text" name="firstName" required>

            <label for="lastName">Last Name</label>
            <input id="lastName" type="text" name="lastName" required>

            <label for="userEmail">Email</label>
            <input id="userEmail" type="email" name="userEmail" required>

            <label for="userName">Username</label>
            <input id="userName" type="text" name="userName" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <button type="submit">Sign Up</button>
        </form>
    </div>

    <div class="account-box">
        <h2>Login to an Account</h2>

        <form action="loginProcess.php" method="POST">

            <label for="loginUserName">Username</label>
            <input id="loginUserName" type="text" name="userName">

            <label for="loginPassword">Password</label>
            <input id="loginPassword" type="password" name="password">

            <button type="submit">Login</button>

            <?php if (isset($_GET['login']) && $_GET['login'] === 'failed'): ?>
                <p style="color: #c0392b; margin-top: 10px;">Login failed. Username and password do not match.</p>
            <?php endif; ?>

        </form>
    </div>

<?php else: ?>
    <p>You are already logged in. <a href="accountDash.php">Go to your dashboard</a>.</p>
<?php endif; ?>

</div>

<?php
include 'templates/footer.php';
?>
