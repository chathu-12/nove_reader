<?php
include 'header.php';
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<div class="page">
    <h1>Upload content</h1>
    <form class="form" action="includes/upload.inc.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="type">Type</label>
            <select id="type" name="type" required>
                <option value="novel">Novel</option>
                <option value="short story">Short Story</option>
                <option value="magazine">Magazine</option>
                <option value="poetry">Poetry</option>
                <option value="other">Other</option>
            </select>
        </div>

        <div class="form-group" id="subgenreGroup">
            <label for="subgenre">Subgenre</label>
            <select id="subgenre" name="subgenre">
                <option value="">Select</option>
                <option value="romance">Romance</option>
                <option value="mystery">Mystery</option>
                <option value="science fiction">Science Fiction</option>
                <option value="fantasy">Fantasy</option>
                <option value="historical fiction">Historical Fiction</option>
            </select>
        </div>

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>
        </div>

        <div class="form-group">
            <label for="author">Author (optional)</label>
            <input type="text" id="author" name="author">
        </div>

        <div class="form-group">
            <label for="description">Short description</label>
            <textarea id="description" name="description" rows="4"></textarea>
        </div>

        <div class="form-group">
            <label for="file">Upload file (PDF or image)</label>
            <input type="file" id="file" name="file" accept="application/pdf,image/*" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Upload</button>
    </form>
</div>

<script>
document.getElementById('type').addEventListener('change', function(){
  var sg = document.getElementById('subgenreGroup');
  sg.style.display = (this.value === 'novel' || this.value === 'short story') ? 'block' : 'none';
});
</script>

<?php include 'footer.php'; ?>







