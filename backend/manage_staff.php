<?php
include "../db_connect.php"; 

// -----------------------------
// DELETE STAFF (via AJAX)
// -----------------------------
if (isset($_GET['ajax_delete'])) {
    $id = (int)$_GET['ajax_delete'];
    $response = ['success' => false, 'message' => ''];
    
    if ($id > 0) {
        if (mysqli_query($conn, "DELETE FROM staff WHERE id='$id'")) {
            $response['success'] = true;
            $response['message'] = 'Staff Deleted Successfully!';
        } else {
            $response['message'] = 'Delete failed: ' . mysqli_error($conn);
        }
    } else {
        $response['message'] = 'Invalid ID';
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// -----------------------------
// ADD STAFF
// -----------------------------
if (isset($_POST['add_staff'])) {
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    $salary     = (int)$_POST['salary'];
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $shift      = mysqli_real_escape_string($conn, $_POST['shift']);
    $role       = mysqli_real_escape_string($conn, $_POST['role']);

    mysqli_query($conn,
        "INSERT INTO staff (name, email, phone, salary, experience, shift, role)
         VALUES ('$name', '$email', '$phone', '$salary', '$experience', '$shift', '$role')"
    );

    echo "<script>alert('Staff Added!'); window.location='manage_staff.php';</script>";
    exit;
}

// -----------------------------
// UPDATE STAFF
// -----------------------------
if (isset($_POST['update_staff'])) {
    $id         = (int)$_POST['id'];
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    $salary     = (int)$_POST['salary'];
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $shift      = mysqli_real_escape_string($conn, $_POST['shift']);
    $role       = mysqli_real_escape_string($conn, $_POST['role']);

    if ($id > 0) {
        mysqli_query($conn,
            "UPDATE staff SET 
                name='$name',
                email='$email',
                phone='$phone',
                salary='$salary',
                experience='$experience',
                shift='$shift',
                role='$role'
            WHERE id='$id'"
        );
    }

    echo "<script>alert('Staff Updated!'); window.location='manage_staff.php';</script>";
    exit;
}

// -----------------------------
// FETCH ALL STAFF
// -----------------------------
$staff_res = mysqli_query($conn, "SELECT * FROM staff ORDER BY id DESC");

include 'header.php';
?>

<style>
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
    .custom-btn-edit { background: #007bff; color: white; padding: 4px 8px; font-size: 12px; border-radius: 4px; border: 1px solid transparent; }
    .custom-btn-edit:hover { background: #0056b3; }
    .custom-btn-delete { background: #dc3545; color: white; padding: 4px 8px; font-size: 12px; border-radius: 4px; border: 1px solid transparent; cursor: pointer; }
    .custom-btn-delete:hover { background: #b52a37; }
    .custom-btn-primary { background: #17a2b8; color: white; border: none; }
    .custom-btn-primary:hover { background: #138496; }
    .custom-btn-success { background: #28a745; color: white; }
    .custom-btn-success:hover { background: #1e7e34; }
    .custom-input { border-radius: 4px; padding: 10px 15px; border: 1px solid #ced4da; }
    .white_box { background: #ffffff; border-radius: 8px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); border: 1px solid #e0e0e0; }
    .page-title { color: black; padding: 18px 25px; border-radius: 8px; text-align: center; margin: 0; font-size: 1.8rem; font-weight: 600; }
    .box-title { font-size: 1.25rem; font-weight: 600; color: #343a40; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #f8f9fa; }
    .btn-close-white { filter: invert(1) grayscale(100%) brightness(200%); }
    
    /* Toast notification style */
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #28a745;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        z-index: 9999;
        display: none;
        animation: slideIn 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .toast-notification.error {
        background: #dc3545;
    }
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
</style>

<section class="main_content dashboard_part large_header_bg">
    <div class="container-fluid"> 
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box mb_30">
                    <h2 class="page-title">👨‍💼 Manage Staff Directory</h2>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="white_box mb_30">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="box-title m-0">All Staff Members</h4>
                        <button class="btn custom-btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                            + Add New Staff
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped custom-table" id="staffTable">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">ID</th>
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>Salary (Rs.)</th>
                                    <th>Experience</th>
                                    <th>Shift</th>
                                    <th>Role</th>
                                    <th style="width: 140px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            if ($staff_res && mysqli_num_rows($staff_res) > 0):
                                while($s = mysqli_fetch_assoc($staff_res)) { 
                            ?>
                                <tr id="staffRow_<?= $s['id'] ?>">
                                    <td><?= $s['id'] ?></td>
                                    <td><?= htmlspecialchars($s['name']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($s['email']) ?> <br>
                                        <small class="text-muted"><?= htmlspecialchars($s['phone']) ?></small>
                                    </td>
                                    <td class="fw-bold">Rs. <?= number_format($s['salary'], 0) ?></td>
                                    <td><?= htmlspecialchars($s['experience']) ?></td>
                                    <td><?= htmlspecialchars($s['shift']) ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($s['role']) ?></span></td>
                                    <td class="text-center">
                                        <button class="btn custom-btn-edit btn-sm me-1" data-bs-toggle="modal"
                                            data-bs-target="#editModal<?= $s['id'] ?>">Edit</button>
                                            
                                        <button class="btn custom-btn-delete btn-sm" 
                                            onclick="deleteStaff(<?= $s['id'] ?>, '<?= addslashes($s['name']) ?>')">
                                            Delete
                                        </button>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal<?= $s['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $s['id'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning text-white">
                                                <h5 class="modal-title">📝 Edit Staff: <?= htmlspecialchars($s['name']) ?></h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="POST">
                                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Name:</label>
                                                        <input type="text" name="name" value="<?= htmlspecialchars($s['name']) ?>" class="form-control custom-input" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Email:</label>
                                                        <input type="email" name="email" value="<?= htmlspecialchars($s['email']) ?>" class="form-control custom-input" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Phone:</label>
                                                        <input type="text" name="phone" value="<?= htmlspecialchars($s['phone']) ?>" class="form-control custom-input" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Salary:</label>
                                                        <input type="number" name="salary" value="<?= $s['salary'] ?>" class="form-control custom-input" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Experience:</label>
                                                        <input type="text" name="experience" value="<?= htmlspecialchars($s['experience']) ?>" class="form-control custom-input" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Shift:</label>
                                                        <select name="shift" class="form-control custom-input" required>
                                                            <option <?= ($s['shift']=="Morning")?'selected':'' ?>>Morning</option>
                                                            <option <?= ($s['shift']=="Evening")?'selected':'' ?>>Evening</option>
                                                            <option <?= ($s['shift']=="Night")?'selected':'' ?>>Night</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Role:</label>
                                                        <select name="role" class="form-control custom-input" required>
                                                            <option <?= ($s['role']=="Stylist")?'selected':'' ?>>Stylist</option>
                                                            <option <?= ($s['role']=="Receptionist")?'selected':'' ?>>Receptionist</option>
                                                            <option <?= ($s['role']=="Cleaner")?'selected':'' ?>>Cleaner</option>
                                                            <option <?= ($s['role']=="Manager")?'selected':'' ?>>Manager</option>
                                                        </select>
                                                    </div>
                                                    <button class="btn custom-btn-success w-100 mt-3" name="update_staff">Update</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } 
                            else:
                            ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 20px; font-weight: 500; color: #6c757d;">No staff members found.</td>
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
if (isset($conn)) {
    mysqli_close($conn); 
}
include 'footer.php';
?>
</section>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header custom-btn-primary text-white">
                <h5 class="modal-title" id="addModalLabel">➕ Add New Staff Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Name:</label>
                        <input type="text" name="name" class="form-control custom-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email:</label>
                        <input type="email" name="email" class="form-control custom-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Phone:</label>
                        <input type="text" name="phone" class="form-control custom-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Salary (Rs.):</label>
                        <input type="number" name="salary" class="form-control custom-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Experience:</label>
                        <input type="text" name="experience" class="form-control custom-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Shift:</label>
                        <select name="shift" class="form-control custom-input" required>
                            <option value="">-- Select Shift --</option>
                            <option>Morning</option>
                            <option>Evening</option>
                            <option>Night</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Role:</label>
                        <select name="role" class="form-control custom-input" required>
                            <option value="">-- Select Role --</option>
                            <option>Stylist</option>
                            <option>Receptionist</option>
                            <option>Cleaner</option>
                            <option>Manager</option>
                        </select>
                    </div>
                    <button class="btn custom-btn-primary w-100 mt-3" name="add_staff">Add Staff</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div id="toastMsg" class="toast-notification"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Delete Staff Function - AJAX based (No page refresh, instant delete)
function deleteStaff(id, name) {
    if (confirm(`Delete staff member: ${name}?`)) {
        // Show loading state on button
        const btn = event.target;
        const originalText = btn.innerHTML;
        btn.innerHTML = '⏳ Deleting...';
        btn.disabled = true;
        
        // AJAX call to delete
        fetch(`manage_staff.php?ajax_delete=${id}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the row from table
                const row = document.getElementById(`staffRow_${id}`);
                if (row) {
                    row.style.opacity = '0';
                    setTimeout(() => {
                        row.remove();
                    }, 300);
                }
                showToast(data.message, 'success');
                
                // Check if table is empty, show "No staff" message
                const tbody = document.querySelector('#staffTable tbody');
                if (tbody && tbody.children.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 20px; font-weight: 500; color: #6c757d;">No staff members found.</td></tr>';
                }
            } else {
                showToast(data.message || 'Delete failed!', 'error');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Network error! Please try again.', 'error');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
}

// Toast notification function
function showToast(message, type = 'success') {
    const toast = document.getElementById('toastMsg');
    toast.textContent = message;
    toast.className = `toast-notification ${type}`;
    toast.style.display = 'block';
    
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => {
            toast.style.display = 'none';
            toast.style.opacity = '1';
        }, 300);
    }, 3000);
}

// Auto-hide modals after form submit (optional, but keeps UX smooth)
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function() {
        // Show loading state if needed
        const btn = this.querySelector('button[type="submit"]');
        if (btn) {
            btn.innerHTML = '⏳ Processing...';
            btn.disabled = true;
        }
    });
});
</script>
