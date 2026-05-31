<?php 

include "../db_connect.php";
// GET SERVICES FOR DROPDOWN
$services_res = mysqli_query($conn, "SELECT * FROM services ORDER BY name ASC");

// ADD CARD
if(isset($_POST['add_card'])){
    // Sanitize and cast data
    $service_id = (int)$_POST['service_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];

    // IMAGE UPLOAD
    $img = $_FILES['image']['name'];
    $target_dir = "../uploads/";
    $target_file = $target_dir . basename($img);
    
    if (!empty($title) && !empty($img) && $service_id > 0) {
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

        mysqli_query($conn, 
            "INSERT INTO service_cards (service_id,title,description,price,image)
            VALUES ('$service_id','$title','$desc','$price','$img')");
    }
    
    header("Location: manage_cards.php");
    exit();
}

// UPDATE CARD
if(isset($_POST['update_card'])){
    $id = (int)$_POST['card_id'];
    $service_id = (int)$_POST['service_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];

    if ($id > 0) {
        if(!empty($_FILES['image']['name'])){
            $img = $_FILES['image']['name'];
            $target_dir = "../uploads/";
            $target_file = $target_dir . basename($img);
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

            $update = "UPDATE service_cards SET 
                         service_id='$service_id', title='$title', description='$desc', price='$price', image='$img'
                         WHERE id=$id";
        } else {
            $update = "UPDATE service_cards SET 
                         service_id='$service_id', title='$title', description='$desc', price='$price'
                         WHERE id=$id";
        }

        mysqli_query($conn, $update);
    }
    header("Location: manage_cards.php");
    exit();
}

// DELETE CARD
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        mysqli_query($conn, "DELETE FROM service_cards WHERE id=$id");
    }
    header("Location: manage_cards.php");
    exit();
}

// GET ALL CARDS (Data for the table)
$cards_res = mysqli_query($conn, 
"SELECT service_cards.*, services.name AS serviceName 
 FROM service_cards 
 JOIN services ON services.id = service_cards.service_id
 ORDER BY service_cards.id DESC");

// Include header file
include 'header.php';
?>

<script>
// LOAD DATA FOR EDIT
function editCard(id, service, title, desc, price){
    document.getElementById("card_id").value = id;
    document.getElementById("service_id").value = service;
    document.getElementById("title").value = title;
    document.getElementById("description").value = desc;
    document.getElementById("price").value = price;

    // Button visibility switch
    const addBtn = document.querySelector('button[name="add_card"]');
    const updateBtn = document.querySelector('button[name="update_card"]');
    if (addBtn) addBtn.style.display = 'none';
    if (updateBtn) updateBtn.style.display = 'inline-block';

    // Clear Button Show
    const clearBtn = document.querySelector('.clear-edit-btn');
    if (clearBtn) clearBtn.style.display = 'inline-block';

    window.scrollTo({top:0, behavior:'smooth'});
}

// Initial button state setting and Reset function
document.addEventListener('DOMContentLoaded', function() {
    const cardIdInput = document.getElementById("card_id");
    const updateBtn = document.querySelector('button[name="update_card"]');
    const addBtn = document.querySelector('button[name="add_card"]');
    const formActions = document.querySelector('.form-actions');
    
    // Hide update button initially
    if (updateBtn) updateBtn.style.display = 'none';
    
    // Clear Form Button Setup
    const clearButton = document.createElement('button');
    clearButton.textContent = 'Cancel Edit';
    clearButton.type = 'button';
    clearButton.className = 'btn custom-btn-secondary ms-2 clear-edit-btn'; // Custom class for styling
    clearButton.style.display = 'none'; // Initially hidden
    
    clearButton.onclick = function() {
        cardIdInput.value = '';
        // Assuming default value for select is the first option
        document.getElementById("service_id").selectedIndex = 0; 
        document.getElementById("title").value = '';
        document.getElementById("description").value = '';
        document.getElementById("price").value = '';
        if (updateBtn) updateBtn.style.display = 'none';
        if (addBtn) addBtn.style.display = 'inline-block';
        clearButton.style.display = 'none';
    };
    
    if (formActions) formActions.appendChild(clearButton);
});

</script>


<section class="main_content dashboard_part large_header_bg">
    <div class="container">

        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box mb_30">
                    <h2 class="page-title">🖼️ Manage Service Cards</h2>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-12">
                <form method="POST" enctype="multipart/form-data" class="white_box mb_30 form-card">
                    <h4 class="box-title">Add or Update Card Details</h4>

                    <input type="hidden" name="card_id" id="card_id">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Service:</label>
                            <select name="service_id" id="service_id" class="form-control custom-input" required>
                                <?php 
                                // Reset pointer for services dropdown
                                mysqli_data_seek($services_res, 0);
                                while($s=mysqli_fetch_assoc($services_res)){ 
                                ?>
                                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title:</label>
                            <input type="text" id="title" name="title" class="form-control custom-input" placeholder="Card Title" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description:</label>
                        <textarea id="description" name="description" class="form-control custom-input" rows="3" placeholder="Detailed description of the service card" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (Rs.):</label>
                            <input type="number" id="price" name="price" class="form-control custom-input" placeholder="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Image:</label>
                            <input type="file" name="image" class="form-control custom-input pt-2">
                            <small class="text-muted">Only upload if **adding** a new card or **changing** the image.</small>
                        </div>
                    </div>
                    
                    <div class="mt-3 form-actions">
                        <button name="add_card" class="btn custom-btn-primary">➕ Add New Card</button>
                        <button name="update_card" class="btn custom-btn-success" style="display:none;">✔️ Update Card</button>
                        </div>
                </form>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="white_box mb_30">
                    <h4 class="box-title">Current Service Cards List</h4>
                    <div class="table-responsive">
                        <table class="table table-striped custom-table">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">ID</th>
                                    <th style="width: 150px;">Service</th>
                                    <th style="width: 80px;">Image</th>
                                    <th>Title</th>
                                    <th style="width: 25%;">Description</th>
                                    <th style="width: 100px;">Price</th>
                                    <th style="width: 150px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            if ($cards_res && mysqli_num_rows($cards_res) > 0):
                                while($c=mysqli_fetch_assoc($cards_res)){ 
                            ?>
                            <tr>
                                <td><?= $c['id'] ?></td>
                                <td><?= htmlspecialchars($c['serviceName']) ?></td>
                                <td><img src="../uploads/<?= htmlspecialchars($c['image']) ?>" alt="Card Image" class="table-img"></td>
                                <td><?= htmlspecialchars($c['title']) ?></td>
                                <td><?= htmlspecialchars(substr($c['description'], 0, 80)) . (strlen($c['description']) > 80 ? '...' : '') ?></td>
                                <td class="fw-bold">Rs. <?= number_format($c['price'], 0) ?></td>
                                <td>
                                    <button type="button" class="btn custom-btn-edit btn-sm me-2"
                                        onclick="editCard(
                                            '<?= $c['id'] ?>',
                                            '<?= $c['service_id'] ?>',
                                            `<?= addslashes($c['title']) ?>`,
                                            `<?= addslashes(preg_replace('/\r?\n/', ' ', $c['description'])) ?>`, 
                                            '<?= $c['price'] ?>'
                                        )">Edit</button>

                                    <a href="?delete=<?= $c['id'] ?>" 
                                        onclick="return confirm('Delete card: <?= addslashes($c['title']) ?>?')">
                                        <button type="button" class="btn custom-btn-delete btn-sm">Delete</button>
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                } 
                            else:
                            ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 20px; font-weight: 500; color: #6c757d;">No service cards found.</td>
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
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            width: 100%;
        }

        .custom-table th {
            background: #C69A5A !important; /* Theme Accent Color */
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
        
        .table-img { 
            width: 70px; 
            height: 50px; 
            object-fit: cover;
            border-radius: 4px; 
            border: 1px solid #ddd;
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
        
        .form-actions {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #f1f1f1;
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
        
        .custom-btn-primary { /* Add Button */
            background: #007bff;
            color: white;
        }
        .custom-btn-primary:hover { background: #0056b3; }
        
        .custom-btn-success { /* Update Button */
            background: #28a745;
            color: white;
        }
        .custom-btn-success:hover { background: #1e7e34; }

        .custom-btn-edit { /* Edit Button */
            background: #007bff; 
            color: white;
        }

        .custom-btn-edit:hover { background: #0056b3; }

        .custom-btn-delete { /* Delete Button */
            background: #dc3545;
            color: white;
        }

        .custom-btn-delete:hover {
            background: #b52a37;
        }

        .custom-btn-secondary { /* Cancel Edit Button (Matches standard secondary) */
            background: #6c757d;
            color: white;
        }
        .custom-btn-secondary:hover { background: #5a6268; }

        .me-2 {
            margin-right: 0.5rem !important;
        }
        .ms-2 {
            margin-left: 0.5rem !important;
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