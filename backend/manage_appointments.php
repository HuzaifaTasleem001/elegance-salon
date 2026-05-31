<?php
include "../db_connect.php";
include "../appointment_mailer.php";

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id > 0) mysqli_query($conn, "DELETE FROM appointments WHERE id='$id'");
    echo "<script>alert('Deleted!'); window.location='manage_appointments.php';<\/script>";
    exit;
}

if (isset($_GET['confirm'])) {
    $id = (int)$_GET['confirm'];
    if ($id > 0) {
        mysqli_query($conn, "UPDATE appointments SET status='confirmed' WHERE id='$id'");
        $res = mysqli_query($conn, "SELECT a.*, sc.title as service_title FROM appointments a LEFT JOIN service_cards sc ON a.card_id=sc.id WHERE a.id='$id'");
        $appt = mysqli_fetch_assoc($res);
        if ($appt) sendUserConfirmedEmail($appt['customer_name'],$appt['email'],$appt['phone'],$appt['service_title']??'Service',$appt['date'],$appt['shift'],$appt['time'],$appt['stylist']);
    }
    echo "<script>alert('✅ Confirmed! Email sent.'); window.location='manage_appointments.php';<\/script>";
    exit;
}
if (isset($_GET['cancel'])) {
    $id = (int)$_GET['cancel'];
    if ($id > 0) {
        mysqli_query($conn, "UPDATE appointments SET status='cancelled' WHERE id='$id'");
        $res = mysqli_query($conn, "SELECT a.*, sc.title as service_title FROM appointments a LEFT JOIN service_cards sc ON a.card_id=sc.id WHERE a.id='$id'");
        $appt = mysqli_fetch_assoc($res);
        if ($appt) sendUserCancelledEmail($appt['customer_name'],$appt['email'],$appt['phone'],$appt['service_title']??'Service',$appt['date'],$appt['shift'],$appt['time'],$appt['stylist']);
    }
    echo "<script>alert('❌ Cancelled! Email sent.'); window.location='manage_appointments.php';<\/script>";
    exit;
}
if (isset($_POST['update'])) {
    $id=(int)$_POST['id'];
    $name=mysqli_real_escape_string($conn,$_POST['customer_name']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $phone=mysqli_real_escape_string($conn,$_POST['phone']);
    $date=mysqli_real_escape_string($conn,$_POST['date']);
    $shift=mysqli_real_escape_string($conn,$_POST['shift']);
    $time=mysqli_real_escape_string($conn,$_POST['time_slot']);
    $stylist=mysqli_real_escape_string($conn,$_POST['stylist']);
    $message=mysqli_real_escape_string($conn,$_POST['message']);
    if ($id > 0) mysqli_query($conn,"UPDATE appointments SET customer_name='$name',email='$email',phone='$phone',date='$date',shift='$shift',time='$time',stylist='$stylist',message='$message' WHERE id='$id'");
    echo "<script>alert('Updated!'); window.location='manage_appointments.php';<\/script>";
    exit;
}

// ✅ Dynamic stylists from staff table
$stylists_res=mysqli_query($conn,"SELECT DISTINCT name FROM staff WHERE role='Stylist' ORDER BY name ASC");
$stylists=[];
if($stylists_res) while($r=mysqli_fetch_assoc($stylists_res)) $stylists[]=$r['name'];
$stylists_array=[];
foreach($stylists as $sn) $stylists_array[]=['name'=>$sn];

// Filters
$f_date    = $_GET['f_date']    ?? '';
$f_shift   = $_GET['f_shift']   ?? '';
$f_stylist = $_GET['f_stylist'] ?? '';

$where = [];
if ($f_date)    $where[] = "a.date='".mysqli_real_escape_string($conn,$f_date)."'";
if ($f_shift)   $where[] = "a.shift='".mysqli_real_escape_string($conn,$f_shift)."'";
if ($f_stylist) $where[] = "a.stylist='".mysqli_real_escape_string($conn,$f_stylist)."'";
$where_sql = $where ? "WHERE ".implode(" AND ",$where) : "";

$data = mysqli_query($conn,"SELECT a.*,c.title AS card_title,c.price AS card_price,c.image AS card_image,s.name AS service_name FROM appointments a LEFT JOIN service_cards c ON a.card_id=c.id LEFT JOIN services s ON c.service_id=s.id $where_sql ORDER BY a.id DESC");

include 'header.php';
?>
<script>
function openEditModal(id,name,email,phone,date,shift,time,stylist,msg){
    document.getElementById('edit_id').value=id;
    document.getElementById('edit_name').value=name;
    document.getElementById('edit_email').value=email;
    document.getElementById('edit_phone').value=phone;
    document.getElementById('edit_date').value=date;
    document.getElementById('edit_shift').value=shift;
    document.getElementById('edit_time').value=time;
    document.getElementById('edit_stylist').value=stylist;
    document.getElementById('edit_message').value=msg;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
<style>
.fw{background:#fff;border-radius:14px;padding:28px;box-shadow:0 3px 18px rgba(0,0,0,0.08);border:1px solid #eee;}
.pg-title{font-size:1.5rem;font-weight:700;color:#333;margin-bottom:4px;}
.pg-sub{color:#999;font-size:13px;}
.filter-row{display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
.fi select,.fi input[type=date]{border:2px solid #e0e0e0;border-radius:8px;padding:8px 13px;font-size:13px;color:#444;background:#fff;transition:border-color .2s;min-width:150px;}
.fi select:focus,.fi input[type=date]:focus{border-color:#BF9456;outline:none;}
.fi label{font-size:12px;font-weight:700;color:#888;display:block;margin-bottom:3px;}
.btn-f{background:#BF9456;color:#fff;border:none;border-radius:8px;padding:9px 18px;font-size:13px;font-weight:700;cursor:pointer;}
.btn-r{background:#f0f0f0;color:#555;border:none;border-radius:8px;padding:9px 14px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;}
.abadge{display:inline-flex;align-items:center;gap:5px;background:#fff8e1;border:1px solid #BF9456;border-radius:20px;padding:3px 10px;font-size:11px;color:#7a5a2a;font-weight:600;margin:2px;}
.at{width:100%;border-collapse:collapse;font-size:13px;}
.at thead th{background:#BF9456;color:#fff;padding:13px 12px;font-weight:700;white-space:nowrap;border:none;}
.at tbody tr{border-bottom:1px solid #f2f2f2;transition:background .2s;}
.at tbody tr:hover{background:#fffaf4;}
.at td{padding:13px 12px;vertical-align:middle;color:#444;}
.timg{width:52px;height:38px;object-fit:cover;border-radius:6px;border:1px solid #e0e0e0;}
.bp{background:#fff3cd;color:#856404;border:1px solid #ffc107;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:700;}
.bc{background:#d1f2e2;color:#0a6640;border:1px solid #28a745;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:700;}
.bx{background:#fde8ea;color:#8b1a2a;border:1px solid #dc3545;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:700;}
.stylist-tag{background:#fff8e1;color:#7a5a2a;border:1px solid #BF9456;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;}
.btn-del{background:#dc3545;color:#fff;border:none;padding:6px 13px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;text-decoration:none;}
.btn-del:hover{background:#b52a37;color:#fff;}
.btn-ed{background:#0d6efd;color:#fff;border:none;padding:6px 13px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;}
.btn-ed:hover{background:#0a58ca;}
.ac{display:flex;flex-direction:column;gap:5px;min-width:88px;}
.ac a{text-decoration:none;}
.ac button{width:100%;border:none;border-radius:6px;font-size:11px;font-weight:700;padding:6px 0;cursor:pointer;}
.b-ok{background:#28a745;color:#fff;} .b-no{background:#dc3545;color:#fff;}
.b-ed{background:#0d6efd;color:#fff;} .b-dl{background:#6c757d;color:#fff;}
.ci{border-radius:8px;padding:10px 13px;border:1px solid #ddd;font-size:14px;width:100%;}
.ci:focus{border-color:#BF9456;box-shadow:0 0 0 3px rgba(191,148,86,.15);outline:none;}
</style>
<section class="main_content dashboard_part large_header_bg" style="padding-bottom:70px;">
<div class="container-fluid">
<div class="row mt-3">
<div class="col-12">
<div class="fw">
    <h2 class="pg-title">📅 Manage Appointments</h2>
    <p class="pg-sub">Confirm/cancel appointments — email will be sent automatically</p>
    
    <!-- FILTERS -->
    <form method="GET" class="filter-row mb-4" id="filterForm">
        <div class="fi">
            <label>📅 Date</label>
            <input type="date" name="f_date" value="<?= htmlspecialchars($f_date) ?>">
        </div>
        <div class="fi">
            <label>🌅 Shift</label>
            <select name="f_shift">
                <option value="">-- Shift --</option>
                <option value="Morning" <?= $f_shift==='Morning'?'selected':'' ?>>Morning</option>
                <option value="Evening" <?= $f_shift==='Evening'?'selected':'' ?>>Evening</option>
                <option value="Night"   <?= $f_shift==='Night'  ?'selected':'' ?>>Night</option>
            </select>
        </div>
        <div class="fi">
            <label>✂️ Stylist</label>
            <select name="f_stylist">
                <option value="">-- Stylist --</option>
                <?php foreach($stylists as $sn): ?>
                    <option value="<?= htmlspecialchars($sn) ?>" <?= $f_stylist===$sn?'selected':'' ?>><?= htmlspecialchars($sn) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="fi" style="margin-top:18px;">
            <button type="submit" class="btn-f">🔍 Filter</button>
        </div>
        <?php if($f_date||$f_shift||$f_stylist): ?>
        <div class="fi" style="margin-top:18px;">
            <a href="manage_appointments.php" class="btn-r">✕ Reset</a>
        </div>
        <?php endif; ?>
    </form>
    <!-- Active Filters -->
    <?php if($f_date||$f_shift||$f_stylist): ?>
    <div style="margin-bottom:12px;">
        <?php if($f_date):    ?><span class="abadge">📅 <?= $f_date ?></span><?php endif; ?>
        <?php if($f_shift):   ?><span class="abadge">🌅 <?= $f_shift ?></span><?php endif; ?>
        <?php if($f_stylist): ?><span class="abadge">✂️ <?= htmlspecialchars($f_stylist) ?></span><?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="table-responsive">
    <table class="at">
        <thead>
            <tr>
                <th style="width:40px;">#</th>
                <th>Service</th>
                <th>Client</th>
                <th>Contact</th>
                <th>Date</th>
                <th>Shift / Time</th>
                <th>Stylist</th>
                <th>Status</th>
                <th style='text-align:center;min-width:90px;'>Actions</th>
            </tr>
        </thead>
        <tbody>
                <?php if($data && mysqli_num_rows($data)>0):
                  while($a=mysqli_fetch_assoc($data)):
                  $st=$a['status']??'pending'; ?>
                <tr>
                    <td><strong style="color:#BF9456;"><?= $a['id'] ?></strong></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <?php if(!empty($a['card_image'])): ?><img src="../uploads/<?= htmlspecialchars($a['card_image']) ?>" class="timg"><?php else: ?><img src="https://via.placeholder.com/52x38" class="timg"><?php endif; ?>
                            <div>
                                <div style="font-weight:700;font-size:12px;"><?= htmlspecialchars($a['card_title']) ?></div>
                                <div style="color:#BF9456;font-size:11px;"><?= htmlspecialchars($a['service_name']) ?></div>
                                <div style="color:#28a745;font-size:11px;font-weight:700;">Rs. <?= number_format($a['card_price'],0) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><div style="font-weight:700;"><?= htmlspecialchars($a['customer_name']) ?></div><div style="color:#999;font-size:11px;"><?= htmlspecialchars($a['email']) ?></div></td>
                    <td style="font-size:12px;"><?= htmlspecialchars($a['phone']) ?></td>
                    <td style="font-size:12px;white-space:nowrap;"><?= htmlspecialchars($a['date']) ?></td>
                    <td style="font-size:12px;"><span style="color:#0dcaf0;font-weight:600;"><?= htmlspecialchars($a['shift']) ?></span><br><span style="color:#777;"><?= htmlspecialchars($a['time']) ?></span></td>
                    <td style="font-size:12px;"><?= htmlspecialchars($a['stylist']) ?></td>
                    <td><?php if($st==='confirmed'): ?><span class="bc">✅ Confirmed</span><?php elseif($st==='cancelled'): ?><span class="bx">❌ Cancelled</span><?php else: ?><span class="bp">⏳ Pending</span><?php endif; ?></td>
                    <td>
                        <div class="ac">
                            <?php if($st==='pending'): ?>
                            <a href="?confirm=<?= $a['id'] ?>" onclick="return confirm('Confirm? Email will be sent.')"><button class="b-ok">✅ Confirm</button></a>
                            <a href="?cancel=<?= $a['id'] ?>" onclick="return confirm('Cancel? Email will be sent.')"><button class="b-no">❌ Cancel</button></a>
                            <?php endif; ?>
                            <button class="b-ed" onclick="openEditModal('<?= $a['id'] ?>',`<?= addslashes($a['customer_name']) ?>`,`<?= addslashes($a['email']) ?>`,'<?= $a['phone'] ?>','<?= $a['date'] ?>','<?= $a['shift'] ?>',`<?= addslashes($a['time']) ?>`,`<?= addslashes($a['stylist']) ?>`,`<?= addslashes(preg_replace('/\r?\n/',' ',$a['message'])) ?>`)">✏️ Edit</button>
                            <a href="?delete=<?= $a['id'] ?>" onclick="return confirm('Delete?')"><button class="b-dl">🗑 Delete</button></a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="9" style="text-align:center;padding:35px;color:#bbb;">No appointments found.</td></tr>
                <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</div>
</div>
</div>
<?php if(isset($conn)) mysqli_close($conn); include 'footer.php'; ?>
</section>
<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:14px;overflow:hidden;">
            <div class="modal-header" style="background:#BF9456;">
                <h5 class="modal-title text-white fw-bold">✏️ Edit Appointment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-semibold">Name</label><input type="text" id="edit_name" name="customer_name" class="ci" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Email</label><input type="email" id="edit_email" name="email" class="ci" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Phone</label><input type="text" id="edit_phone" name="phone" class="ci" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Date</label><input type="date" id="edit_date" name="date" class="ci" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Shift</label><select id="edit_shift" name="shift" class="ci" required><option>Morning</option><option>Evening</option><option>Night</option></select></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Time Slot</label><select id="edit_time" name="time_slot" class="ci" required><option>10:00 AM - 12:00 PM</option><option>12:00 PM - 2:00 PM</option><option>2:00 PM - 4:00 PM</option><option>4:00 PM - 6:00 PM</option><option>6:00 PM - 8:00 PM</option></select></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Stylist</label><select id="edit_stylist" name="stylist" class="ci" required><option value="">-- Select Stylist --</option><?php foreach($stylists_array as $s): ?><option value="<?= htmlspecialchars($s['name']) ?>"><?= htmlspecialchars($s['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Message</label><textarea id="edit_message" name="message" class="ci" rows="2"></textarea></div>
                        <div class="col-12 mt-2"><button class="btn w-100 text-white fw-bold py-2" name="update" style="background:#BF9456;border-radius:8px;font-size:15px;border:none;">✔️ Update</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>