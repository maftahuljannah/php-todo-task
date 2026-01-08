<?php
// Header include
include __DIR__ . "/../layout/header.php";

// Database connection
include"./database/env.php";

// Get the todo ID from request
$id = $_REQUEST['id'] ?? null;

if(!$id){
    header('Location: ../layout/404.php');
    exit();
}

// Fetch the todo from database
$query = "SELECT * FROM todos WHERE id = $id";
$res = mysqli_query($conn, $query);

if(!$res || mysqli_num_rows($res) == 0){
    // If todo not found
    header('Location: ../layout/404.php');
    exit();
}

$old = mysqli_fetch_assoc($res);

// Errors array (optional, if you are passing validation errors)
$errors = $_SESSION['errors'] ?? [];
$old_input = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']); // Clear after use
?>

<div class="col-lg-5 mx-auto mt-5">
    <div class="card">
        <div class="card-header">Edit Todo</div>
        <div class="card-body">
            <form action="TodoUpdate.php" method="POST" class="px-3">
                <!-- Hidden input to pass the ID -->
                <input type="hidden" name="id" value="<?= $old['id'] ?>">

                <div class="form-group">
                    <input 
                        value="<?= htmlspecialchars($old_input['title'] ?? $old['title']) ?>" 
                        type="text" 
                        placeholder="Todo title" 
                        class="form-control <?= ($errors['title_error'] ?? '') ? 'is-invalid' : '' ?>" 
                        name="title">
                    <span class="text-danger"><?= $errors['title_error'] ?? '' ?></span>
                </div>

                <div class="form-group my-2">
                    <input 
                        value="<?= htmlspecialchars($old_input['detail'] ?? $old['detail']) ?>" 
                        type="text" 
                        placeholder="Todo description" 
                        class="form-control <?= ($errors['detail_error'] ?? '') ? 'is-invalid' : '' ?>" 
                        name="detail">
                    <span class="text-danger"><?= $errors['detail_error'] ?? '' ?></span>
                </div>

                <div class="form-group my-2">
                    <label>Deadline</label>
                    <input 
                        type="date" 
                        class="form-control" 
                        name="deadline"
                        value="<?= $old_input['deadline'] ?? $old['deadline'] ?? '' ?>">
                </div>

                <button class="btn btn-primary mb-2">Update</button>
            </form>
        </div>
    </div>
</div>

<?php
// Footer include
include __DIR__ . "/../layout/footer.php";
?>
