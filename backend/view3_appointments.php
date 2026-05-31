<?php
include "../db_connect.php";

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id > 0) mysqli_query($conn, "DELETE FROM appointments WHERE id='$id'");
    echo "<script>alert('Deleted!'); window.location='view3_appointments.php';<\/script>";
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
    echo "<script>alert('Updated!'); window.location='view3_appointments.php';<\/script>";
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

include 'header3.php';
?>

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
    <h2 class="pg-title">📅 My Appointments</h2>
    <p class="pg-sub">View your assigned appointments</p>
    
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
            <a href="view3_appointments.php" class="btn-r">✕ Reset</a>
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
                    <td style="font-size:12px;"><span class="stylist-tag"><?= htmlspecialchars($a['stylist']) ?></span></td>
                    <td><?php if($st==='confirmed'): ?><span class="bc">✅ Confirmed</span><?php elseif($st==='cancelled'): ?><span class="bx">❌ Cancelled</span><?php else: ?><span class="bp">⏳ Pending</span><?php endif; ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="8" style="text-align:center;padding:35px;color:#bbb;">No appointments found.</td></tr>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>