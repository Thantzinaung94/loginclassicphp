<?php

ini_set("display_errors",1);

include("vendor/autoload.php");

use Helpers\Auth;
use Libs\Database\MySQL;
use Libs\Database\UsersTable;

$table = new UsersTable(new MySQL);
$users = $table->alluser();

$usercheck = Auth::check();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
      integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
      defer
    ></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary navbar-dark">
        <div class="container">
            <div>
                <a href="#" class="navbar-brand">
                    Admin
                </a>
            </div>
            <div>
                <ul class="navbar-nav">
                    <li class="nav-item d-flex align-items-center justify-contents-center">
                        <img src="./_actions/img/<?= $usercheck->photo ?>" width="30" height="30" class="rounded-circle" alt="<?= $usercheck->name ?>">
                        <a href="profile.php" class="nav-link"><?= $usercheck->name ?></a>
                    </li>
                    <li class="nav-item">
                        <a href="./_actions/logout.php" class="nav-link">Logout</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
            <table class="table table-striped table-bordered my-5">
                <thead>
                    <tr>
                        <td class="bg-info text-light text-center fw-bold">ID</td>
                        <td class="bg-info text-light text-center fw-bold">Name</td>
                        <td class="bg-info text-light text-center fw-bold">
                            <?php if($usercheck->role_id >= 2): ?>
                                    Email
                            <?php endif ?>
                        </td>
                        <td class="bg-info text-light text-center fw-bold">
                            <?php if($usercheck->role_id >= 2): ?>
                                    Phone
                            <?php endif ?>
                        </td>
                        <!-- <td class="bg-info text-light text-center fw-bold">Address</td> -->
                        <td class="bg-info text-light text-center fw-bold">
                            
                            <?php if($usercheck->role_id >= 2): ?>
                                    Role_ID
                            <?php endif ?>
                        </td>
                        <td class="bg-info text-light text-center fw-bold"> Role </td>
                        <td class="bg-info text-light text-center fw-bold">
                            
                            <?php if($usercheck->role_id >= 2): ?>
                                    Status
                            <?php endif ?>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                        <tr>
                            <td><?= $user->id ?></td>
                            <td><?= $user->name ?></td>
                            <td>
                                <?php if($usercheck->role_id >= 2): ?>
                                    <?= $user->email ?>
                                <?php endif ?>
                            </td>
                            <td>
                                <?php if($usercheck->role_id >= 2): ?>
                                    <?= $user->phone ?>
                                <?php endif ?>
                            </td>
                            <td>
                                <?php if($usercheck->role_id >= 2): ?>
                                    <?= $user->role_id ?>
                                <?php endif ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group d-flex align-items-center justify-contents-center dropdown">
                                    <?php if($user->role_id == 3): ?>
                                        <div class="badge bg-success text-light">
                                            <?= $user->role ?>
                                        </div>
                                    <?php elseif($user->role_id == 2): ?>
                                        <div class="badge bg-primary text-light">
                                            <?= $user->role ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="badge bg-secondary text-light">
                                            <?= $user->role ?>
                                        </div>
                                    <?php endif ?>

                                    <?php if($usercheck->role_id == 3): ?>
                                        <div class="ps-3">
                                            <a href="#" class="btn btn-sm btn-outline-info dropdown-toggle" data-bs-toggle="dropdown">Role</a>
                                            <ul class="dropdown-menu">
                                                <li><a href="./_actions/role.php?id=<?= $user->id ?>&role=3" class="dropdown-item">Admin</a></li>
                                                <li><a href="./_actions/role.php?id=<?= $user->id ?>&role=2" class="dropdown-item">Manager</a></li>
                                                <li><a href="./_actions/role.php?id=<?= $user->id ?>&role=1" class="dropdown-item">User</a></li>
                                            </ul>
                                        </div>
                                    <?php endif ?>

                                    <?php if($usercheck->role_id == 2 && $user->role_id <= 2  ): ?>
                                        <div class="ps-3">
                                            <a href="#" class="btn btn-sm btn-outline-info dropdown-toggle" data-bs-toggle="dropdown">Role</a>
                                            <ul class="dropdown-menu">
                                                <li><a href="./_actions/role.php?id=<?= $user->id ?>&role=2" class="dropdown-item">Manager</a></li>
                                                <li><a href="./_actions/role.php?id=<?= $user->id ?>&role=1" class="dropdown-item">User</a></li>
                                            </ul>
                                        </div>
                                    <?php endif ?>
                                     
                                </div>
                            </td>
                            <td>
                                
                                <?php if($usercheck->role_id >= 2): ?>

                                    <?php if($user->role_id <= 2): ?>
                                        <?php if($user->suspended): ?>
                                            <div class="btn-group">
                                                <a href="./_actions/unsuspend.php?id=<?=  $user->id ?>" class="btn btn-sm btn-warning">Ban</a>
                                            </div>
                                        <?php else: ?>
                                                <div class="btn-group">
                                                    <a href="./_actions/suspend.php?id=<?=  $user->id ?>" class="btn btn-sm btn-outline-warning">Ban</a>
                                                </div>
                                        <?php endif ?>
                                    <?php endif ?>
                                    
                                <?php endif ?>

                                
                                <?php if($usercheck->role_id == 3 && $user->role_id <= 2 ): ?>

                                        <div class="btn-group">
                                            <a href="./_actions/delete.php?id=<?= $user->id ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                                        </div>

                                 <?php endif ?>

                                <!-- <div class="btn-group">
                                    <a href="./_actions/delete.php?id=<?= $user->id ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                                </div> -->
                               


                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
</body>
</html>