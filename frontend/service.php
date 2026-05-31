<?php
session_start();
include '../db_connect.php';

// check login
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$service_id = $_GET['id'] ?? 0;

// get service info
$service = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM services WHERE id=$service_id"));

// get cards for that service
$cards = mysqli_query($conn, "SELECT * FROM service_cards WHERE service_id=$service_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($service['name']) ?> - Elegance Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-4"><?= htmlspecialchars($service['name']) ?></h2>
    <div class="row">
        <?php while ($card = mysqli_fetch_assoc($cards)) { ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="../uploads/<?= htmlspecialchars($card['image']) ?>" class="card-img-top" alt="">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($card['title']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($card['description']) ?></p>
                    <p><strong>Price:</strong> $<?= $card['price'] ?></p>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
</body>
</html>
