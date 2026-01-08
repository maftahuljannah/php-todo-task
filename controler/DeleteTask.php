<?php
session_start();
include __DIR__ . "/database/env.php";

$id = $_REQUEST['id'];

// Security: id must be number
$id = intval($id);

$query = "DELETE FROM todos WHERE id = $id";
$res = mysqli_query($conn, $query);

if ($res) {
    $_SESSION['msg'] = [
        'type' => 'danger',
        'content' => 'Task deleted successfully'
    ];
    header("Location: ../all-todos.php");
    exit;
} else {
    echo mysqli_error($conn);
}
