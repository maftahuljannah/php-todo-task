<?php
include "layout/header.php";
include "controler/database/env.php";

$query = "SELECT * FROM `todos` ORDER BY ID DESC";
$res = mysqli_query($conn, $query);
$todos = mysqli_fetch_all($res, 1);


?>
<div class="container my-5">
    <div class="row">

    <?php
    foreach($todos as $todo){

   ?>     
   <div class="col-lg-4 mb-3">
         <div class="card">
      <div class="card-header">
    <?= $todo['title'] ?> -
    <span class="badge bg-success-subtle text-black <?= $todo['is_complete'] ? 'bg-success' : 'bg-warning' ?>">
        <?= $todo['is_complete'] ? 'completed' : 'Pending' ?>
    </span>
</div>

       <div class="card-body">
       <p> <?= $todo['detail'] ?></p>
       <b> <?= $todo['deadline'] ?></b>
    </div>

       <div class="card-footer">
        <a class="<?= $todo['is_complete']? 'disabled' : ''?>  btn btn-sm btn-primary" href="./controler/MarkComplete.php?id=<?=$todo ['id'] ?>">Mark as complited</a>
       
       <a href="controler/DeleteTask.php?id=<?= $todo['id'] ?>" 
      onclick="return confirm('Are you sure to delete this task?')"
     class="btn btn-danger btn-sm">
     Delete
    </a>
    <a href="./controler/edit.php?id=<?= $todo['id'] ?>" class="btn btn-primary btn-sm">
   Edit
   </a>

       </div>

        </div>
       </div>
       <?php
    }
    ?>

       
    </div>
</div>

<?php
include "layout/footer.php";
?>

