<?php
include "../db_connect.php";

// FETCH CONTACT MESSAGES
$messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");

// Header theme include
include 'header2.php';
?>

<style>
    /* SAME THEME COLORS */
    :root {
        --primary-color: #C69A5A; /* Golden Theme */
        --success-color: #28a745;
        --danger-color: #dc3545;
        --info-color: #17a2b8;
    }

    /* White card box (Same as staff page) */
    .white_box { 
        background: #ffffff; 
        border-radius: 8px; 
        padding: 30px; 
        box-shadow: 0 5px 15px rgba(0,0,0,0.08); 
        border: 1px solid #e0e0e0; 
    }

    /* Page Title same */
    .page-title { 
        color: black; 
        padding: 18px 25px; 
        border-radius: 8px; 
        text-align: center; 
        margin: 0; 
        font-size: 1.8rem; 
        font-weight: 600; 
    }

    /* Table style same */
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
        background: var(--primary-color) !important;
        color: white;
        padding: 10px 8px;
        text-align: left;
        font-weight: 700;
        white-space: nowrap;
    }
    .custom-table td {
        padding: 8px 8px;
        vertical-align: middle;
    }
    .custom-table tr:nth-child(even) {
        background-color: #f8f9fa;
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
                    <h2 class="page-title">📩 Contact Messages</h2>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-lg-12">
                <div class="white_box mb_30">
                    <h4 class="box-title">All Contact Messages</h4>

                    <div class="table-responsive">
                        <table class="table custom-table">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            if(mysqli_num_rows($messages) > 0):
                                while($m = mysqli_fetch_assoc($messages)):
                            ?>
                                <tr>
                                    <td><?= $m['id'] ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($m['name']) ?></td>

                                    <td>
                                        <a href="mailto:<?= htmlspecialchars($m['email']) ?>" class="text-decoration-none">
                                            <?= htmlspecialchars($m['email']) ?>
                                        </a>
                                    </td>

                                    <td><?= htmlspecialchars($m['subject']) ?></td>

                                    <td style="max-width: 300px; white-space: normal;">
                                        <?= nl2br(htmlspecialchars($m['message'])) ?>
                                    </td>

                                    <td>
                                        <?= date('d M Y', strtotime($m['created_at'])) ?><br>
                                        <small class="text-muted"><?= date('h:i A', strtotime($m['created_at'])) ?></small>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else: 
                            ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No messages found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<?php 
include 'footer.php';
?>
