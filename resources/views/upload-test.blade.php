<form method="POST" action="/upload-test" enctype="multipart/form-data">
    @csrf
    <input type="file" name="gambar" required>
    <button type="submit">Upload</button>
</form>
