<?php
// PHP INCLUDES AND DATABASE CONNECTION
// -------------------------------------
include 'header.php'; // Header file containing HTML start and CSS links
include '../db_connect.php'; // Database connection file

// -------------------------------------
// FETCH STAFF FOR DROPDOWN (ONLY STYLISTS)
// -------------------------------------

// Select only those staff members whose ROLE is 'Stylist'
if ($conn) {
    $staff = mysqli_query($conn, "SELECT name, shift FROM staff WHERE role = 'Stylist' AND role != 'Receptionist' AND role != 'Cleaner' AND role != 'Manager'");
} else {
    // If connection fails, return empty result set
    $staff = false;
}

?>

<div class="container-fluid bg-light page-header py-5 mb-5">
    <div class="container text-center py-5">
        <h1 class="display-1 animated slideInLeft">Feedback</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center animated slideInLeft mb-0">
                <li class="breadcrumb-item"><a class="text-primary" href="#">Home</a></li>
                <li class="breadcrumb-item"><a class="text-primary" href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">Feedback</li>
            </ol>
        </nav>
    </div>
</div>
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.1s">
            <h1 class="font-dancing-script text-primary">Feedback</h1>
            <h1 class="mb-5">We Value Your Feedback</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <p class="text-center mb-4">
                    Your opinions help us improve our services. Please share your experience,
                    suggestions or any issues you faced. We appreciate your feedback.
                </p>

                <div class="wow fadeIn" data-wow-delay="0.3s">
                    <form method="POST" action="../backend/save_feedback.php">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                    <label>Your Name</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                                    <label>Your Email</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <select class="form-control" name="stylist" required>
                                        <option value="" disabled selected>Select Stylist</option>
                                        <?php 
                                        if ($staff && mysqli_num_rows($staff) > 0) {
                                            while($s = mysqli_fetch_assoc($staff)) { 
                                        ?>
                                            <option value="<?= htmlspecialchars($s['name']); ?>"><?= htmlspecialchars($s['name']); ?> (<?= htmlspecialchars($s['shift']); ?>)</option>
                                        <?php 
                                            } 
                                        } else {
                                            echo '<option value="" disabled>No Stylists found.</option>';
                                        }
                                        ?>
                                    </select>
                                    <label>Select Stylist</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <select class="form-control" name="rating" required>
                                        <option value="" disabled selected>Choose Rating</option>
                                        <option value="5">⭐⭐⭐⭐⭐ - Excellent</option>
                                        <option value="4">⭐⭐⭐⭐ - Very Good</option>
                                        <option value="3">⭐⭐⭐ - Good</option>
                                        <option value="2">⭐⭐ - Fair</option>
                                        <option value="1">⭐ - Poor</option>
                                    </select>
                                    <label>Rating</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" name="message" placeholder="Your Feedback"
                                        style="height:150px" required></textarea>
                                    <label>Your Feedback</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3 ms-0" type="submit">SUBMIT FEEDBACK</button>
                            </div>

                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
<?php
// Close database connection
if (isset($conn)) {
    mysqli_close($conn); 
}
include 'footer.php'; // Footer file containing JavaScript and closing tags
?>