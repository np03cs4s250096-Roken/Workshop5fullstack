<?php
include 'includes/header.php';

/* ---------- Functions ---------- */

function formatText($text) {
    return ucwords(trim($text));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function saveStudent($name, $address, $level, $email) {
    $file = __DIR__ . '/students.txt';

    // Create file if not exists
    if (!file_exists($file)) {
        file_put_contents($file, '');
    }

    if (!is_writable($file)) {
        throw new Exception("students.txt is not writable");
    }

    $data = $name . "|" . $address . "|" . $level . "|" . $email . PHP_EOL;
    file_put_contents($file, $data, FILE_APPEND);
}

/* ---------- Form Handling ---------- */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name    = formatText($_POST['name'] ?? '');
        $address = formatText($_POST['address'] ?? '');
        $level   = formatText($_POST['level'] ?? '');
        $email   = $_POST['email'] ?? '';

        if ($name === '' || $address === '' || $level === '' || $email === '') {
            throw new Exception("All fields are required");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email address");
        }

        saveStudent($name, $address, $level, $email);

        echo "<p style='color:green'>Student added successfully</p>";
    } catch (Exception $e) {
        echo "<p style='color:red'>Error: {$e->getMessage()}</p>";
    }
}
?>

<h3>Add Student</h3>

<form method="post">
    <label>Student Name:</label><br>
    <input type="text" name="name"><br><br>

    <label>Address:</label><br>
    <input type="text" name="address"><br><br>

    <label>level:</label><br>
    <input type="text" name="level"><br><br>

    <label>Email:</label><br>
    <input type="text" name="email"><br><br>

    <button type="submit">Submit</button>
</form>

<?php include 'includes/footer.php'; ?>
