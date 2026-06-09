<?php
// Include database connection and start session
include '../includes/db.php';

// Initialize variables
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $whatsapp = trim($_POST['whatsapp']);
    $telegram = trim($_POST['telegram']);
    $facebook = trim($_POST['facebook']);
    $twitter = trim($_POST['twitter']);

    // Validate inputs (add more validation if needed)
    if (empty($whatsapp)) {
        $error = 'WhatsApp  required!';
    } else {
        $query = "UPDATE social_links SET whatsapp = ?, telegram = ?, facebook = ?, twitter = ? WHERE id = 1";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ssss', $whatsapp, $telegram, $facebook, $twitter);

        if ($stmt->execute()) {
            $success = 'Social links updated successfully!';
        } else {
            $error = 'Failed to update social links. Please try again.';
        }
    }
}

// Fetch current social links
$query = "SELECT * FROM social_links WHERE id = 1";
$result = $conn->query($query);
$currentLinks = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Social Links</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Update Social Media Links</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</label>
                <input type="url" id="whatsapp" name="whatsapp" class="form-control" 
                       value="<?php echo htmlspecialchars($currentLinks['whatsapp']); ?>">
            </div>

            <div class="form-group">
                <label for="telegram"><i class="fab fa-telegram"></i> Telegram</label>
                <input type="url" id="telegram" name="telegram" class="form-control" 
                       value="<?php echo htmlspecialchars($currentLinks['telegram']); ?>">
            </div>

            <div class="form-group">
                <label for="facebook"><i class="fab fa-facebook"></i> Facebook</label>
                <input type="url" id="facebook" name="facebook" class="form-control" 
                       value="<?php echo htmlspecialchars($currentLinks['facebook']); ?>">
            </div>

            <div class="form-group">
                <label for="twitter"><i class="fab fa-twitter"></i> Twitter</label>
                <input type="url" id="twitter" name="twitter" class="form-control" 
                       value="<?php echo htmlspecialchars($currentLinks['twitter']); ?>">
            </div>

            <button type="submit" class="btn btn-primary">Update Links</button>
        </form>
    </div>
</body>
</html>
