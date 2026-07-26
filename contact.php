<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "Contact";
$message = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $msg = trim($_POST['message'] ?? '');

    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (empty($msg)) {
        $errors[] = "Message cannot be empty.";
    } elseif (strlen($msg) < 10) {
        $errors[] = "Message must be at least 10 characters long.";
    }

    if (empty($errors)) {
        try {
            $conn = new mysqli("localhost", "root", "", "mywebsite_db");

            if ($conn->connect_error) {
                throw new Exception("Could not connect to the database.");
            }

            $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
            if (!$stmt) {
                throw new Exception("Could not prepare the database statement.");
            }

            $stmt->bind_param("sss", $name, $email, $msg);

            if (!$stmt->execute()) {
                throw new Exception("Could not save your message. Please try again.");
            }

            $name_safe = htmlspecialchars($name);
            $message = "Thanks, $name_safe! Your message has been saved.";

            $stmt->close();
            $conn->close();

        } catch (Exception $e) {
            error_log("Contact form error: " . $e->getMessage());
            $errors[] = "Sorry, something went wrong on our end. Please try again later.";
        }
    }
}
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
        .content { background: white; padding: 20px; border-radius: 8px; max-width: 400px; }
        input, textarea { width: 100%; padding: 8px; margin: 6px 0 12px 0; box-sizing: border-box; }
        button { background: #0066cc; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0052a3; }
        .success { color: green; font-weight: bold; }
        .error { color: red; margin: 4px 0; }
        .error-list { background: #ffe6e6; padding: 10px 15px; border-radius: 4px; margin-bottom: 15px; }
        span.field-error { color: red; font-size: 0.85em; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
    <div class="content">
        <h1>Contact Us</h1>

        <?php if ($message): ?>
            <p class="success"><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="error-list">
                <?php foreach ($errors as $error): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="contact.php" id="contactForm" novalidate>
            <label>Name:</label>
            <input type="text" name="name" id="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            <span class="field-error" id="nameError"></span>

            <label>Email:</label>
            <input type="text" name="email" id="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            <span class="field-error" id="emailError"></span>

            <label>Message:</label>
            <textarea name="message" id="message" rows="4"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
            <span class="field-error" id="messageError"></span>

            <button type="submit">Send</button>
        </form>
    </div>

    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            let valid = true;
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();

            document.getElementById('nameError').textContent = '';
            document.getElementById('emailError').textContent = '';
            document.getElementById('messageError').textContent = '';

            if (name === '') {
                document.getElementById('nameError').textContent = 'Name is required.';
                valid = false;
            }
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === '') {
                document.getElementById('emailError').textContent = 'Email is required.';
                valid = false;
            } else if (!emailPattern.test(email)) {
                document.getElementById('emailError').textContent = 'Please enter a valid email address.';
                valid = false;
            }
            if (message === '') {
                document.getElementById('messageError').textContent = 'Message cannot be empty.';
                valid = false;
            } else if (message.length < 10) {
                document.getElementById('messageError').textContent = 'Message must be at least 10 characters.';
                valid = false;
            }
            if (!valid) e.preventDefault();
        });
    </script>
</body>
</html>