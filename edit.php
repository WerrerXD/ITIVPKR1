<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Редактирование пароля</title>
</head>

<body>

    <?php
    include "config.php";

    $conn = getConn();

    if (isset($_POST["id"])) {
        if ($conn != null) {
            $id = htmlspecialchars(trim($_POST["id"]));
            $login = htmlspecialchars(trim($_POST["login"]));
            $password = htmlspecialchars(trim($_POST["password"]));
            $website = htmlspecialchars(trim($_POST["website"]));
            $category = htmlspecialchars(trim($_POST["category"]));
            $description = htmlspecialchars(trim($_POST["description"]));
            $is_active = htmlspecialchars($_POST["is_active"]);
            
            $encryptedPassword = encryptPassword($password);

            try {
                $stmt =  $conn->prepare("UPDATE passwords SET
                 login = ?,
                 encrypted_password = ?,
                 website = ?,
                 category = ?,
                 description = ?,
                 is_active = ?
                WHERE id = ?");

                $stmt->bindParam(1, $login);
                $stmt->bindParam(2, $encryptedPassword);
                $stmt->bindParam(3, $website);
                $stmt->bindParam(4, $category);
                $stmt->bindParam(5, $description);
                $stmt->bindParam(6, $is_active);
                $stmt->bindParam(7, $id, PDO::PARAM_INT);
                $stmt->execute();
            } catch (PDOException $e) {
                header("Location: error.php?msg=" . urlencode($e->getMessage()));
                exit();
            }
            header("Location: index.php");
            exit();
        } else {
            $msg = 'Нет доступа к БД';
            header("Location: error.php?msg=" . urlencode($msg));
            exit();
        }
    }

    if (isset($_GET["id"])) {
        if ($conn != null) {
            try {
                $stmt =  $conn->prepare("SELECT * FROM passwords WHERE id = ?");
                $stmt->bindParam(1, $_GET["id"], PDO::PARAM_INT);
                $stmt->execute();
                $password = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$password) {
                    $msg = 'Запись о пароле не найдена';
                    header("Location: error.php?msg=" . urlencode($msg));
                    exit();
                }
            } catch (PDOException $e) {
                header("Location: error.php?msg=" . urlencode($e->getMessage()));
                exit();
            }
        } else {
            $msg = 'Нет доступа к БД';
            header("Location: error.php?msg=" . urlencode($msg));
            exit();
        }
    }
    ?>

    <h1>Редактирование пароля #<?php echo $password["id"]  ?></h1>

    <div class="container">
        <form method="POST" action="edit.php">
            <div class="form-group">
                <label>Id: </label>
                <input name="id" type="text" style="background-color: #0067815e;" value="<?php echo $password["id"]  ?>" readonly required>
            </div>
            <div class="form-group">
                <label>Логин: <span style="color: red;">*</span></label>
                <input name="login" type="text" value="<?php echo $password["login"]  ?>" maxlength="255" required>
            </div>
            <div class="form-group">
                <label>Пароль: <span style="color: red;">*</span></label>
                <input name="password" type="password" value="<?php echo decryptPassword($password["encrypted_password"]) ?>" maxlength="255" required>
            </div>
            <div class="form-group">
                <label>Сайт:</label>
                <input name="website" type="text" value="<?php echo $password["website"] ?>" maxlength="255">
            </div>
            <div class="form-group">
                <label>Категория:</label>
                <input name="category" type="text" value="<?php echo $password["category"] ?>" maxlength="255">
            </div>
            <div class="form-group">
                <label>Описание:</label>
                <textarea name="description" maxlength="2000" rows="5"><?php echo $password["description"] ?></textarea>
            </div>
            <div class="form-group">
                <label>Статус: <span style="color: red;">*</span></label>
                <select name="is_active" required>
                    <option value="active"
                        <?php if ($password["is_active"] == "active") echo "selected" ?>>
                        active
                    </option>
                    <option value="inactive"
                        <?php if ($password["is_active"] == "inactive") echo "selected" ?>>
                        inactive
                    </option>
                </select>
            </div>
            <div class="form-group">
                <label>Дата создания: </label>
                <input name="created_at" style="background-color: #0067815e;" value="<?php echo $password["created_at"]  ?>" readonly required>
            </div>
            <div class="action-buttons">
                <button type="reset" class="btn btn-reset">Сброс</button>
                <button type="submit" class="btn btn-submit">Подтвердить</button>
                <button type="button" class="btn btn-cancel" onclick="window.location = 'index.php'">Отмена</button>
            </div>
        </form>
    </div>
</body>

</html>