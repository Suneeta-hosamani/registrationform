<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = htmlspecialchars($_POST['fullname'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $gender = htmlspecialchars($_POST['gender'] ?? '');
    $address = htmlspecialchars($_POST['address'] ?? '');

    if ($fullname && $email && $phone && $gender && $address) {
        echo "
        <h2>✅ Application Submitted Successfully!</h2>
        <p><strong>Name:</strong> $fullname</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Gender:</strong> $gender</p>
        <p><strong>Address:</strong> $address</p>
        ";
    } else {
        echo "<p style='color:red;'>⚠️ Please fill all the fields!</p>";
    }
} else {
    echo "<p style='color:red;'>Invalid Request!</p>";
}
?>
