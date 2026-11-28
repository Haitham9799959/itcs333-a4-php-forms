<?php

require_once __DIR__ . '/../src/validate.php';

$name = '';
$email = '';
$message = '';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    // Validate name
    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Invalid name: must be between 2 and 60 characters.';
    }

    // Validate email
    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Invalid email address.';
    }

    // Validate message
    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Invalid message: must be between 10 and 1000 characters.';
    }

    // If there are no errors, redirect
    if (empty($errors)) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
</head>
<body>

<?php if (isset($_GET['success'])): ?>

    <h1>Success!</h1>
    <p>Your form was submitted successfully.</p>

<?php else: ?>

    <h1>Contact Form</h1>

    <form method="POST" action="">

        <label for="name">Name:</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?= htmlspecialchars($name) ?>"
        >

        <?php if (isset($errors['name'])): ?>
            <p><?= htmlspecialchars($errors['name']) ?></p>
        <?php endif; ?>

        <br><br>

        <label for="email">Email:</label>
        <input
            type="text"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email) ?>"
        >

        <?php if (isset($errors['email'])): ?>
            <p><?= htmlspecialchars($errors['email']) ?></p>
        <?php endif; ?>

        <br><br>

        <label for="message">Message:</label>
        <textarea
            id="message"
            name="message"
        ><?= htmlspecialchars($message) ?></textarea>

        <?php if (isset($errors['message'])): ?>
            <p><?= htmlspecialchars($errors['message']) ?></p>
        <?php endif; ?>

        <br><br>

        <button type="submit">Submit</button>

    </form>

<?php endif; ?>

</body>
</html>
