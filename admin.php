<?php
session_start();

// Protect page
if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}

require "config.php";

// Handle delete
if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];
    if ($id > 0) {
        $conn->query("DELETE FROM alerts WHERE id = $id");
    }
    header("Location: admin.php");
    exit;
}

// Fetch alerts
$result = $conn->query("SELECT * FROM alerts ORDER BY id DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Admin – Alerts</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .admin-header{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:16px;
    }
    .admin-info{font-size:14px;color:#555;}
    table.alert-table{
      width:100%;
      border-collapse:collapse;
      margin-top:8px;
      font-size:14px;
    }
    table.alert-table th, table.alert-table td{
      padding:10px 12px;
      border-bottom:1px solid #f1d9ff;
      text-align:left;
    }
    table.alert-table th{
      font-weight:600;
      color:#6f2dbd;
      background:#faf3ff;
    }
    table.alert-table tr:hover{
      background:#fff7ff;
    }
    .badge{
      display:inline-block;
      padding:2px 8px;
      border-radius:999px;
      font-size:11px;
      background:#f3e8ff;
      color:#6f2dbd;
    }
    .logout-btn{
      padding:6px 14px;
      border-radius:999px;
      border:none;
      cursor:pointer;
      background:#fce1ff;
      color:#6f2dbd;
      font-weight:500;
    }
    .logout-btn:hover{
      background:#f9c8ff;
    }
    .del-link{
      color:#d32f2f;
      font-size:13px;
      text-decoration:none;
    }
    .del-link:hover{
      text-decoration:underline;
    }
  </style>
</head>
<body>
  <div class="container">

    <header class="admin-header">
      <div>
        <h2>Admin • Alerts</h2>
        <div class="admin-info">
          Logged in as <span class="badge">admin</span>
        </div>
      </div>
      <form method="post" action="admin_logout.php">
        <button type="submit" class="logout-btn">Logout</button>
      </form>
    </header>

    <section class="card">
      <h3>Recent SOS Alerts</h3>

      <div style="overflow-x:auto;margin-top:10px;">
        <table class="alert-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Phone</th>
              <th>Location</th>
              <th>Message</th>
              <th>Time</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?php echo (int)$row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                <td style="max-width:220px;word-wrap:break-word;">
                  <?php if (!empty($row["location"])): ?>
                    <a href="<?php echo htmlspecialchars($row["location"]); ?>" target="_blank">
                      Open Map
                    </a>
                  <?php else: ?>
                    —
                  <?php endif; ?>
                </td>
                <td style="max-width:260px;word-wrap:break-word;">
                  <?php echo nl2br(htmlspecialchars($row["message"])); ?>
                </td>
                <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
                <td>
                  <a class="del-link"
                     href="admin.php?delete=<?php echo (int)$row["id"]; ?>"
                     onclick="return confirm('Delete this alert?');">
                    Delete
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7">No alerts yet.</td>
            </tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

  </div>
</body>
</html>
