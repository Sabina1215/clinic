<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <link rel="stylesheet" href="icon.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/LOGO.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body>
    <header id="header-container" class="header-container">
    <?php include 'header-quest.php'; ?>
    </header>


    <script>
        setTimeout(function () {
            const errorElement = document.querySelector('.error');
            if (errorElement) {
                errorElement.remove();
            }
        }, 2000);
    </script>

    <section id="form-container">
      <div class="container">
            <div class="auth-card">
                <h1 class="auth-title">Авторизация</h1>

                <!-- Пример ошибки (можно генерировать сервером) -->
                <!-- <div class="error" role="alert">Неверный логин или пароль</div> -->

                <form id="authForm" action="" method="POST" novalidate>
                    <div class="input-group">
                        <label for="login">Введите логин:</label>
                        <input type="text" id="login" name="login" required autocomplete="username"
                            placeholder="Введите Ваш логин" />
                    </div>

                    <div class="input-group">
                        <label for="password">Введите пароль:</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password"
                            placeholder="Введите пароль" />
                    </div>

                    <button type="submit" class="btn btn--dark">Войти в личный кабинет</button>

                    <div class="links">
                        <p>
                            Если аккаунта ещё нет,
                            <a href="registr.php" class="central underline">зарегистрируйтесь</a>
                        </p>
                    </div>
                </form>
            </div>
      </div>
    </section>


</body>

</html>