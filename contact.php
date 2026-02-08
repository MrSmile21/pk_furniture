<?php
require_once 'includes/db_connect.php';
$pageTitle = 'Contact Us';

$msg = '';
$msgClass = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO inquiries (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

        if ($stmt->execute()) {
            $msg = "Thank you! Your message has been sent. We will contact you shortly.";
            $msgClass = "success";
        } else {
            $msg = "Error sending message: " . $stmt->error;
            $msgClass = "error";
        }
        $stmt->close();
    } else {
        $msg = "Please fill in all required fields.";
        $msgClass = "error";
    }
}

include 'includes/header.php';
?>

<div style="background: #f8f9fa; padding: 40px 0; margin-bottom: 40px;">
    <div class="container">
        <h1>Contact Us</h1>
        <p style="color: #666;">Get in touch with us for inquiries and quotes</p>
    </div>
</div>

<div class="container" style="margin-bottom: 80px;">

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 50px;">

        <!-- Contact Info -->
        <div>
            <h3 style="margin-bottom: 25px;">Contact Information</h3>

            <div style="margin-bottom: 30px;">
                <h4 style="font-size: 1.1rem; margin-bottom: 10px; color: var(--primary-color);">Address</h4>
                <p>PK Furniture,<br>New Town, Kolonna,<br>Embilipitiya, Sri Lanka</p>
            </div>

            <div style="margin-bottom: 30px;">
                <h4 style="font-size: 1.1rem; margin-bottom: 10px; color: var(--primary-color);">Phone / WhatsApp</h4>
                <p><i class="fas fa-phone-alt"></i> Hotline: <a href="tel:+94452260248">+94 45 2260 248</a></p>
                <p><i class="fab fa-whatsapp"></i> WhatsApp: <a href="https://wa.me/94779552230">+94 77 955 2230</a></p>
            </div>

            <div style="margin-bottom: 30px;">
                <h4 style="font-size: 1.1rem; margin-bottom: 10px; color: var(--primary-color);">Email</h4>
                <p><a href="mailto:info@pkfurniture.com">info@pkfurniture.com</a></p>
            </div>

            <h4 style="font-size: 1.1rem; margin-bottom: 15px; color: var(--primary-color);">Find Us Here</h4>
            <div style="width: 100%; height: 250px; background: #eee; border-radius: 8px; overflow: hidden;">
                <!-- Google Map Placeholder -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126907.05437172814!2d80.686641884488!3d6.284241682862895!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae1444df46f5555%3A0xc647161e1b5f63d!2sEmbilipitiya!5e0!3m2!1sen!2slk!4v1655112345678!5m2!1sen!2slk"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>

        <!-- Contact Form -->
        <div style="background: white; padding: 30px; box-shadow: var(--shadow-md); border-radius: 10px;">
            <h3 style="margin-bottom: 25px;">Send Us a Message</h3>

            <?php if (!empty($msg)): ?>
                <div
                    style="padding: 15px; margin-bottom: 20px; border-radius: 5px; background: <?php echo ($msgClass == 'success') ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo ($msgClass == 'success') ? '#155724' : '#721c24'; ?>;">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Your Name *</label>
                    <input type="text" name="name" required
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Email Address *</label>
                    <input type="email" name="email" required
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Phone Number</label>
                    <input type="text" name="phone"
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Subject</label>
                    <input type="text" name="subject"
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Message *</label>
                    <textarea name="message" rows="5" required
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit; resize: vertical;"></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
            </form>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>