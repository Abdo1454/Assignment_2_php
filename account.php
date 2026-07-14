```php
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="index.php">My Store</a>

    <div class="ml-auto">
        <a href="index.php" class="btn btn-light mr-2">Home</a>
        <a href="products.php" class="btn btn-light mr-2">All Products</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</nav>

<div class="container mt-5">

<?php
if (isset($_SESSION["error"])) {
    echo "<div class='alert alert-danger'>";
    echo $_SESSION["error"];
    echo "</div>";

    unset($_SESSION["error"]);
}
?>

<?php if (!isset($_SESSION["email"])) { ?>

    <h2 class="mb-4">Login</h2>

    <form action="login.php" method="POST">

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                class="form-control">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                class="form-control">
        </div>

        <button class="btn btn-primary">
            Login
        </button>

    </form>

<?php } else { ?>

    <h2 class="mb-4">Profile</h2>

    <form action="profile.php" method="POST">

        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                class="form-control">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                class="form-control">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="<?php echo $_SESSION["email"]; ?>">
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input
                type="text"
                name="phone"
                class="form-control">
        </div>
        
        <div class="form-group">
            <label>Instagram URL</label>
            <input
                type="url"
                name="instagram"
                class="form-control">
        </div>

        <button class="btn btn-success">
            Save Profile
        </button>

    </form>

<?php } ?>

</div>

</body>
</html>
```
