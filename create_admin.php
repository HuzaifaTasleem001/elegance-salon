<?php
// create_admin.php - run once to create sample admin/staff/client
include 'db_connect.php';

$users = [
    ['Admin User','admin@salon.com','123456','admin'],
    ['Reception User','reception@salon.com','123456','receptionist'],
    ['Stylist User','stylist@salon.com','123456','stylist'],
    ['Client User','client@salon.com','123456','client'],
];

$stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
foreach ($users as $u) {
    $hash = password_hash($u[2], PASSWORD_DEFAULT);
    $stmt->bind_param("ssss", $u[0], $u[1], $hash, $u[3]);
    $stmt->execute();
}
$stmt->close();
echo "Sample users created. Emails/passwords = 123456. Delete this file after use.";
?>
