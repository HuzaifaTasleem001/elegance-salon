<?php
include '../db_connect.php'; 

// -----------------------------
// DELETE MESSAGE LOGIC
// -----------------------------
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $delete_query = "DELETE FROM contact_messages WHERE id = '$delete_id'";
    
    if (mysqli_query($conn, $delete_query)) {
        // Updated to English
        echo "<script>alert('Message deleted successfully!'); window.location.href='manage_contact.php';</script>";
    } else {
        // Updated to English
        echo "<script>alert('Error: Message could not be deleted.');</script>";
    }
}

// -----------------------------
// FETCH MESSAGES
// -----------------------------
if ($conn) {
    // Messages ordered from new to old (LATEST first)
    $messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
} else {
    $messages = false;
}

include 'header.php';
?>

<style>
    /* Table Styling */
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
        background: #C69A5A !important; 
        color: white;
        padding: 8px 6px;
        text-align: left;
        font-weight: 700;
        vertical-align: middle;
        white-space: nowrap;
    }
    .custom-table td {
        padding: 6px 6px; 
        vertical-align: middle;
    }
    
    /* Delete Button Styling */
    .btn-delete {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 11px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
    }
    .btn-delete:hover {
        background-color: #bd2130;
        color: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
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
    .msg-content {
        max-width: 300px;
        word-wrap: break-word;
        font-size: 0.95rem;
    }
</style>


<section class="main_content dashboard_part large_header_bg">
    <div class="container-fluid"> 

        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box mb_30">
                    <br>
                    <h2 class="page-title">📧 Contact Messages Management</h2>
                </div>
            </div>
        </div>
        
        <div class="row mt-2">
            <div class="col-lg-12">
                <div class="white_box mb_30">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="box-title m-0">All Received Contact Messages</h4>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped custom-table align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">ID</th>
                                    <th style="width: 130px;">Sender</th>
                                    <th style="width: 180px;">Email</th>
                                    <th>Subject</th>
                                    <th style="min-width: 250px;">Message</th>
                                    <th style="width: 120px;">Date/Time</th>
                                    <th style="width: 80px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            if($messages && mysqli_num_rows($messages) > 0) {
                                while($row = mysqli_fetch_assoc($messages)): 
                            ?>
                            <tr>
                                <td class="text-center"><?= $row['id'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($row['name']) ?></td>
                                <td>
                                    <a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($row['email']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($row['subject']) ?></td>
                                <td class="msg-content">
                                    <?= nl2br(htmlspecialchars($row['message'])) ?>
                                </td>
                                <td class="text-center">
                                    <?= date('d M Y', strtotime($row['created_at'])) ?>
                                    <br>
                                    <small class="text-muted"><?= date('h:i A', strtotime($row['created_at'])) ?></small>
                                </td>
                                <td class="text-center">
                                    <a href="?delete_id=<?= $row['id'] ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Are you sure you want to delete this message?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            } else {
                                // Updated to English
                                echo "<tr><td colspan='7' class='text-center py-4 text-muted'>No contact messages found.</td></tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> 

<?php
if (isset($conn)) {
    mysqli_close($conn); 
}
include 'footer.php';
?>