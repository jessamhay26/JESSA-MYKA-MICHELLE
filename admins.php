<?php
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include "db.php";

// Only admins can access
$user = $_SESSION['username'];
$sql = "SELECT role FROM users WHERE username='$user'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
if ($row['role'] != 'admin') {
    die("Access denied!");
}

// CREATE
if (isset($_POST['add'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username,password,role) VALUES ('$username','$password','admin')";
    mysqli_query($conn, $sql);
}

// UPDATE
if (isset($_POST['update'])) {
    $id = (int)$_POST['id']; // cast to int for safety
    $username = trim($_POST['username']);
    $sql = "UPDATE users SET username='$username' WHERE id=$id";
    mysqli_query($conn, $sql);
}

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete']; // cast to int for safety
    $sql = "DELETE FROM users WHERE id=$id";
    mysqli_query($conn, $sql);
}

// Read all admins
$result = mysqli_query($conn, "SELECT * FROM users WHERE role='admin'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Admins</title>
    <link rel="stylesheet" href="styles.css/admin.css">
</head>
<body>
<div class="content">

    <!-- Admin Management Box -->
    <div class="card">
        <h2>👤 Admin Management</h2>

        <!-- Add new admin form -->
        <form method="POST">
            <input type="text" name="username" placeholder="New Admin Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="add">Add Admin</button>
        </form>

        <!-- List of admins -->
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <input type="text" name="username" value="<?php echo htmlspecialchars($row['username']); ?>">
                        <button type="submit" name="update">Update</button>
                    </form>
                </td>
                <td>
                    <a href="admins.php?delete=<?php echo $row['id']; ?>" 
                       onclick="return confirm('Delete this admin?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>
</body>
</html>
