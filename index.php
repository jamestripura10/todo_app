<?php
include"./layout/heder.php";
?>
<div class="col-lg-4 mx-auto mt -3">
    <div class="card">
        <div class="card-heder"></div>
            <div class="card-body">
                <form action="./controler/controlerAppTodo.php" method="post">

                    <div class="form-group">
                        <input value="<?=$_SESSION['old_data'] ['title'] ?? null?>" name="title" type="text" placeholder="Enter your title" class="form-control">
                      <span class="text-danger">  <?=$_SESSION['name_errors'] ['title_error'] ?? null?></span>
                    </div>

                    <div class="form-group my-3">
                        <textarea name="detail" placeholder="Enter discription" class="form-control"><?=$_SESSION['old_data'] ['detail'] ?? null?></textarea>
                        <span class="text-danger">  <?=$_SESSION['name_errors'] ['detail-errors'] ?? null?></span>
                    </div>

                    <div class="form-group">
                        <label for="">Deadling</label>
                        <input value="<?=$_SESSION['old_data'] ['date'] ?? null?>" name="date" type="date" class="form-control">
                        <span class="text-danger">  <?=$_SESSION['name_errors'] ['date_error'] ?? null?></span>
                    </div>

                    <button class="bg-success text-white w-100 mt-3">submited</button>
                </form>
            </div>
    </div>
</div>

<?php
include"./layout/footer.php";
session_unset();
?>