<?php

$products = [

    "Laptop" => [
        "price" => 1200,
        "image" => "images/product1.jpg",
        "description" => "Powerful Laptop"
    ],

    "Phone" => [
        "price" => 700,
        "image" => "images/product2.jpg",
        "description" => "Smart Phone"
    ],

    "Headphones" => [
        "price" => 150,
        "image" => "images/product3.jpg",
        "description" => "Wireless Headphones"
    ],

    "Camera" => [
        "price" => 950,
        "image" => "images/product4.jpg",
        "description" => "Digital Camera"
    ],

    "Watch" => [
        "price" => 300,
        "image" => "images/product5.jpg",
        "description" => "Smart Watch"
    ],

    "Keyboard" => [
        "price" => 100,
        "image" => "images/product6.jpg",
        "description" => "Mechanical Keyboard"
    ]

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Products</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<a class="navbar-brand" href="#">My Store</a>

<div class="ml-auto">

<ul class="navbar-nav">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="products.php">All Products</a>
</li>

<li class="nav-item">
<a class="nav-link" href="account.php">Account</a>
</li>
<li class="nav-item">
<a class="nav-link" href="logout.php">Logout</a></li>

</ul>

</div>

</nav>

<div class="container mt-5">

<div class="row">

<?php foreach($products as $name => $product){ ?>

<div class="col-md-4 mb-4">

<div class="card">

<img src="<?php echo $product["image"]; ?>" class="card-img-top img-product ">

<div class="card-body">

<h5 class="card-title">
<?php echo $name; ?>
</h5>

<p class="card-text">
<?php echo $product["description"]; ?>
</p>

<h4>
$<?php echo $product["price"]; ?>
</h4>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>

</html>