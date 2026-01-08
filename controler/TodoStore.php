<?php
session_start();

$title    = $_POST['title'] ?? '';
$detail   = $_POST['detail'] ?? '';
$deadline = $_POST['deadline'] ?? '';

$errors = [];

// Validation
if (empty($title)) {
    $errors['title_error'] = "Title is required";
} elseif (strlen($title) > 60) {
    $errors['title_error'] = "Title must be under 60 characters";
}

if (strlen($detail) > 100) {
    $errors['detail_error'] = "Description must be under 100 characters";
}

// If error
if (count($errors) > 0) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header("Location: ../index.php");
    exit;
}

// DB insert
include "./database/env.php";


$query = "INSERT INTO todos (title, detail, deadline) 
          VALUES ('$title', '$detail', '$deadline')";

$res = mysqli_query($conn, $query);

if ($res) {
    $_SESSION['msg'] = [
        'type' => 'success',
        'content' => 'Todo added successfully'
    ];
    header("Location: ../all-todos.php");
    exit;
} else {
    echo mysqli_error($conn);
}
