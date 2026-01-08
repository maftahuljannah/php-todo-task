<?php
session_start();

include __DIR__ . "/database/env.php";

$id = $_REQUEST['id'];

$query = "UPDATE todos SET is_complete = 1 WHERE id = $id";
$res = mysqli_query($conn, $query);

if ($res) {
    $_SESSION['msg'] = [
        'type' => 'success',
        'content' => 'Congrats! You have completed one task'
    ];
    header("Location: ../all-todos.php");
    exit;
} else {
    echo mysqli_error($conn);
}
