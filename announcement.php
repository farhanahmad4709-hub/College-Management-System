<?php
// Include your database connection file
include 'includes/db_connection.php';
$announcements = [];
$message = '';
$message_type = '';

// Fetch all announcements
$query_announcements = "SELECT id, title, content, created_at FROM announcements ORDER BY created_at DESC";
$result_announcements = $connection->query($query_announcements);

if ($result_announcements) {
    while ($row = $result_announcements->fetch_assoc()) {
        $announcements[] = $row;
    }
} else {
    $message = "Error fetching announcements: " . $connection->error;
    $message_type = "error";
}

$connection->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - GDCKKK</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Specific styles for the announcement page */
        .announcement-section {
            padding: 50px 0;
            background-color: #f8f9fa;
        }
        .announcement-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .announcement-item {
            background: #fdfdfd;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .announcement-item h3 {
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 1.8em;
        }
        .announcement-item .meta {
            font-size: 0.9em;
            color: #777;
            margin-bottom: 15px;
        }
        .announcement-item p {
            color: #555;
            line-height: 1.7;
            margin-bottom: 0;
        }
        .no-announcements {
            text-align: center;
            color: #777;
            font-size: 1.2em;
            padding: 50px;
        }
    </style>
</head>
<body>
    <section class="sub-header">
        <?php include('header.php');?>
        <h1>Latest Announcements</h1>
    </section>

    <section class="announcement-section">
        <div class="announcement-container">
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($announcements)): ?>
                <div class="no-announcements">
                    <p>No announcements available at this time.</p>
                </div>
            <?php else: ?>
                <?php foreach ($announcements as $announcement): ?>
                    <div class="announcement-item">
                        <h3><?php echo htmlspecialchars($announcement['title']); ?></h3>
                        <p class="meta">Posted on <?php echo date('F j, Y, g:i a', strtotime($announcement['created_at'])); ?></p>
                        <p><?php echo nl2br(htmlspecialchars($announcement['content'])); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <?php include('footer.php');?>

    <script>
        var navLinks = document.getElementById('navLinks');
        function showMenu(){
            navLinks.style.right = "0";
        }
        function hideMenu(){
            navLinks.style.right = "-200px";
        }
    </script>
</body>
</html>