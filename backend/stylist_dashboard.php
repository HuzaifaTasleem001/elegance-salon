<?php
// PHP INCLUDES & DATABASE CONNECTION

include '../auth_stylist.php'; // Auth (keep if needed)
include '../db_connect.php'; 		
include 'header3.php'; 				

// ----------------------------------------
// 1. DATA FETCHING
// ----------------------------------------

// ONLY APPOINTMENTS + FEEDBACK LEFT
$total_appt     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM appointments"));
$total_feedback = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM feedback")); 

// 2. Recent Appointments
$recent_appts = mysqli_query($conn, "SELECT * FROM appointments ORDER BY id DESC LIMIT 5");

// 3. Recent Feedbacks
$recent_feedbacks = mysqli_query($conn, "SELECT * FROM feedback ORDER BY id DESC LIMIT 3");
?>

<style>
/* ----------------------------------------
   STYLING (Same as Before)
---------------------------------------- */
:root {
	--primary-color: #96672bff;
	--light-primary: #f5f2ee;
	--warning-color: #96672bff;
}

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
.shortcut-icon { font-size: 28px; margin-bottom: 10px; color: var(--primary-color); }

.badge_btn_1 {
	background: var(--light-primary);
	color: var(--primary-color);
	padding: 5px 15px;
	border-radius: 30px;
	font-size: 12px;
	font-weight: 600;
}

.table-dark {
	--bs-table-bg: var(--primary-color) !important;
	--bs-table-color: white !important;
	background-color: var(--primary-color) !important;
}

.text_color_1 { color: #5352ed; }
.text_color_4 { color: var(--warning-color); }

.btn-primary {
	background-color: var(--primary-color) !important;
	border-color: var(--primary-color) !important;
}
.btn-warning {
	background-color: var(--warning-color) !important;
	border-color: var(--warning-color) !important;
	color: #f5eeeeff !important;
}
.main_content_iner.overly_inner::before {
    background: #C69A5A !important;
}
</style>

<section class="main_content dashboard_part large_header_bg">
	<div class="main_content_iner overly_inner">
		<div class="container-fluid p-0 ">

			<!-- TITLE -->
			<div class="row">
				<div class="col-12">
					<div class="page_title_box d-flex align-items-center justify-content-between">
						<div class="page_title_left">
							<h3 class="f_s_30 f_w_700 text_white">Stylist Dashboard</h3>
							<ol class="breadcrumb page_bradcam mb-0">
								<li class="breadcrumb-item"><a href="#">Home</a></li>
								<li class="breadcrumb-item active">Stylist Dashboard</li>
							</ol>
						</div>
						<div class="page_title_right">
							<a href="../logout.php" class="btn btn-lg" style="background:black; border-color:#C69A5A; color:white;">
								<i class="ti-power-off"></i> Log Out
							</a>
						</div>
					</div>
				</div>
			</div>

			<!-- STATS CARDS -->
			<div class="row">

    <!-- TOTAL APPOINTMENTS -->
    <div class="col-lg-6 col-md-6 mb_20">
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

    <!-- TOTAL FEEDBACKS -->
    <div class="col-lg-6 col-md-6 mb_20">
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


			<!-- QUICK ACTIONS -->
			<div class="row mb_30">
				<div class="col-12"><h4 class="mb-3" style="font-weight:700; color:#444;">Quick Actions</h4></div>

				<div class="col-lg-3 col-md-4 col-6 mb-3">
					<a href="view3_appointments.php" class="shortcut-btn">
						<i class="ti-calendar shortcut-icon"></i>
						<span>Bookings</span>
					</a>
				</div>

				<div class="col-lg-3 col-md-4 col-6 mb-3">
					<a href="view3_feedback.php" class="shortcut-btn">
						<i class="ti-comment-alt shortcut-icon"></i>
						<span>Feedbacks</span>
					</a>
				</div>
			</div>

			<div class="row">
				<!-- RECENT APPOINTMENTS -->
				<div class="col-lg-8">
					<div class="white_card card_height_100 mb_30">
						<div class="white_card_header">
							<div class="box_header m-0">
								<h3 class="m-0">Recent Appointments</h3>
								<a href="view3_appointments.php" class="btn btn-sm btn-primary">View All</a>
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
											<td><strong><?php echo $row['customer_name']; ?></strong></td>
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

				<!-- FEEDBACK -->
				<div class="col-lg-4">
					<div class="white_card card_height_100 mb_30">
						<div class="white_card_header">
							<div class="box_header m-0">
								<h3 class="m-0">Latest Feedback</h3>
								<a href="view3_feedback.php" class="btn btn-sm btn-warning">View All</a>
							</div>
						</div>

						<div class="white_card_body">
							<div class="table-responsive">
								<table class="table p-0">
									<tbody>
										<?php while($fb = mysqli_fetch_assoc($recent_feedbacks)) { ?>
										<tr>
											<td>
												<h6 class="mb-0"><?php echo $fb['name']; ?></h6>
												<small><?php echo str_repeat("⭐", $fb['rating']); ?></small>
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

	<?php include 'footer.php'; ?>
</section>