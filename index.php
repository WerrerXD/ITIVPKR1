<?php
include "config.php";
$conn = getConn();
if ($conn == null) {
    $msg = 'Нет доступа к БД';
    header("Location: error.php?msg=" . urlencode($msg));
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" type="text/css" href="styles.css">

    <title>Менеджер паролей</title>
</head>

<body>
 
    <script>
        function deletePassword(id) {
            let ans = confirm("Подтвердите удаление пароля!!!");
            if (ans == true) {
                window.location = `delete.php?id=${id}`;
            }
        }

        function editPassword(id) {
            window.location = `edit.php?id=${id}`;
        }

        function togglePasswordVisibility(id) {
            const passwordElement = document.getElementById(`password-${id}`);
            if (passwordElement.type === 'password') {
                passwordElement.type = 'text';
            } else {
                passwordElement.type = 'password';
            }
        }

        function colorStatus() {
            let statuses = document.getElementsByClassName("btn-status");

            for (let btn of statuses) {
                switch (btn.textContent) {
                    case "active":
                        btn.setAttribute("style", "background-color: #80eb5f;");
                        break;
                    case "inactive":
                        btn.setAttribute("style", "background-color: #ff7458;");
                        break;
                }
            }
        }

        document.addEventListener("DOMContentLoaded", colorStatus);
    </script>


    <h1>Менеджер паролей</h1>

    <button type="button" class="btn btn-add" onclick="window.location='add.php'">Добавить пароль</button>

    <table class="main-table">
        <thead>
            <tr>
                <th>Id</th>
                <th>Логин</th>
                <th>Пароль</th>
                <th>Сайт</th>
                <th>Категория</th>
                <th>Описание</th>
                <th>Статус</th>
                <th>Дата создания</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $data = $conn->query("SELECT * FROM passwords ORDER BY created_at DESC");
            while ($password = $data->fetch()) :
                $decryptedPassword = decryptPassword($password['encrypted_password']);
            ?>
                    <tr>
                        <td><?php echo $password['id'] ?></td>
                        <td><?php echo $password['login'] ?></td>
                        <td>
                            <input type="password" id="password-<?php echo $password['id'] ?>" 
                                   value="<?php echo $decryptedPassword ?>" 
                                   style="border: none; background: transparent; width: 100px;" readonly>
                            <button type="button" onclick="togglePasswordVisibility(<?php echo $password['id'] ?>)" 
                                    style="margin-left: 5px; font-size: 0.7rem;">👁️</button>
                        </td>
                        <td><?php echo $password['website'] ?></td>
                        <td><?php echo $password['category'] ?></td>
                        <td style="font-size: 0.6rem;"><?php echo $password['description'] ?></td>
                        <td>
                            <div class='dropdown'>
                                <button type='button' class='btn btn-status'><?php echo $password['is_active'] ?></button>
                                <div class='status-list'>
                                    <a href="update_status.php?id=<?php echo $password['id'] ?>&newStatus=active">
                                        active
                                    </a>
                                    <a href="update_status.php?id=<?php echo $password['id'] ?>&newStatus=inactive">inactive</a>
                                </div>
                            </div>
                        </td>
                        <td><?php echo $password['created_at'] ?></td>
                        <td data-label='Действия'>
                            <div class='action-buttons'>
                                <button type='button' class='btn btn-edit' onclick="editPassword(<?php echo $password['id'] ?>)">
                                    <img src='icons/pencil-fill.svg' alt='edit'>
                                </button>
                                <button type='button' class='btn btn-delete' onclick="deletePassword(<?php echo $password['id'] ?>)">
                                    <img src='icons/trash-fill.svg' alt='delete'>
                                </button>
                            </div>
                        </td>
                    </tr>

            <?php
            endwhile;
            ?>
        </tbody>
    </table>

</body>

</html>