<?php
require_once 'db.php';
$page_title = "Contact Us | Legal Help Portal";
$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $query_type = $conn->real_escape_string($_POST['query_type']);
    $message = $conn->real_escape_string($_POST['message']);
    
    $sql = "INSERT INTO contact_messages (name, email, query_type, message) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $query_type, $message);
    
    if ($stmt->execute()) {
        $success = "Thank you! We'll get back to you within 48 hours.";
    } else {
        $error = "Something went wrong. Please try again.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/forms.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'components/navbar.php'; ?>
    
    <main class="container">
        <section class="contact-wrapper">
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <p><i class="fas fa-envelope"></i> help@legalportal.org</p>
                <p><i class="fas fa-phone-alt"></i> +1 (800) 555-LEGAL</p>
                <p><i class="fas fa-map-marker-alt"></i> 123 Justice Lane, Legal District</p>
                <div class="social">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                </div>
            </div>
            <div class="contact-form">
                <h2>Send a Message</h2>
                <?php if($success): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email Address" required>
                    <select name="query_type" required>
                        <option value="Legal Query">Legal Query</option>
                        <option value="Technical Support">Technical Support</option>
                        <option value="Partnership">Partnership</option>
                    </select>
                    <textarea name="message" rows="5" placeholder="Your message..." required></textarea>
                    <button type="submit" class="btn btn-primary">Send <i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </section>
    </main>
    
    <?php include 'components/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>