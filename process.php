<?php

$errors = [];
$submitted = false;

// Αρχικοποίηση μεταβλητών
$name = '';
$surname = '';
$semester = '';
$email = '';
$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation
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

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Μη έγκυρη μορφή email.";
    }

    // Αν δεν υπάρχουν σφάλματα
    if (empty($errors)) {
        $submitted = true;

        // Εδώ μπορείς να βάλεις:
        // - αποθήκευση σε βάση
        // - αποστολή email
    }
}

// Επιστροφή πίσω στη φόρμα
include 'form.php';