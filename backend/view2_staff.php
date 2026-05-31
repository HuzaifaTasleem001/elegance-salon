<?php

include "../db_connect.php"; 

// -----------------------------
// FETCH ALL STAFF (READ ONLY)
// -----------------------------
$staff_res = mysqli_query($conn, "SELECT * FROM staff ORDER BY id DESC");

// THEME INCLUDES AND STYLING
// ---------------------------------------------------

include 'header2.php';
?>

<style>
    /* Theme Color */
    :root {
        --primary-color: #C69A5A; /* Golden Theme */
        --success-color: #28a745;
        --danger-color: #dc3545;
        --info-color: #17a2b8;
    }

    /* Table Styling for better fit */
    .custom-table {
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
        width: 100%;
        font-size: 13px;
    }
    .custom-table th {
        /* Using theme color */
        background: var(--primary-color) !important; 
        color: white;
        padding: 10px 8px; /* Increased padding for better look */
        text-align: left;
        font-weight: 700;
        vertical-align: middle;
        white-space: nowrap;
    }
    .custom-table td {
        padding: 8px 8px; 
        vertical-align: middle;
    }
    .custom-table tr:nth-child(even) {
        background-color: #f8f9fa; /* Alternate row color */
    }
    
    /* Box and Title Styling */
    .white_box { 
        background: #ffffff; 
        border-radius: 8px; 
        padding: 30px; 
        box-shadow: 0 5px 15px rgba(0,0,0,0.08); 
        border: 1px solid #e0e0e0; 
    }
    .page-title { 
        color: black; 
        padding: 18px 25px; 
        border-radius: 8px; 
        text-align: center; 
        margin: 0; 
        font-size: 1.8rem; 
        font-weight: 600; 
    }
    .box-title { 
        font-size: 1.25rem; 
        font-weight: 600; 
        color: #343a40; 
        margin-bottom: 20px; 
        padding-bottom: 10px; 
        border-bottom: 2px solid #f8f9fa; 
    }
</style>


<section class="main_content dashboard_part large_header_bg">
    <div class="container-fluid"> 

        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box mb_30">
                    <br>
                    <h2 class="page-title">📖 Staff Directory</h2>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="white_box mb_30">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="box-title m-0">All Staff Members Information</h4>
                        </div>

                    <div class="table-responsive">
                        <table class="table custom-table">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">ID</th>
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>Salary (Rs.)</th>
                                    <th>Experience</th>
                                    <th>Shift</th>
                                    <th>Role</th>
                                    </tr>
                            </thead>
                            <tbody>
                            <?php 
                            // Data Fetching
                            if ($staff_res && mysqli_num_rows($staff_res) > 0):
                                while($s = mysqli_fetch_assoc($staff_res)) { 
                            ?>
                            <tr>
                                <td><?= $s['id'] ?></td>
                                <td><span class="fw-bold"><?= htmlspecialchars($s['name']) ?></span></td>
                                <td>
                                    <?= htmlspecialchars($s['email']) ?> <br>
                                    <small class="text-muted"><?= htmlspecialchars($s['phone']) ?></small>
                                </td>
                                <td class="fw-bold">Rs. <?= number_format($s['salary'], 0) ?></td>
                                <td><?= htmlspecialchars($s['experience']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($s['shift']) ?></span></td>
                                <td><span class="badge" style="background-color: var(--primary-color); color: white;"><?= htmlspecialchars($s['role']) ?></span></td>
                                </tr>

                            <?php } 
                            else:
                            ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 20px; font-weight: 500; color: #6c757d;">No staff members found.</span></td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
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

// Include footer (Should include Bootstrap JS)
include 'footer.php';
?>
</section>