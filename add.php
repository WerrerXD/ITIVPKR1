<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Добавление пароля</title>
</head>

<body>

    <?php
    include "config.php";

    $conn = getConn();

    if (isset($_POST["login"])) {
        if ($conn != null) {
            $login = htmlspecialchars(trim($_POST["login"]));
            $password = htmlspecialchars(trim($_POST["password"]));
            $website = htmlspecialchars(trim($_POST["website"]));
            $category = htmlspecialchars(trim($_POST["category"]));
            $description = htmlspecialchars(trim($_POST["description"]));
            $is_active = htmlspecialchars($_POST["is_active"]);
            
            $encryptedPassword = encryptPassword($password);

            try {
                $stmt =  $conn->prepare("INSERT passwords 
                (login, encrypted_password, website, category, description, is_active) VALUES  
                (?, ?, ?, ?, ?, ?)");

                $stmt->bindParam(1, $login);
                $stmt->bindParam(2, $encryptedPassword);
                $stmt->bindParam(3, $website);
                $stmt->bindParam(4, $category);
                $stmt->bindParam(5, $description);
                $stmt->bindParam(6, $is_active);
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
    ?>

    <h1>Добавление пароля</h1>

    <div class="container">
        <form method="POST" action="add.php">
            <div class="form-group">
                <label>Логин: <span style="color: red;">*</span></label>
                <input name="login" type="text" placeholder="Введите логин или email" maxlength="255" required>
            </div>
            <div class="form-group">
                <label>Пароль: <span style="color: red;">*</span></label>
                <input name="password" type="password" placeholder="Введите пароль" maxlength="255" required>
            </div>
            <div class="form-group">
                <label>Сайт:</label>
                <input name="website" type="text" placeholder="Укажите сайт или сервис" maxlength="255">
            </div>
            <div class="form-group">
                <label>Категория:</label>
                <input name="category" type="text" placeholder="Укажите категорию" maxlength="255">
            </div>
            <div class="form-group">
                <label>Описание:</label>
                <textarea name="description" maxlength="2000" rows="5" placeholder="Введите описание пароля"></textarea>
            </div>
            <div class="form-group">
                <label>Статус: <span style="color: red;">*</span></label>
                <select name="is_active" required>
                    <option value="active" selected>
                        active
                    </option>
                    <option value="inactive">
                        inactive
                    </option>
                </select>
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