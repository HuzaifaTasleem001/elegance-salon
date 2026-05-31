<?php
include "../db_connect.php";
if (isset($_GET['delete_id'])) {
    $did = mysqli_real_escape_string($conn, $_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM feedback WHERE id='$did'");
    echo "<script>alert('Deleted!'); window.location=window.location.pathname;<\/script>";
    exit;
}

// ✅ Dynamic stylists from staff table
$stylists_res=mysqli_query($conn,"SELECT DISTINCT name FROM staff WHERE role='Stylist' ORDER BY name ASC");
$stylists=[];
if($stylists_res) while($r=mysqli_fetch_assoc($stylists_res)) $stylists[]=$r['name'];

$filter_stylist = $_GET['stylist'] ?? '';
$fs = $filter_stylist ? "WHERE stylist='".mysqli_real_escape_string($conn,$filter_stylist)."'" : "";
$data = mysqli_query($conn,"SELECT * FROM feedback $fs ORDER BY id DESC");

include 'header.php';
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
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
        <div>
            <h2 class="pg-title">📝 Customer Feedback</h2>
            <p class="pg-sub">View feedback — filter by stylist</p>
        </div>
        
    <form method="GET" class="filter-row mb-4">
        <div class="fi">
            <label>✂️ Stylist</label>
            <select name="stylist">
                <option value="">-- All Stylists --</option>
                <?php foreach($stylists as $sn): ?>
                    <option value="<?= htmlspecialchars($sn) ?>" <?= $filter_stylist===$sn?'selected':'' ?>><?= htmlspecialchars($sn) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="fi" style="margin-top:18px;">
            <button type="submit" class="btn-f">🔍 Filter</button>
            <?php if($filter_stylist): ?>
            <a href="manage_feedback.php" class="btn-r" style="margin-left:8px;">✕ Reset</a>
            <?php endif; ?>
        </div>
        <?php if($filter_stylist): ?>
        <div class="fi" style="margin-top:18px;">
            <span class="abadge">✂️ <?= htmlspecialchars($filter_stylist) ?></span>
        </div>
        <?php endif; ?>
    </form>
    </div>
    <div class="table-responsive">
    <table class="at">
        <thead>
            <tr>
                <th style="width:40px;">#</th>
                <th>Customer</th>
                <th>Stylist</th>
                <th style="text-align:center;width:130px;">Rating</th>
                <th>Message</th>
                <th style="width:110px;">Date</th>
                <th style='text-align:center;width:80px;'>Action</th>
            </tr>
        </thead>
        <tbody>
                <?php if($data && mysqli_num_rows($data)>0):
                  while($f=mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><strong style="color:#BF9456;"><?= $f['id'] ?></strong></td>
                    <td><div style="font-weight:700;"><?= htmlspecialchars($f['name']) ?></div><div style="color:#999;font-size:11px;"><?= htmlspecialchars($f['email']) ?></div></td>
                    <td><span class="stylist-tag"><?= htmlspecialchars($f['stylist']) ?></span></td>
                    <td style="text-align:center;"><div style="color:#ffc107;"><?= str_repeat("⭐",$f['rating']) ?></div><div style="font-size:11px;font-weight:700;color:#555;">(<?= $f['rating'] ?>/5)</div></td>
                    <td style="max-width:260px;color:#555;"><?= nl2br(htmlspecialchars($f['message'])) ?></td>
                    <td style="font-size:12px;"><?= date('Y-m-d',strtotime($f['created_at'])) ?></td>
                    <td style="text-align:center;"><a href="?delete_id=<?= $f['id'] ?>&stylist=<?= urlencode($filter_stylist) ?>" class="btn-del" onclick="return confirm('Delete?')">🗑 Delete</a></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="7" style="text-align:center;padding:35px;color:#bbb;">No feedback found.</td></tr>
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