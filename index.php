<?php
require_once 'config.php';

if (!isset($_SESSION['user_email'])) {
    $login_url = $client->createAuthUrl();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Support</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Customer Support Portal</h2>

    <?php if (!isset($_SESSION['user_email'])): ?>

        <p>Please login to continue</p>

        <a href="<?php echo $login_url; ?>">
            <button>Login with Google</button>
        </a>

    <?php else: ?>

        <h3>Welcome, <?php echo $_SESSION['user_name']; ?></h3>

        <img src="<?php echo $_SESSION['user_picture']; ?>" width="100">

        <p><strong>Email:</strong><br>
        <?php echo $_SESSION['user_email']; ?></p>

        <br>

        <a href="logout.php">
            <button style="background-color:#e53935;">Logout</button>
        </a>

    <?php endif; ?>

</div>

</body>
</html>

