<?php
// PHP INCLUDES & DATABASE CONNECTION

include '../auth_receptionist.php'; // 1. Receptionist Auth (Security)
include '../db_connect.php'; 		// 2. Database Connection
include 'header2.php'; 				// 3. Header/Navigation

// ----------------------------------------
// 1. DATA FETCHING (Backend Logic)
// ----------------------------------------

// 1. Counts: Fetching total records for dashboard cards
$total_appt 	= mysqli_num_rows(mysqli_query($conn, "SELECT id FROM appointments"));
$total_staff 	= mysqli_num_rows(mysqli_query($conn, "SELECT id FROM staff"));
$total_msg 		= mysqli_num_rows(mysqli_query($conn, "SELECT id FROM contact_messages"));
$total_feedback = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM feedback")); 

// 2. Fetch Recent Appointments (Limit 5)
$recent_appts = mysqli_query($conn, "SELECT * FROM appointments ORDER BY id DESC LIMIT 5");

// 3. Fetch Recent Feedbacks (Limit 3)
$recent_feedbacks = mysqli_query($conn, "SELECT * FROM feedback ORDER BY id DESC LIMIT 3");

// NOTE: Revenue and Chart Data Logic are typically admin-only, so kept separate.
?>

<style>
/* ----------------------------------------
// STYLING (CSS)
// ---------------------------------------- */

/* Theme Variables (Admin style will be used, keeping only primary color) */
:root {
	--primary-color: #96672bff; /* Main Theme Color (Brown/Gold) */
	--light-primary: #f5f2ee; 	/* Light Background for Badges */
	--danger-color: #dc3545;
	--warning-color: #96672bff;
}

/* Custom Shortcuts Styling (Quick Action Buttons) */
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
	color: var(--primary-color);
}
.shortcut-icon {
	font-size: 28px;
	margin-bottom: 10px;
	color: var(--primary-color);
}

/* Custom Badges/Status */
.badge_btn_warning {
	background: #fff8dd;
	color: var(--warning-color);
	padding: 5px 15px;
	border-radius: 30px;
	font-size: 12px;
	font-weight: 600;
}
.badge_btn_1 {
	background: var(--light-primary);
	color: var(--primary-color);
	padding: 5px 15px;
	border-radius: 30px;
	font-size: 12px;
	font-weight: 600;
}

/* Header Background Color Adjustment */
.main_content .main_content_iner.overly_inner::before {
	background: #C69A5A !important;
}

/* Table Header Styling to match theme */
.table-dark {
	--bs-table-bg: var(--primary-color) !important;
	--bs-table-color: white !important;
	background-color: var(--primary-color) !important;
}

/* Text Colors for Stats Cards */
.text_color_1 { color: #5352ed; } 	/* Blue - Appointments */
.text_color_2 { color: #ff5e6d; } 	/* Reddish - Staff */
.text_color_3 { color: #28a745; } 	/* Green - Messages */
.text_color_4 { color: var(--warning-color); } /* Yellow - Feedback */

/* Button Styling */
.btn-primary {
	background-color: var(--primary-color) !important;
	border-color: var(--primary-color) !important;
}
.btn-warning {
	background-color: var(--warning-color) !important;
	border-color: var(--warning-color) !important;
	color: #f7f4f4ff !important;
}
</style>

<section class="main_content dashboard_part large_header_bg">
	<div class="main_content_iner overly_inner">
		<div class="container-fluid p-0 ">

			<div class="row">
				<div class="col-12">
					<div class="page_title_box d-flex align-items-center justify-content-between">
						<div class="page_title_left">
							<h3 class="f_s_30 f_w_700 text_white">Receptionist Dashboard</h3>
							<ol class="breadcrumb page_bradcam mb-0">
								<li class="breadcrumb-item"><a href="#">Home </a></li>
								<li class="breadcrumb-item active">Receptionist Dashboard</li>
							</ol>
						</div>
						<div class="page_title_right" style="display: flex; justify-content: flex-end; align-items: center;">
							<a href="../logout.php" class="btn btn-lg" style="background:black; border-color:#C69A5A; color:white; padding:10px 25px; border-radius:6px;">
								<i class="ti-power-off"></i> Log Out
							</a>
						</div>
					</div>
				</div>
			</div>

			<div class="row">

    <!-- TOTAL APPOINTMENTS -->
    <div class="col-lg-3 col-md-6 mb_20">
        <div class="white_card card_height_100 mb_20">
            <div class="white_card_body">
                <div class="single_sales d-flex justify-content-between align-items-center">
                    <div class="sales_content">
                        <h4 class="f_s_20">Total Appointments</h4>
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

    <!-- STAFF MEMBERS -->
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

    <!-- CUSTOMER QUERIES -->
    <div class="col-lg-3 col-md-6 mb_20">
        <div class="white_card card_height_100 mb_20">
            <div class="white_card_body">
                <div class="single_sales d-flex justify-content-between align-items-center">
                    <div class="sales_content">
                        <h4 class="f_s_20">Customer Queries</h4>
                        <h2 class="text_color_4"><?php echo $total_msg; ?></h2>
                    </div>
                    <div class="sales_icon">
                        <img src="https://img.icons8.com/ios-filled/50/28a745/email.png" 
                             alt="Queries" 
                             style="background:rgba(40,167,69,0.1); padding:10px; border-radius:50%; width:40px;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TOTAL FEEDBACKS -->
    <div class="col-lg-3 col-md-6 mb_20">
        <div class="white_card card_height_100 mb_20">
            <div class="white_card_body">
                <div class="single_sales d-flex justify-content-between align-items-center">
                    <div class="sales_content">
                        <h4 class="f_s_20">Total Feedbacks</h4>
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
					<a href="view2_appointments.php" class="shortcut-btn">
						<i class="ti-calendar shortcut-icon"></i>
						<span>Bookings</span>
					</a>
				</div>
				<div class="col-lg-2 col-md-4 col-6 mb-3">
					<a href="view2_staff.php" class="shortcut-btn">
						<i class="ti-user shortcut-icon"></i>
						<span>View Staff</span>
					</a>
				</div>
				<div class="col-lg-2 col-md-4 col-6 mb-3">
					<a href="view2_feedback.php" class="shortcut-btn">
						<i class="ti-comment-alt shortcut-icon"></i>
						<span>Feedbacks</span>
					</a>
				</div>
				<div class="col-lg-2 col-md-4 col-6 mb-3">
					<a href="view_contact.php" class="shortcut-btn">
						<i class="ti-email shortcut-icon"></i>
						<span>Queries</span>
					</a>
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
								<a href="view2_appointments.php" class="btn btn-sm btn-primary">View All</a>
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
								<a href="view2_feedback.php" class="btn btn-sm btn-warning">View All</a>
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
											 </span>
										</span>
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