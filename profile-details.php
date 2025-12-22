<?php
require('profile.php');
include("formulaire.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>

<body>
    <nav class="navbar bg-primary" data-bs-theme="dark">
        <div class="container-fluid ">
            <a class="navbar-brand">welcom <?=$loginUsername?> to your  contacs dashbord</a>
        </div>
    </nav>


    <span class="text-center fw-bolder fs-6"><?= $isEmpty ?></span>
    <table class="table">
        <thead>
            <tr>
                <?php foreach ($columns as $col): ?>
                    <th scope="col"><?= $col ?></th>
                <?php endforeach; ?>
                <th scope="col"><?= $action ?></th>
            </tr>
        </thead>
        <tbody>
            <?php for ($i = 0; $i < count($contacts); $i++): ?>
                <tr>
                    <?php foreach ($contacts[$i] as $key => $value): ?>
                        <td><?= $value ?></td>
                    <?php endforeach ?>
                    <td>
                        <a data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-warning"
                            href='update.php?edit=<?= $contacts[$i]['id'] ?>'>Update</a>
                        <a class="btn btn-danger" href='delete.php?id=<?= $contacts[$i]['id'] ?>'>delete</a>
                    </td>
                </tr>
            <?php endfor ?>
        </tbody>
    </table>

    <div class="mx-2 my-2 border border-primary p-2 rounded">
        <?= form($inputs, 'POST', 'ajouter.php') ?>
    </div>







    <!-- Modal -->
    <!-- <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="col-4 border d-flex flex-column text-center bg-light p-3 w-100">
                        <span class="fw-bolder text-primary fs-4">Udpate contact</span>
                        <form method="GET" action="update.php" class=" text-start">
                            <input type="hidden">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">First name</label>
                                <input name="firstname" type="text" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Last name</label>
                                <input name="lastname" type="text" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Email</label>
                                <input name="email" type="email" class="form-control" id="exampleInputPassword1">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Phone number</label>
                                <input name="phone" type="text" class="form-control" id="exampleInputPassword1">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Adress</label>
                                <input name="adress" type="text" class="form-control" id="exampleInputPassword1">
                            </div>
                            <div>
                                <button name="update" type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>