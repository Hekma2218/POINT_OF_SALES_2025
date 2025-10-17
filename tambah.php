<?php

require_once __DIR__ . '/index.php';

if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $sql_edit = "SELECT * FROM users WHERE user_id=$id";
    $query_edit = mysqli_query($connec, $sql_edit);
    $result_edit = mysqli_fetch_assoc($query_edit);
} else {
}

if (isset($_POST['update'])) {
    $name = $_POST['user_name'] ?? $result_edit['user_name'];
    $email = $_POST['user_email'] ?? $result_edit['user_email'];
    $password = $_POST['user_password'];

    $sql_update = "UPDATE users SET user_name='$name', user_email='$email' WHERE user_id=$id";

    if ($password) {
        $sql_update = "UPDATE users SET user_name='$name', user_email='$email', user_password='$password' WHERE user_id=$id";
    }

    $query_update = mysqli_query($connec, $sql_update);

    if ($query_update) {
        header("Location:users.php?ubah=berhasil");
    } else {
        header("Location:users.php?ubah=gagal");
    }
} else if (isset($_POST['add'])) {
    $name = $_POST['user_name'] ?? $result_edit['user_name'];
    $email = $_POST['user_email'] ?? $result_edit['user_email'];
    $password = $_POST['user_password'];

    $sql_add = "INSERT INTO users (user_name, user_email, user_password, user_role_id) VALUES ('$name','$email','$password',3)";
    $query_add = mysqli_query($connec, $sql_add);
    if ($query_add) {
        header("Location:users.php?simpan=berhasil");
    } else {
        header("Location:users.php?simpan=gagal");
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>TAMBAH USERS</title>
</head>

<body class="bg-slate-200">
    <div class="shadow bg-slate-100 w-[400px] p-4 mx-auto rounded absolute left-1/2 top-1/2 -translate-1/2">
        <h3>Edit</h3>
        <form action="" method="post" class="flex flex-col gap-3 mt-5">
            <label for="user_name" class="flex flex-col">
                <span>Full Name *</span>
                <input type="text" checked="false" value="<?= $result_edit["user_name"] ?? '' ?>" name="user_name" placeholder="Enter your Name" class="border rounded border-slate-400 py-1 px-3 outline-0">
            </label>
            <label for="user_email" class="flex flex-col">
                <span>Email *</span>
                <input type="email" checked="false" value="<?= $result_edit["user_email"] ?? '' ?>" name="user_email" placeholder="Enter your Email" class="border rounded border-slate-400 py-1 px-3 outline-0">
            </label>
            <label for="user_password" class="flex flex-col">
                <span>Password * </span>
                <input type="text" checked="false" name="user_password" placeholder="Enter your Password" class="border rounded border-slate-400 py-1 px-3 outline-0">
            </label>

            <button type="submit" name="<?= isset($id) ? 'update' : 'add' ?>" class="py-1 px-2 border bg-emerald-500 mt-5 font-bold text-white"><?= isset($id) ? 'UPDATE' : 'ADD' ?></button>
        </form>
    </div>
</body>

</html>

<?php
