<?php
include '../db_connect.php';
include '../appointment_mailer.php';

// --------------------------------------------
// 1) IF APPOINTMENT FORM SUBMITTED (NO CHANGE)
// --------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Get Form Data (No Change here)
    $card_id    = $_POST['card_id'];
    $name       = $_POST['customer_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $date       = $_POST['date'];
    $shift      = $_POST['shift'];
    $time       = $_POST['time_slot'];
    $stylist    = $_POST['stylist'];
    $message    = $_POST['message'];

    // --- NEW CODE: Fetch FULL Card Details for Invoice ---
    $card_query = mysqli_query($conn, "SELECT * FROM service_cards WHERE id='$card_id'");
    $card_data  = mysqli_fetch_assoc($card_query);

    $s_title = $card_data['title'];
    $s_price = $card_data['price'];
    $s_desc  = strip_tags($card_data['description']); 
    // --- END NEW CODE ---

    // 2. Insert into Database
    $query = "INSERT INTO appointments 
              (card_id, customer_name, email, phone, date, shift, time, stylist, message, status)
              VALUES 
              ('$card_id', '$name', '$email', '$phone', '$date', '$shift', '$time', '$stylist', '$message', 'pending')";
    
    mysqli_query($conn, $query);

    // Send email to admin
    sendAdminNewAppointmentEmail($name, $email, $phone, $s_title, $date, $shift, $time, $stylist);

    // 3. Create Invoice Content (No Change here)
    $invoice_data = "
=========================================
      SALON APPOINTMENT INVOICE       
=========================================
CUSTOMER DETAILS
-----------------------------------------
Name          : $name
Phone         : $phone
Email         : $email

=========================================
SERVICE DETAILS (Full Info)
=========================================
Service Name  : $s_title
Price         : Rs. $s_price
-----------------------------------------
Description   : 
$s_desc
-----------------------------------------

=========================================
APPOINTMENT SCHEDULE
=========================================
Date          : $date
Shift         : $shift
Time Slot     : $time
Stylist       : $stylist

=========================================
Message       : $message
=========================================
      Thank you for choosing us!      
";

    // 4. Output Javascript to force Download and then Redirect (No Change here)
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head><title>Processing...</title></head>
    <body>
        <h3 style="text-align:center; font-family:sans-serif; margin-top:50px;">
            Booking Confirmed! Downloading Invoice...
        </h3>
        
        <script>
            // 1. Invoice Text
            var txtContent = `<?php echo $invoice_data; ?>`;
            // Added customer name and service name to file name
            var fileName = "Invoice_<?php echo $name; ?>_<?php echo $s_title; ?>.txt";

            // 2. Create File Blob
            var blob = new Blob([txtContent], { type: "text/plain;charset=utf-8" });
            
            // 3. Create Download Link & Click it
            var link = document.createElement("a");
            var url = URL.createObjectURL(blob);
            link.setAttribute("href", url);
            link.setAttribute("download", fileName);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            // 4. Redirect back to manicure.php
            setTimeout(function(){
                window.location.href = 'manicure.php';
            }, 1500); 
        </script>
    </body>
    </html>
    <?php
    exit(); 
}

// --------------------------------------------
// 2) NORMAL PAGE LOAD (Fetch Services & Stylists)
// --------------------------------------------
$service_name = 'Manicure';
$service_query = mysqli_query($conn, "SELECT id FROM services WHERE LOWER(name)=LOWER('$service_name')");
$service = mysqli_fetch_assoc($service_query);

$service_id = $service ? $service['id'] : 0;

$cards = mysqli_query($conn, "SELECT * FROM service_cards WHERE service_id='$service_id'");
$card_count = mysqli_num_rows($cards);

// Fetch ONLY Stylists
$staff_query = mysqli_query($conn, "SELECT name, shift FROM staff WHERE role = 'Stylist'");
$staff = $staff_query;

include 'header.php';
?>

<style>
/* ===== GLOBAL STYLES ===== */
:root {
    --primary: #BF9456ff;
    --primary-light: #BF9456;
    --primary-dark: #BF9456;
    --gold: #BF9456;
    --light: #f8f9fa;
    --dark: #343a40;
    --white: #ffffff;
    --black: #000000;
    --shadow: 0 10px 30px rgba(0,0,0,0.1);
    --shadow-hover: 0 15px 40px rgba(150,103,43,0.2);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%);
    font-family: 'Poppins', sans-serif;
    overflow-x: hidden;
}

/* ===== CUSTOM SCROLLBAR ===== */
::-webkit-scrollbar {
    width: 10px;
}
::-webkit-scrollbar-track {
    background: #f1f1f1;
}
::-webkit-scrollbar-thumb {
    background: var(--primary);
    border-radius: 5px;
}
::-webkit-scrollbar-thumb:hover {
    background: var(--primary-dark);
}

/* ===== ANIMATIONS ===== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}

@keyframes shimmer {
    0% {
        background-position: -1000px 0;
    }
    100% {
        background-position: 1000px 0;
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px);
    }
}

@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes glow {
    0%, 100% {
        box-shadow: 0 0 5px var(--primary);
    }
    50% {
        box-shadow: 0 0 20px var(--primary);
    }
}

@keyframes shake {
    0%, 100% {
        transform: translateX(0);
    }
    25% {
        transform: translateX(-5px);
    }
    75% {
        transform: translateX(5px);
    }
}

@keyframes ripple {
    0% {
        width: 0;
        height: 0;
        opacity: 0.5;
    }
    100% {
        width: 500px;
        height: 500px;
        opacity: 0;
    }
}

/* ===== ALL HEADINGS BLACK ===== */
h1, h2, h3, h4, h5, h6,
.section-title,
.page-title,
.modal-title,
.card-title,
.service-title,
.footer-heading {
    color: var(--black) !important;
}

/* ===== MAIN SERVICE TITLE ===== */
.service-title {
    text-align: center;
    margin: 60px 0 40px;
    font-weight: 800;
    font-size: 48px;
    letter-spacing: 2px;
    text-transform: uppercase;
    position: relative;
    animation: fadeInDown 0.8s ease;
}

.service-title::after {
    content: "";
    width: 120px;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--gold), var(--primary));
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 5px;
    animation: shimmer 2s infinite;
    background-size: 200% 100%;
}

/* ===== CARD STYLES WITH ENHANCED ANIMATIONS ===== */
.card-custom {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
    background: var(--white);
    box-shadow: var(--shadow);
    position: relative;
    animation: fadeInUp 0.8s ease;
    animation-fill-mode: both;
}

.card-custom:nth-child(1) { animation-delay: 0.1s; }
.card-custom:nth-child(2) { animation-delay: 0.2s; }
.card-custom:nth-child(3) { animation-delay: 0.3s; }
.card-custom:nth-child(4) { animation-delay: 0.4s; }
.card-custom:nth-child(5) { animation-delay: 0.5s; }
.card-custom:nth-child(6) { animation-delay: 0.6s; }

.card-custom::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(150,103,43,0.1), rgba(201,162,93,0.1));
    opacity: 0;
    transition: opacity 0.5s ease;
    z-index: 1;
    pointer-events: none;
}

.card-custom:hover {
    transform: translateY(-15px) scale(1.03);
    box-shadow: var(--shadow-hover);
}

.card-custom:hover::before {
    opacity: 1;
}

.card-img-top {
    height: 250px;
    object-fit: cover;
    transition: transform 0.7s ease;
}

.card-custom:hover .card-img-top {
    transform: scale(1.1) rotate(1deg);
}

.card-body {
    padding: 25px;
    position: relative;
    z-index: 2;
    background: var(--white);
}

.card-title {
    font-weight: 700;
    font-size: 24px;
    margin-bottom: 12px;
    position: relative;
    display: inline-block;
}

.card-title::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 50px;
    height: 3px;
    background: var(--primary);
    transition: width 0.4s ease;
}

.card-custom:hover .card-title::after {
    width: 100%;
}

.card-text {
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
    transition: color 0.3s ease;
}

.card-custom:hover .card-text {
    color: #333;
}

/* ===== PRICE TAG ===== */
.price-tag {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    padding: 5px 15px;
    border-radius: 30px;
    display: inline-block;
    font-weight: 600;
    box-shadow: 0 5px 15px rgba(150,103,43,0.3);
    margin-bottom: 15px;
    transition: all 0.3s ease;
    animation: float 3s infinite;
}

.price-tag:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(150,103,43,0.5);
}

/* ===== AWESOME BUTTON STYLES - YOU'LL LOVE IT! ===== */
.btn-appointment {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border: none;
    padding: 14px 20px;
    font-weight: 600;
    border-radius: 50px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    color: white;
    width: 100%;
    box-shadow: 0 4px 15px rgba(150,103,43,0.3);
    position: relative;
    overflow: hidden;
    letter-spacing: 1px;
    text-transform: uppercase;
    font-size: 14px;
    border: 2px solid transparent;
    cursor: pointer;
    z-index: 1;
}

/* Ripple Effect */
.btn-appointment::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: white;
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
    z-index: -1;
}

.btn-appointment:hover::after {
    width: 400px;
    height: 400px;
}

/* Hover Effects - ONLY TRANSPARENT */
.btn-appointment:hover {
    background: transparent;
    color: var(--primary);
    border: 2px solid var(--primary);
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 15px 35px rgba(150,103,43,0.6);
    letter-spacing: 2px;
    animation: none;
}

/* Active/Press Effect */
.btn-appointment:active {
    transform: translateY(-2px) scale(0.98);
    box-shadow: 0 5px 15px rgba(150,103,43,0.4);
    transition: all 0.1s ease;
}

/* Shine Effect */
.btn-appointment::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.7s ease;
    z-index: 2;
    pointer-events: none;
}

.btn-appointment:hover::before {
    left: 100%;
}

/* Pulse Animation on Load */
.btn-appointment {
    animation: pulse 2s infinite;
}

.btn-appointment:hover {
    animation: none;
}

/* Focus Effect */
.btn-appointment:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(150,103,43,0.5);
}

/* ===== LOGOUT BUTTON ===== */
.btn-logout {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border: none;
    padding: 8px 16px;
    font-weight: 600;
    border-radius: 25px;
    transition: all 0.4s ease;
    color: white;
    box-shadow: 0 2px 10px rgba(150,103,43,0.2);
    position: relative;
    overflow: hidden;
}

.btn-logout::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn-logout:hover::before {
    width: 200px;
    height: 200px;
}

.btn-logout:hover {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 10px 25px rgba(150,103,43,0.5);
    letter-spacing: 1px;
}

.btn-logout i {
    margin-right: 5px;
    transition: transform 0.4s ease;
}

.btn-logout:hover i {
    transform: rotate(360deg) scale(1.2);
}

/* ===== MODAL STYLES ===== */
.modal-content {
    border: none;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    animation: fadeInUp 0.5s ease;
}

.modal-header {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    padding: 20px 25px;
    border: none;
}

.modal-title {
    font-weight: 700;
    font-size: 24px;
    color: white !important;
}

.modal-body {
    padding: 30px;
    background: var(--white);
}

.form-label {
    font-weight: 600;
    color: var(--black);
    margin-bottom: 5px;
}

.form-control, .form-select {
    border: 2px solid #eee;
    border-radius: 12px;
    padding: 12px 15px;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 0.2rem rgba(150,103,43,0.25);
    transform: translateY(-3px);
}

.form-control:hover, .form-select:hover {
    border-color: var(--primary-light);
    transform: translateY(-2px);
}

/* ===== NOT FOUND MODAL ===== */
#notFoundModal h3 {
    color: var(--black) !important;
    font-weight: 800;
    margin-bottom: 15px;
    animation: pulse 2s infinite;
}

#notFoundModal .btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border: none;
    padding: 12px;
    font-weight: 600;
    border-radius: 25px;
    color: white;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

#notFoundModal .btn-primary:hover {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 10px 25px rgba(150,103,43,0.5);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .service-title {
        font-size: 36px;
        margin: 40px 0 30px;
    }
    
    .card-img-top {
        height: 200px;
    }
    
    .card-title {
        font-size: 20px;
    }
}

@media (max-width: 576px) {
    .service-title {
        font-size: 28px;
    }
    
    .card-img-top {
        height: 180px;
    }
}

/* ===== LOADING SPINNER ===== */
.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 50%;
    border-top-color: white;
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* ===== SECTION DIVIDER ===== */
.section-divider {
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--primary), transparent);
    margin: 40px 0;
    animation: shimmer 3s infinite;
    background-size: 200% 100%;
}

/* ===== NAVBAR LINKS ===== */
.navbar-nav .nav-link {
    transition: all 0.3s ease;
}

.navbar-nav .nav-link:hover {
    color: var(--primary) !important;
    transform: translateY(-2px);
}

/* ===== DROPDOWN ITEMS ===== */
.dropdown-item {
    transition: all 0.3s ease;
}

.dropdown-item:hover {
    background-color: var(--primary) !important;
    color: white !important;
    transform: translateX(5px);
}

/* ===== FOOTER LINKS ===== */
.footer a {
    transition: all 0.3s ease;
}

.footer a:hover {
    color: var(--primary) !important;
    transform: translateX(5px);
}

/* ===== BACKGROUND ANIMATION ===== */
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 20% 50%, rgba(150,103,43,0.03) 0%, transparent 50%);
    pointer-events: none;
    z-index: -1;
    animation: float 10s infinite;
}
</style>

<h1 class="service-title"><?php echo $service_name; ?> Services</h1>

<?php if($card_count == 0) { ?>
    <script>
        window.onload = function(){
            var myModal = new bootstrap.Modal(document.getElementById('notFoundModal'));
            myModal.show();
        }
    </script>
<?php } ?>

<div class="container">
    <div class="row g-4">
        <?php while($c = mysqli_fetch_assoc($cards)) { ?>
        <div class="col-md-4 col-sm-6">
            <div class="card card-custom h-100">
                <img src="../uploads/<?php echo $c['image']; ?>" class="card-img-top" alt="Service Image">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $c['title']; ?></h5>
                    <p class="card-text"><?php echo nl2br($c['description']); ?></p>
                    <div class="price-tag">Rs. <?php echo $c['price']; ?></div>

                    <button class="btn btn-appointment mt-3"
                        onclick="openAppointmentModal(<?php echo $c['id']; ?>)">
                        Book Appointment
                    </button>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
    
    <div class="section-divider"></div>
</div>

<!-- Modals -->
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Book Appointment</h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <form method="POST" action="" id="appointmentForm"> 
                    <input type="hidden" id="modal_card_id" name="card_id">

                    <?php
                    // Get name and email from session, or fetch from DB
                    $sess_name  = !empty($_SESSION['name'])  ? $_SESSION['name']  : '';
                    $sess_email = '';
                    if (!empty($_SESSION['email'])) {
                        $sess_email = $_SESSION['email'];
                    } elseif (!empty($_SESSION['user_id'])) {
                        $em_res = mysqli_query($conn, "SELECT email FROM users WHERE id='".(int)$_SESSION['user_id']."'");
                        if ($em_row = mysqli_fetch_assoc($em_res)) {
                            $sess_email = $em_row['email'];
                            $_SESSION['email'] = $sess_email;
                        }
                    }
                    ?>

                    <div class="mb-3">
                        <label class="form-label">Your Name:</label>
                        <input type="text" name="customer_name" class="form-control" required
                               value="<?php echo htmlspecialchars($sess_name); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email:</label>
                        <input type="email" name="email" class="form-control" required
                               value="<?php echo htmlspecialchars($sess_email); ?>"
                               <?php echo $sess_email ? 'readonly style="background:#f8f3e8; cursor:not-allowed;"' : ''; ?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone:</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Shift:</label>
                        <select name="shift" class="form-select" required>
                            <option value="">-- Select Shift --</option>
                            <option value="Morning">Morning</option>
                            <option value="Evening">Evening</option>
                            <option value="Night">Night</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Time Slot:</label>
                        <select name="time_slot" class="form-select" required>
                            <option value="">-- Select Time --</option>
                            <option value="10:00 AM - 12:00 PM">10:00 AM – 12:00 PM</option>
                            <option value="12:00 PM - 2:00 PM">12:00 PM – 2:00 PM</option>
                            <option value="2:00 PM - 4:00 PM">2:00 PM – 4:00 PM</option>
                            <option value="4:00 PM - 6:00 PM">4:00 PM – 6:00 PM</option>
                            <option value="6:00 PM - 8:00 PM">6:00 PM – 8:00 PM</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Stylist:</label>
                        <select name="stylist" class="form-select" required>
                            <option value="">-- Select Stylist --</option>
                            <?php 
                            if ($staff) {
                                mysqli_data_seek($staff, 0);
                                while ($s = mysqli_fetch_assoc($staff)) { 
                            ?>
                                <option value="<?= htmlspecialchars($s['name']); ?>">
                                    <?= htmlspecialchars($s['name']); ?> (<?= htmlspecialchars($s['shift']); ?> Shift)
                                </option>
                            <?php 
                                } 
                            } else {
                                echo '<option value="" disabled>No Stylists found.</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date:</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message:</label>
                        <textarea name="message" class="form-control" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        <span class="button-text">Confirm & Download Invoice</span>
                        <span class="loading-spinner" style="display: none;"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="notFoundModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 text-center">
            <div class="modal-body">
                <h3>No Services Found</h3>
                <p class="mb-4">Currently no manicure services are available.</p>
                <button class="btn btn-primary w-100" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Open Modal Logic
function openAppointmentModal(card_id){
    document.getElementById("modal_card_id").value = card_id;
    var myModal = new bootstrap.Modal(document.getElementById("appointmentModal"));
    myModal.show();
}

// Form Submit Animation
document.getElementById('appointmentForm')?.addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    const buttonText = submitBtn.querySelector('.button-text');
    const spinner = submitBtn.querySelector('.loading-spinner');
    
    if (submitBtn && buttonText && spinner) {
        buttonText.style.display = 'none';
        spinner.style.display = 'inline-block';
        submitBtn.disabled = true;
    }
});

// Date Input - Set minimum date to today
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.querySelector('input[name="date"]');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    }
});

// Intersection Observer for fade-in animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.card-custom').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    observer.observe(card);
});

// Add hover effect to cards
document.querySelectorAll('.card-custom').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transition = 'all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1)';
    });
});
</script>

<br><br>
<?php 
// Close database connection
if (isset($conn)) {
    mysqli_close($conn); 
}
include 'footer.php'; 
?>