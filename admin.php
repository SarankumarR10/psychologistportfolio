<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
  header("Location: login.php");
  exit;
}

include("db_connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Dr. Mohan Prasanna</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f0f4f8;
      margin: 0;
      padding: 0;
      color: #333;
    }
    header {
      background: #102a43;
      color: white;
      padding: 20px;
      text-align: center;
    }
    .container {
      padding: 30px;
      max-width: 900px;
      margin: auto;
    }
    .card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 30px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    h2, h3 {
      color: #334e68;
    }
    .entry {
      background: #f7fafc;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 10px;
      line-height: 1.5;
    }
    a.logout {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 15px;
      background: #e53e3e;
      color: white;
      text-decoration: none;
      border-radius: 6px;
    }
  </style>
</head>
<body>
  <header>
    <h2>Admin Dashboard</h2>
    <p>Welcome, Dr. Mohan Prasanna</p>
  </header>

  <div class="container">
    <a class="logout" href="logout.php">🚪 Logout</a>

    <div class="card">
 <h3>📅 Appointments</h3>
<?php
include("db_connection.php"); // Make sure connection is included

$appt_sql = "SELECT id, name, contact, datetime, status, email FROM appointments ORDER BY datetime DESC";
$appt_result = $conn->query($appt_sql);

function formatContact($number) {
  $number = trim($number);
  if (!str_starts_with($number, '+')) {
    if (strlen($number) == 10) {
      return '+91' . $number;
    } else {
      return '+' . ltrim($number, '0');
    }
  }
  return $number;
}

if ($appt_result->num_rows > 0) {
  while ($row = $appt_result->fetch_assoc()) {
    $formattedContact = formatContact($row['contact']);
    ?>
    <div class="entry">
      <strong>Name:</strong> <?= htmlspecialchars($row['name']) ?><br>
      <strong>Contact:</strong> <?= $formattedContact ?><br>
      <strong>Email:</strong> <?= htmlspecialchars($row['email']) ?><br>
      <strong>Date:</strong> <?= $row['datetime'] ?><br>
      <strong>Status:</strong> <?= ucfirst($row['status']) ?><br><br>

      <form method="POST" action="update_status.php" style="display:inline-block;">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="hidden" name="email" value="<?= $row['email'] ?>">
        <input type="hidden" name="name" value="<?= $row['name'] ?>">
        <input type="submit" name="action" value="Approve"
          style="background:#38a169; color:white; padding:5px 10px; border:none; border-radius:5px;">
      </form>

      <form method="POST" action="update_status.php" style="display:inline-block; margin-left:10px;">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="hidden" name="email" value="<?= $row['email'] ?>">
        <input type="hidden" name="name" value="<?= $row['name'] ?>">
        <input type="submit" name="action" value="Decline"
          style="background:#e53e3e; color:white; padding:5px 10px; border:none; border-radius:5px;">
      </form>
    </div>
    <?php
  }
} else {
  echo "<p>No appointments yet.</p>";
}
?>




    </div>

    <div class="card">
      <h3>⭐ Client Reviews</h3>
      <?php
        $rev_sql = "SELECT name, review, rating FROM reviews ORDER BY submitted_at DESC";
        $rev_result = $conn->query($rev_sql);

        if ($rev_result->num_rows > 0) {
          while ($row = $rev_result->fetch_assoc()) {
            echo "<div class='entry'><strong>Name:</strong> {$row['name']}<br><strong>Rating:</strong> " . str_repeat('★', $row['rating']) . str_repeat('☆', 5 - $row['rating']) . "<br><strong>Review:</strong> {$row['review']}</div>";
          }
        } else {
          echo "<p>No reviews yet.</p>";
        }

        $conn->close();
      ?>
    </div>
  </div>
</body>
</html>