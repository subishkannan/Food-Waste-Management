<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

// Get user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, email, phone, address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Get user donations
$stmt = $conn->prepare("SELECT id, food_type, quantity, status, created_at FROM donations WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$donations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Keep your existing head content -->
    <title>Profile - Food Donate</title>
</head>
<body>
    <!-- Keep your existing header -->
    
    <div class="profile-container">
        <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?></h2>
        
        <div class="profile-info">
            <h3>Your Information</h3>
            <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
            <p>Phone: <?php echo htmlspecialchars($user['phone']); ?></p>
            <p>Address: <?php echo htmlspecialchars($user['address']); ?></p>
        </div>
        
        <div class="donation-history">
            <h3>Your Donations</h3>
            <?php if (count($donations) > 0): ?>
                <table>
                    <tr>
                        <th>Food Type</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                    <?php foreach ($donations as $donation): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($donation['food_type']); ?></td>
                        <td><?php echo htmlspecialchars($donation['quantity']); ?></td>
                        <td><?php echo htmlspecialchars($donation['status']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($donation['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>You haven't made any donations yet.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Keep your existing footer -->
</body>
</html>