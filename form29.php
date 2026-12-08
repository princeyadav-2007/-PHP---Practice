<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
</head>
<body>

    <h2>Contact Us</h2>

    <form method="POST" action="save_contact.php">

        <label>Full Name:</label><br>
        <input type="text" name="full_name" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Subject:</label><br>
        <input type="text" name="subject" required>
        <br><br>

        <label>Message:</label><br>
        <textarea name="message" rows="5" required></textarea>
        <br><br>

        <button type="submit">Send Message</button>

    </form>

</body>
</html>