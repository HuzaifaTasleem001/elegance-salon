<?php
include '../db_connect.php';

// --------------------------------------------
// 1) IF FEEDBACK FORM SUBMITTED
// --------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name      = mysqli_real_escape_string($conn, $_POST['name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $stylist   = mysqli_real_escape_string($conn, $_POST['stylist']);
    $rating    = mysqli_real_escape_string($conn, $_POST['rating']);
    $message   = mysqli_real_escape_string($conn, $_POST['message']);
    $created_at = date('Y-m-d H:i:s');

    // Insert into feedback table
    $insert = "INSERT INTO feedback (name,email,stylist,rating,message,created_at)
               VALUES ('$name','$email','$stylist','$rating','$message','$created_at')";
    
    if (mysqli_query($conn, $insert)) {

        // SEND EMAIL CONFIRMATION
        $subject = "Thank you for your Feedback!";
        $body = "
Hi $name,

Thank you for your feedback.

Your Feedback Details:
Stylist: $stylist
Rating: $rating
Message: $message

We appreciate your input and will use it to improve our services.
";
        $headers = "From: noreply@yourwebsite.com";

        @mail($email, $subject, $body, $headers);

        echo "<script>
                alert('Feedback Submitted! Thank you.');
                window.location='../frontend/feedback.php';
              </script>";
        exit;

    } else {
        echo "<script>
                alert('Error submitting feedback. Please try again.');
                window.history.back();
              </script>";
        exit;
    }
}
?>
