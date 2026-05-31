<?php


include '../auth_admin.php';
include '../db_connect.php';
include 'header.php';

// Fetch users data from database
$sql = "SELECT id, name, email, role, created_at FROM users ORDER BY id DESC";
$res = $conn->query($sql);

// Handle if there is an error in query
if ($conn->error) {
    die("Database Query Error: " . $conn->error);
}
?>
<section class="main_content dashboard_part large_header_bg">
<div class="container">

    <h2> Manage Users</h2>

    <!-- <div class="top-links">
        <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
        <a href="create_user.php" style="background: #28a745;">➕ Add New User</a> 
    </div> -->

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        // Display data
        if ($res && $res->num_rows > 0): 
            while($row = $res->fetch_assoc()): 
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo $row['role']; ?></td>
                <td><?php echo $row['created_at']; ?></span></td>
                <td>
                    <a class="btn-edit" href="create_user.php?id=<?php echo $row['id']; ?>">Edit</a>

                    <form method="POST" action="create_user_process.php" 
                          onsubmit="return confirm('Are you sure you want to delete user: <?php echo htmlspecialchars($row['name']); ?>?');">
                        <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                </span>
            </tr>
        <?php 
            endwhile; 
        else:
        ?>
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">No users found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
</div>

<style>
    /* I have maintained your old CSS and improved it a bit */
    .container {
        width: 90%;
        max-width: 1200px; /* Slightly better look with max width */
        margin: auto;
        margin-top: 40px;
        padding-bottom: 50px; 
    }

    h2 {
        text-align: center;
        /* background: #C69A5A; */
        color: black;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .top-links {
        margin: 15px 0 30px 0;
        text-align: left; /* Better alignment */
    }

    .top-links a {
        text-decoration: none;
        background: #007bff;
        color: white;
        padding: 8px 14px;
        border-radius: 4px;
        margin-right: 10px;
        display: inline-block;
        transition: background 0.3s ease;
    }

    .top-links a:hover {
        background: #0056b3;
    }

    table {
        width: 100%;
        background: white;
        border-collapse: collapse;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
    }

    table th {
        background: #C69A5A;
        color: white;
        padding: 12px;
        text-align: left;
        font-size: 15px;
    }

    table td {
        padding: 10px;
        border-bottom: 1px solid #e5e5e5;
    }

    tr:nth-child(even) {
        background: #f8f9fa; /* Alternate row color */
    }

    tr:hover {
        background: #e9f0f9;
    }

    .footer_part {
    background: #ffffffff;
    }

    .btn-edit, .btn-delete {
        padding: 6px 10px;
        border-radius: 4px;
        text-decoration: none;
        margin: 0 2px;
        display: inline-block;
        font-size: 14px;
        cursor: pointer;
        border: none;
    }

    .btn-edit {
        background: #28a745;
        color: white;
    }

    .btn-edit:hover { background: #1e7e34; }

    .btn-delete {
        background: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background: #b52a37;
    }

    form {
        display: inline;
    }
</style>
<?php
// Close database connection
if (isset($conn)) {
    $conn->close();
}
// Include footer
include 'footer.php';
?>
</section>