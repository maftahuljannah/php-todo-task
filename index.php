<?php
include "layout/header.php";

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? null;


?>
<div class="col-lg-5 mx-auto mt-5">
    <div class="card">
        <div class="card-header">Add todo</div>
        <div class="card-body"></div>
        <form action="./controler/TodoStore.php" method="POST" class="px-3">
            <div class="form-group">
               <input value="<?= $old['title'] ?? '' ?>" type="text" 
        placeholder="Todo title" 
        class="form-control <?= ($errors['title_error'] ?? '') ? 'is-invalid' : '' ?>" 
        name="title">

         <span class="text-danger"> <?= $errors['title_error'] ?? '' ?></span>
          

            </div>
             <div class="form-group my-2">
                <input value="<?= $old['detail'] ?? '' ?>" type="text" 
         placeholder="Todo description" 
         class="form-control <?= ($errors['detail_error'] ?? '') ? 'is-invalid' : '' ?>" 
         name="detail">
           <span class="text-danger"> <?= $errors['detail_error'] ?? '' ?></span>
            </div>
             <div class="form-group my-2">
              <label>Deadline</label>
              <input type="date" class="form-control" name="deadline">
            </div>
            <button class="btn btn-primary mb-2">Submit</button>
        </form>
    </div>
</div>

<?php
include "layout/footer.php"
?>