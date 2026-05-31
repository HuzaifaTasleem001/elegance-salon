<?php
include '../auth_admin.php';
include '../db_connect.php';
include 'header.php';

// ----------------------------------------
// 1. DATA FETCHING (Backend Logic)
// ----------------------------------------

// 1. Counts
$total_appt   = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM appointments"));
$total_staff  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM staff"));
$total_msg    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM contact_messages"));
$total_feedback = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM feedback"));

// 2. Revenue Logic (Assuming 1500 per appointment for now)
$total_revenue = $total_appt * 1500;

// 3. Fetch Recent 5 Appointments
$recent_appts = mysqli_query($conn, "SELECT * FROM appointments ORDER BY id DESC LIMIT 5");

// 4. Fetch Recent 3 Feedbacks (New Addition)
$recent_feedbacks = mysqli_query($conn, "SELECT * FROM feedback ORDER BY id DESC LIMIT 3");

// 5. Chart Data Logic (Dynamic Arrays)
// For now we are creating dummy data in PHP array, later you can replace with SQL query
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
$revenue_data = [15000, 22000, 18000, 35000, 28000, 45000]; // This data can come from DB

?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* Theme Variables */
    :root {
        --primary-color: #96672bff; /* Your main theme color */
        --light-primary: #f5f2ee;   /* Lighter shade for backgrounds */
        --danger-color: #dc3545;
        --warning-color: #96672bff;
    }
    
    /* Custom Shortcuts Styling */
    .shortcut-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: 0.3s;
        text-decoration: none;
        color: #333;
        height: 100%;
    }
    .shortcut-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        color: var(--primary-color); /* Hover color matches primary color */
    }
    .shortcut-icon {
        font-size: 28px;
        margin-bottom: 10px;
        color: var(--primary-color); /* Icon color matches primary color */
    }
    
    /* Custom Badges/Status */
    .badge_btn_warning {
        background: #fff8dd; /* Light yellow */
        color: var(--warning-color);
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }
    /* New: Badge for Confirmed Status (using primary color) */
    .badge_btn_1 { 
        background: var(--light-primary);
        color: var(--primary-color);
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }

    .main_content .main_content_iner.overly_inner::before {
      background: #C69A5A !important; 
    }

    /* Table Header Styling to match theme */
    .table-dark {
        --bs-table-bg: var(--primary-color) !important;
        --bs-table-color: white !important;
        background-color: var(--primary-color) !important;
    }

    /* Text Colors for Stats Cards - Enhanced Consistency */
    .text_color_1 { color: #5352ed; } /* Blue - Appointments */
    .text_color_2 { color: var(--primary-color); } /* Primary - Revenue */
    .text_color_3 { color: #ff5e6d; } /* Reddish - Staff */
    .text_color_4 { color: var(--warning-color); } /* Yellow - Feedback */

    /* Button Styling */
    .btn-primary {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }
    .btn-warning {
        background-color: var(--warning-color) !important;
        border-color: var(--warning-color) !important;
        color: #fff8dd !important;
    }
</style>

<section class="main_content dashboard_part large_header_bg">
    <div class="main_content_iner overly_inner">
        <div class="container-fluid p-0 ">

            <div class="row">
                <div class="col-12">
                    <div class="page_title_box d-flex align-items-center justify-content-between">
                        <div class="page_title_left">
                            <h3 class="f_s_30 f_w_700 text_white">Admin Dashboard</h3>
                            <ol class="breadcrumb page_bradcam mb-0">
                                <li class="breadcrumb-item"><a href="#">Home </a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div>
                        <div class="page_title_right"
     style="display: flex; justify-content: flex-end; align-items: center;">
    <a href="../logout.php" class="btn btn-lg"
       style="background:black; border-color:#C69A5A; color:white; padding:10px 25px; border-radius:6px;">
        <i class="ti-power-off"></i> Log Out
    </a>
</div>

                    </div>
                </div>
            </div>

            <div class="row">

    <!-- APPOINTMENTS CARD -->
    <div class="col-lg-3 col-md-6 mb_20">
        <div class="white_card card_height_100 mb_20">
            <div class="white_card_body">
                <div class="single_sales d-flex justify-content-between align-items-center">
                    <div class="sales_content">
                        <h4 class="f_s_20">Appointments</h4>
                        <h2 class="text_color_4"><?php echo $total_appt; ?></h2>
                    </div>
                    <div class="sales_icon">
                        <img src="https://img.icons8.com/ios-filled/50/5352ed/calendar.png" 
                             alt="Appointments" 
                             style="background:rgba(83,82,237,0.1); padding:10px; border-radius:50%; width:40px;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- REVENUE CARD -->
    <div class="col-lg-3 col-md-6 mb_20">
        <div class="white_card card_height_100 mb_20">
            <div class="white_card_body">
                <div class="single_sales d-flex justify-content-between align-items-center">
                    <div class="sales_content">
                        <h4 class="f_s_20">Total Revenue</h4>
                        <h2 class="text_color_4">Rs. <?php echo number_format($total_revenue); ?></h2>
                    </div>
                    <div class="sales_icon">
                        <img src="https://img.icons8.com/ios-filled/50/c89b3c/money.png" 
                             alt="Revenue" 
                             style="background:rgba(255,193,7,0.15); padding:10px; border-radius:50%; width:40px;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STAFF MEMBERS CARD -->
    <div class="col-lg-3 col-md-6 mb_20">
        <div class="white_card card_height_100 mb_20">
            <div class="white_card_body">
                <div class="single_sales d-flex justify-content-between align-items-center">
                    <div class="sales_content">
                        <h4 class="f_s_20">Staff Members</h4>
                        <h2 class="text_color_4"><?php echo $total_staff; ?></h2>
                    </div>
                    <div class="sales_icon">
                        <img src="https://img.icons8.com/ios-filled/50/ff5e6d/user.png" 
                             alt="Staff" 
                             style="background:rgba(255,94,109,0.1); padding:10px; border-radius:50%; width:40px;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FEEDBACK CARD -->
    <div class="col-lg-3 col-md-6 mb_20">
        <div class="white_card card_height_100 mb_20">
            <div class="white_card_body">
                <div class="single_sales d-flex justify-content-between align-items-center">
                    <div class="sales_content">
                        <h4 class="f_s_20">Feedbacks</h4>
                        <h2 class="text_color_4"><?php echo $total_feedback; ?></h2>
                    </div>
                    <div class="sales_icon">
                        <img src="https://img.icons8.com/ios-filled/50/ffc107/star.png" 
                             alt="Feedback" 
                             style="background:rgba(255,193,7,0.1); padding:10px; border-radius:50%; width:40px;">
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


            <div class="row mb_30">
                <div class="col-12">
                    <h4 class="mb-3" style="font-weight:700; color:#444;">Quick Actions</h4>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <a href="manage_appointments.php" class="shortcut-btn">
                        <i class="ti-calendar shortcut-icon"></i>
                        <span>Bookings</span>
                    </a>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <a href="manage_staff.php" class="shortcut-btn">
                        <i class="ti-user shortcut-icon"></i>
                        <span>Manage Staff</span>
                    </a>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <a href="manage_service.php" class="shortcut-btn">
                        <i class="ti-cut shortcut-icon"></i>
                        <span>Services</span>
                    </a>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <a href="manage_cards.php" class="shortcut-btn">
                        <i class="ti-gallery shortcut-icon"></i>
                        <span>Service Cards</span>
                    </a>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <a href="manage_feedback.php" class="shortcut-btn">
                        <i class="ti-comment-alt shortcut-icon"></i>
                        <span>Feedbacks</span>
                    </a>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <a href="manage_contact.php" class="shortcut-btn">
                        <i class="ti-email shortcut-icon"></i>
                        <span>Queries</span>
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 card_height_100">
                    <div class="white_card mb_20">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <h3 class="m-0">Revenue Analytics (Last 6 Months)</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body" style="height: 350px;">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 card_height_100 mb_20">
                    <div class="white_card">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <h3 class="m-0">Popular Services</h3>
                                </div>
                            </div>
                        </div>
                        <div class="white_card_body p-3">
                            <div class="card_container" style="height:300px; display:flex; align-items:center; justify-content:center;">
                                <canvas id="serviceChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <h3 class="m-0">Recent Appointments</h3>
                                </div>
                                <a href="manage_appointments.php" class="btn btn-sm btn-primary">View All</a>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div class="table-responsive">
                                <table class="table lms_table_active2 p-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Customer</th>
                                            <th>Stylist</th>
                                            <th>Date</th>
                                            <th>Shift</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = mysqli_fetch_assoc($recent_appts)) { ?>
                                        <tr>
                                            <td><span class="f_w_600"><?php echo $row['customer_name']; ?></span></td>
                                            <td><?php echo $row['stylist']; ?></td>
                                            <td><?php echo $row['date']; ?></td>
                                            <td><?php echo $row['shift']; ?></td>
                                            <td><span class="badge_btn_1">Confirmed</span></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <div class="main-title">
                                    <h3 class="m-0">Latest Feedback</h3>
                                </div>
                                <a href="manage_feedback.php" class="btn btn-sm btn-warning">View All</a>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div class="table-responsive">
                                <table class="table p-0">
                                    <tbody>
                                        <?php while($fb = mysqli_fetch_assoc($recent_feedbacks)) { ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-3">
                                                        <h6 class="mb-0"><?php echo $fb['name']; ?></h6>
                                                        <small class="text-muted"><?php echo str_repeat("⭐", $fb['rating']); ?></small>
                                                    </div>
                                                </div>
                                                <p class="mt-2 text-muted small">"<?php echo substr($fb['message'], 0, 50); ?>..."</p>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php
include 'footer.php';
?>
</section>

<script>
// ===============================================
// 1. PHP Data Injection (Ensure these PHP variables are defined above)
// ===============================================

// Revenue data (Should already be defined in your Admin/Stylist file above)
const monthLabels = <?php echo json_encode($months); ?>;
const revenueData = <?php echo json_encode($revenue_data); ?>;

// Service Data (Your 6 service names and their data - Currently Static)
const serviceLabels = ['Hair', 'Makeup', 'Massage', 'Manicure', 'Pedicure', 'Skincare'];
const serviceCounts = [30, 20, 10, 10, 5, 25]; // You can change these values

// ===============================================
// 2. Chart Initialization (Requires Chart.js Library)
// ===============================================

// ----------------------------------------
// 1. Revenue Chart (Bar Chart)
// ----------------------------------------
const ctx1 = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: monthLabels,
        datasets: [{
            label: 'Revenue (PKR)',
            data: revenueData,
            // Custom color
            backgroundColor: '#96672bff', 
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { 
            legend: { 
                position: 'top' 
            } 
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// ----------------------------------------
// 2. Service Chart (Doughnut Chart)
// ----------------------------------------
const ctx2 = document.getElementById('serviceChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: serviceLabels, // Your 6 Services
        datasets: [{
            data: serviceCounts, // Your 6 Data Values
            // Colors for 6 services
            backgroundColor: ['#96672bff', '#d4a373', '#faedcd', '#fefae0', '#7f5539', '#a22d2d'],
            borderColor: '#fff',
            hoverOffset: 4
        }]
    },
    options: { 
        responsive: true, 
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right', // Legend placed on the side
                labels: {
                    boxWidth: 10
                }
            }
        }
    }
});
</script>