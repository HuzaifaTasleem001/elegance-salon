<?php 

include "../db_connect.php";

if(isset($_POST['add_service'])){
    // Sanitize input for security (good practice)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    // Check if the name field is not empty
    if (!empty($name)) {
        mysqli_query($conn, "INSERT INTO services (name) VALUES ('$name')");
    }
    header("Location: manage_service.php");
    exit();
}

// UPDATE SERVICE
if(isset($_POST['update_service'])){
    $id = (int)$_POST['service_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    if (!empty($name) && $id > 0) {
        mysqli_query($conn, "UPDATE services SET name='$name' WHERE id=$id");
    }
    header("Location: manage_service.php");
    exit();
}

// DELETE SERVICE
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        mysqli_query($conn, "DELETE FROM services WHERE id=$id");
    }
    header("Location: manage_service.php");
    exit();
}
// --- END SERVICE LOGIC ---

// Include header file
include 'header.php';

// GET ALL SERVICES
$services = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
?>

<script>
    // LOAD DATA IN FORM WHEN EDIT CLICKED
    function editService(id, name){
        document.getElementById("service_id").value = id;
        document.getElementById("service_name").value = name;
        
        // Adjust form buttons
        document.querySelector('button[name="add_service"]').style.display = 'none';
        document.querySelector('button[name="update_service"]').style.display = 'inline-block';

        window.scrollTo({top:0, behavior:'smooth'});
    }

    // Initial button state setting
    document.addEventListener('DOMContentLoaded', function() {
        const serviceIdInput = document.getElementById("service_id");
        const updateBtn = document.querySelector('button[name="update_service"]');
        const addBtn = document.querySelector('button[name="add_service"]');
        
        if (updateBtn) updateBtn.style.display = 'none'; // Default hidden
    });
</script>


<section class="main_content dashboard_part large_header_bg">
    <div class="container">

        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box mb_30">
                    <h2 class="page-title">🛠️ Manage Services</h2>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-12">
                <div class="white_box mb_30 form-card">
                    <h4 class="box-title">Add or Update Service</h4>

                    <div class="alert" style="background:#fff8e1; border-left:4px solid #C69A5A; color:#856404; border-radius:6px; padding:12px 16px; margin-bottom:20px; font-size:14px;">
                        <strong>⚠️ Important:</strong> The following 6 service names are <strong>linked to frontend pages</strong> and must stay exactly as-is (case does not matter, but spelling must match):
                        <code style="background:#f5f0e8; padding:2px 6px; border-radius:3px; margin:0 3px;">Hair</code>
                        <code style="background:#f5f0e8; padding:2px 6px; border-radius:3px; margin:0 3px;">Makeup</code>
                        <code style="background:#f5f0e8; padding:2px 6px; border-radius:3px; margin:0 3px;">Massage</code>
                        <code style="background:#f5f0e8; padding:2px 6px; border-radius:3px; margin:0 3px;">Manicure</code>
                        <code style="background:#f5f0e8; padding:2px 6px; border-radius:3px; margin:0 3px;">Pedicure</code>
                        <code style="background:#f5f0e8; padding:2px 6px; border-radius:3px; margin:0 3px;">Skincare</code>
                        <br>Agar in names ko rename kiya toh website ke service pages pe cards <strong>nahi dikhenge</strong>.
                    </div>
                    
                    <form method="POST" class="p-0">
                        
                        <input type="hidden" id="service_id" name="service_id">

                        <div class="mb-3">
                            <label class="form-label">Service Name:</label>
                            <input type="text" id="service_name" name="name" class="form-control custom-input" placeholder="Enter service name" required>
                        </div>
                        
                        <button name="add_service" class="btn custom-btn-primary me-2">Add New Service</button>
                        <button name="update_service" class="btn custom-btn-success" style="display:none;">Update Service</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="white_box mb_30">
                    <h4 class="box-title">Current Services List</h4>
                    <div class="table-responsive">
                        <table class="table table-striped custom-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">ID</th>
                                    <th>Service Name</th>
                                    <th style="width: 180px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            if ($services && mysqli_num_rows($services) > 0):
                                while($s = mysqli_fetch_assoc($services)){ 
                            ?>
                            <tr>
                                <td><?= $s['id'] ?></td>
                                <td><?= htmlspecialchars($s['name']) ?></td>
                                <td>
                                    <button type="button" class="btn custom-btn-edit btn-sm me-2"
                                        onclick="editService('<?= $s['id'] ?>','<?= addslashes($s['name']) ?>')">
                                        Edit
                                    </button>

                                    <a onclick="return confirm('Delete service: <?= addslashes($s['name']) ?>?')" 
                                        href="?delete=<?= $s['id'] ?>">
                                        <button type="button" class="btn custom-btn-delete btn-sm">Delete</button>
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                } 
                            else:
                            ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; padding: 20px; font-weight: 500;">No services found.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* --- General Layout and Containers --- */
        .container {
            padding-top: 20px;
            padding-bottom: 50px; 
            max-width: 1200px;
            margin: auto;
        }

        .page-header-box {
            margin-bottom: 30px;
        }

        .page-title {
            /* background: #343a40; Darker Header Background */
            color: black;
            padding: 18px 25px;
            border-radius: 8px;
            text-align: center;
            margin: 0;
            font-size: 1.8rem;
            font-weight: 600;
            /* box-shadow: 0 4px 10px rgba(0,0,0,0.1); */
        }

        .white_box {
            background: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e0e0e0;
        }
        
        .box-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f8f9fa; /* Light separator */
        }
        
        .form-card .box-title {
            border-bottom: 1px solid #dee2e6;
        }

        /* --- Table Styling --- */
        .custom-table {
            border-collapse: separate;
            border-spacing: 0;
            border: none;
        }

        .custom-table th {
            background: #C69A5A !important; 
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
            font-weight: 700;
            vertical-align: middle;
            border: none;
        }
        
        .custom-table thead tr th:first-child { border-top-left-radius: 6px; }
        .custom-table thead tr th:last-child { border-top-right-radius: 6px; }

        .custom-table td {
            padding: 12px;
            border-bottom: 1px solid #f1f1f1; /* Softer divider */
            vertical-align: middle;
        }

        .custom-table tbody tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        .custom-table tbody tr:hover {
            background: #f0f7ff; /* Hover effect */
        }

        /* --- Form and Inputs --- */
        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 5px;
        }
        
        .form-control.custom-input {
            border-radius: 4px;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s;
        }
        
        .form-control.custom-input:focus {
            border-color: #C69A5A;
            box-shadow: 0 0 0 0.25rem rgba(198, 154, 90, 0.25);
        }

        /* --- Custom Buttons (For better contrast and standard look) --- */
        .btn {
            padding: 8px 15px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            border: 1px solid transparent;
            cursor: pointer;
        }
        .btn-sm {
            padding: 5px 10px; 
            font-size: 13px;
        }
        
        .custom-btn-primary {
            background: #007bff;
            color: white;
        }
        .custom-btn-primary:hover { background: #0056b3; }
        
        .custom-btn-success {
            background: #28a745;
            color: white;
        }
        .custom-btn-success:hover { background: #1e7e34; }

        .custom-btn-edit {
            background: #007bff; /* Edit button set to Blue */
            color: white;
        }

        .custom-btn-edit:hover { background: #0056b3; }

        .custom-btn-delete {
            background: #dc3545;
            color: white;
        }

        .custom-btn-delete:hover {
            background: #b52a37;
        }

        .me-2 {
            margin-right: 0.5rem !important;
        }
    </style>
<?php
// Close database connection
if (isset($conn)) {
    mysqli_close($conn); 
}

// Include footer
include 'footer.php';
?>
</section>