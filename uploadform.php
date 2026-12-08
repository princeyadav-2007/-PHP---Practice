<!-- upload_form.php -->

<form action="upload.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="MAX_FILE_SIZE" value="2097152" />
    <label for="cover">Choose an image:</label>
    <input type="file" name="cover" id="cover" accept="image/*" required />
    <button type="submit">Upload</button>
</form>