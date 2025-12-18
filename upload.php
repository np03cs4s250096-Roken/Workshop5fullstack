<?php
include 'includes/header.php';


function uploadPortfolioFile($file) {
$allowed = ['pdf', 'jpg', 'png'];
$maxSize = 2 * 1024 * 1024;


$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));


if (!in_array($ext, $allowed)) {
throw new Exception('Invalid file type');
}


if ($file['size'] > $maxSize) {
throw new Exception('File size exceeds 2MB');
}


if (!is_dir('uploads')) {
throw new Exception('Upload directory not found');
}


$newName = 'portfolio_' . time() . '.' . $ext;
$destination = 'uploads/' . $newName;


if (!move_uploaded_file($file['tmp_name'], $destination)) {
throw new Exception('File upload failed');
}


return $newName;
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
try {
$fileName = uploadPortfolioFile($_FILES['portfolio']);
echo "<p style='color:green'>File uploaded: $fileName</p>";
} catch (Exception $e) {
echo "<p style='color:red'>Error: {$e->getMessage()}</p>";
}
}
?>


<h3>Upload Portfolio</h3>
<form method="post" enctype="multipart/form-data">
<input type="file" name="portfolio"><br><br>
<button type="submit">Upload</button>
</form>


<?php include 'includes/footer.php'; ?>