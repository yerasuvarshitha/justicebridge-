<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

$message = '';
$error = '';

// DELETE USER
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='user'");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "User deleted successfully.";
    } else {
        $error = "Failed to delete user.";
    }
}

// FETCH USERS (ONLY NORMAL USERS)
function getUsers($conn) {
    $sql = "SELECT id, name, email, phone, created_at 
            FROM users 
            WHERE role = 'user' 
            ORDER BY created_at DESC";

    $result = $conn->query($sql);

    $users = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
    return $users;
}

$users = getUsers($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>
<style>
body { font-family: Arial; background:#f4f9f4; }
.container { padding:20px; }
table { width:100%; background:white; border-collapse: collapse; }
th, td { padding:10px; border-bottom:1px solid #ddd; }
th { background:#eee; }
.btn { padding:5px 10px; text-decoration:none; color:white; border-radius:5px; }
.btn-danger { background:red; }
.alert { padding:10px; margin-bottom:10px; }
.success { background:#d1fae5; }
.error { background:#fee2e2; }
</style>
</head>
<body>

<div class="container">
    <h2>Manage Users (Citizens)</h2>

    <?php if ($message): ?>
        <div class="alert success"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Registered</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?php echo htmlspecialchars($u['name']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo htmlspecialchars($u['phone'] ?? 'N/A'); ?></td>
                    <td><?php echo $u['created_at']; ?></td>
                    <td>
                        <a class="btn btn-danger" 
                           href="?delete=<?php echo $u['id']; ?>" 
                           onclick="return confirm('Delete this user?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No users found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>