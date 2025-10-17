<?php
include_once __DIR__ . '/index.php';

$sql1 = "SELECT user_id, user_name, user_email, user_role_id FROM users";
$sql2 = "SELECT r.role_name, u.user_id, u.user_name, u.user_email FROM users As u JOIN roles As r ON r.role_id = u.user_role_id";
$query = mysqli_query($connec, $sql2);
$result = mysqli_fetch_all($query, MYSQLI_ASSOC);


if (isset($_GET["delete"])) {
    $id = $_GET['delete'];
    header("Location:users.php?delete=$id");
}

if (isset($_GET["edit"])) {
    $id = $_GET['edit'];
    header("Location:tambah.php?edit=$id");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div>
        <a href="/tambah.php">Tambah</a>
        
    </div>
    <table>
        <thead>
            <tr>
                <th>no</th>
                <th>user_name</th>
                <th>user_email</th>
                <th>user_role</th>
                <th>actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($result as $item): ?>
                <tr>
                    <td><?= $item['user_id'] ?></td>
                    <td><?= $item['user_name'] ?></td>
                    <td><?= $item['user_email'] ?></td>
                    <td><?= $item['role_name'] ?></td>
                    <td>
                        <a onclick="return confirm('Are u sure wanna delete?')" href="/users.php?delete=<?= $item['user_id'] ?>">DELETE</a>
                        |
                        <a onclick="return confirm('Are u sure wanna edit?')" href="/users.php?edit=<?= $item['user_id'] ?>">EDIT</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
    <?php
    $json = json_encode($result);
    echo "
    <script>
    console.log($json)
    </script>"
    ?>
</body>

</html>