<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
</head>
<body>

<h2>Contact / Enquiry Form</h2>

<form action="save_enquiry.php" method="POST">

    <label>Name:</label><br>
    <input type="text" name="name" required>
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone">
    <br><br>

    <label>Subject:</label><br>
    <input type="text" name="subject">
    <br><br>

    <label>Message:</label><br>
    <textarea name="message" rows="5" required></textarea>
    <br><br>

    <button type="submit">Submit Enquiry</button>

</form>

</body>
</html>