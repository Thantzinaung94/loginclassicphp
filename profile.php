<?php
    include("vendor/autoload.php");

    use Helpers\Auth;

    $user = Auth::check();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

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
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <div class="container mt-4" style="max-width:800px;">

            <h1>Profile</h1>

            <form action="_actions/upload.php" method="post" enctype="multipart/form-data" class="form-group d-flex py-4">
                <input type="file" name="photo" class="form-control" />
                <button type="submit" class="btn btn-secondary">Upload</button>
            </form>

            <?php if($user->photo): ?>
                <img src="_actions/img/<?= $user->photo ?>" class="img-thumbnail" width="300" alt="<?= $user->photo ?>">
            <?php endif ?>

            <ul class="list-group">
                <li class="list-group-item"> Name : <?= $user->name ?> </li>
                <li class="list-group-item"> Email : <?= $user->email ?> </li>
                <li class="list-group-item"> Phone : <?= $user->phone ?> </li>
                <li class="list-group-item"> Address : <?= $user->address ?> </li>
            </ul>

            <a href="admin.php">Admin | </a>
            <a href="./_actions/logout.php">Logout</a>
        </div>
    </body>
    </html>
</body>
</html>