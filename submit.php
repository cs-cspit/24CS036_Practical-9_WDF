<?php
// Sanitize function
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if ($name && $email && $message) {
        // CSV format: Name,Email,Message
        $file = fopen("submissions.csv", "a");
        fputcsv($file, [$name, $email, $message]);
        fclose($file);

        echo "<h2>Form submitted successfully!</h2>";
        echo "<p><a href='form.html'>Back to form</a></p>";
    } else {
        echo "<h2>All fields are required!</h2>";
        echo "<p><a href='form.html'>Back to form</a></p>";
    }
} else {
    echo "<h2>Please submit the form.</h2>";
    echo "<p><a href='form.html'>Back to form</a></p>";
}
?>
