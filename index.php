<?php
session_start();
require 'validate.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $errors = [];

    foreach ($validates as $validate_name => $validate_value) {

        // Check if the field is empty
        if (!isset($_POST[$validate_name]) || trim($_POST[$validate_name]) === '') {
            $errors[$validate_name] = "You must fill $validate_name";
            continue;
        }

        // Validate the field
        $value = filter_input(
            INPUT_POST,
            $validate_name,
            $validate_value['filter'],
            $validate_value['my_options'] ?? 0
        );

        if ($value === false) {
            $errors[$validate_name] = $validate_value['error'];
        }
    }

    // If there are errors
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: createForm.php");
        exit();
    }

    // Store username in session
    $_SESSION['username'] = $_POST['username'];

    // Redirect to welcome page
    header("Location: welcome.php");
    exit();
}