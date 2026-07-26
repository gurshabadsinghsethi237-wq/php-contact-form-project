<?php
$pageTitle = "About Us";
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $pageTitle; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f4f4; }
        h1 { color: #333; }
        nav { margin: 20px 0; }
        nav a { margin-right: 15px; text-decoration: none; color: #0066cc; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        .content { background: white; padding: 20px; border-radius: 8px; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
    <div class="content">
        <h1>About This Website</h1>
        <p>This website was built as a learning project to practice PHP, Apache, and web development basics using XAMPP.</p>
        <p>It includes a homepage, this about page, and a contact page — all connected with a shared navigation menu.</p>
    </div>
</body>
</html>