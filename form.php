<?php

$name = '';
$surname = '';
$semester = '';
$email = '';
$message = '';
$errors = [];
$submitted = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Λήψη δεδομένων
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $semester = trim($_POST['semester']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Έλεγχος κενών πεδίων
    if (empty($name)) {
        $errors[] = "Το όνομα είναι υποχρεωτικό.";
    }

    if (empty($surname)) {
        $errors[] = "Το επώνυμο είναι υποχρεωτικό.";
    }

    if (empty($semester)) {
        $errors[] = "Το εξάμηνο είναι υποχρεωτικό.";
    }

    if (empty($email)) {
        $errors[] = "Το email είναι υποχρεωτικό.";
    }

    if (empty($message)) {
        $errors[] = "Το μήνυμα είναι υποχρεωτικό.";
    }

    // Έλεγχος email
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Μη έγκυρη μορφή email.";
    }

    if (empty($errors)) {
        $submitted = true;
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Φόρμα Επικοινωνίας</title>
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <div class="form-container">
        <h2>Φόρμα Επικοινωνίας</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-list">
                <h3>Σφάλματα:</h3>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif ($submitted): ?>
            <div class="success-message">
                <h3>Η φόρμα υποβλήθηκε επιτυχώς!</h3>
                <p><strong>Όνομα:</strong> <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Επώνυμο:</strong> <?php echo htmlspecialchars($surname, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Εξάμηνο:</strong> <?php echo htmlspecialchars($semester, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Μήνυμα:</strong> <?php echo nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')); ?></p>
            </div>
        <?php endif; ?>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="form-group">
                <label for="name">Όνομα</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label for="surname">Επώνυμο</label>
                <input type="text" id="surname" name="surname" value="<?php echo htmlspecialchars($surname, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label for="semester">Εξάμηνο</label>
                <select id="semester" name="semester" required>
                    <option value="">Επιλέξτε εξάμηνο</option>
                    <option value="1" <?php echo $semester === '1' ? 'selected' : ''; ?>>1ο</option>
                    <option value="2" <?php echo $semester === '2' ? 'selected' : ''; ?>>2ο</option>
                    <option value="3" <?php echo $semester === '3' ? 'selected' : ''; ?>>3ο</option>
                    <option value="4" <?php echo $semester === '4' ? 'selected' : ''; ?>>4ο</option>
                    <option value="5" <?php echo $semester === '5' ? 'selected' : ''; ?>>5ο</option>
                    <option value="6" <?php echo $semester === '6' ? 'selected' : ''; ?>>6ο</option>
                </select>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label for="message">Μήνυμα</label>
                <textarea id="message" name="message" required><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <button type="submit">Υποβολή</button>
        </form>
    </div>
</body>
</html>
