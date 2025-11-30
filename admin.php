<?php
// admin.php - Admin page to view wallet submissions
$servername = "localhost";
$username = "root"; // Change if needed
$password = "";     // Change if you have a password
$dbname = "wallet_connect";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, email, name, message, ip, created_at FROM wallet_submissions ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Wallet Submissions</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0d1b2a 0%, #1b263b 100%);
            color: #e0e6ed;
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
        }

        .admin-table {
            background: #1b263b;
            border-radius: 1.2rem;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.13);
            padding: 2.2rem 2rem 1.5rem 2rem;
            margin: 2.5rem auto;
            max-width: 900px;
        }

        table {
            width: 100%;
            border-radius: 1rem;
            overflow: hidden;
        }

        th,
        td {
            padding: 0.8rem 0.7rem;
            text-align: left;
        }

        th {
            background: #00bcd4;
            color: #fff;
            font-weight: 700;
        }

        tr:nth-child(even) {
            background: #233554;
        }

        tr:nth-child(odd) {
            background: #1b263b;
        }

        .message-cell {
            max-width: 300px;
            word-break: break-word;
        }

        @media (max-width: 600px) {
            .admin-table {
                padding: 1rem 0.2rem;
            }

            th,
            td {
                font-size: 0.95rem;
                padding: 0.5rem 0.3rem;
            }
        }
    </style>
</head>

<body>
    <div class="admin-table">
        <h2 style="text-align:center;margin-bottom:1.5rem;color:#00bcd4;">Wallet Submissions</h2>
        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this submission?');">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Name</th>
                        <th>Message</th>
                        <th>IP</th>
                        <th>Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td class="message-cell"><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                                <td><?php echo $row['ip']; ?></td>
                                <td><?php echo $row['created_at']; ?></td>
                                <td>
                                    <button type="submit" name="delete_id" value="<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center;">No submissions found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </form>
    </div>
</body>

</html>
<?php
// Handle deletion if requested
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $conn2 = new mysqli($servername, $username, $password, $dbname);
    if (!$conn2->connect_error) {
        $conn2->query("DELETE FROM wallet_submissions WHERE id = $delete_id");
        $conn2->close();
        echo '<script>window.location.reload();</script>';
        exit;
    }
}
?>