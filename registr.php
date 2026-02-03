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
            document.querySelector('.error').remove();
        }, 2000);

        function formatPhone(input) {
            let numbers = input.value.replace(/\D/g, '');

            numbers = numbers.substring(0, 11);

            let formatted = '+7(';
            if (numbers.length > 1) formatted += numbers.substring(1, 4);
            if (numbers.length >= 4) formatted += ')-';
            if (numbers.length >= 4) formatted += numbers.substring(4, 7);
            if (numbers.length >= 7) formatted += '-';
            if (numbers.length >= 7) formatted += numbers.substring(7, 9);
            if (numbers.length >= 9) formatted += '-';
            if (numbers.length >= 9) formatted += numbers.substring(9, 11);

            input.value = formatted;
        }

    </script>

    <section id="form-container">
        <div class="container">
        <div class="auth-card">
            <h1>Регистрация</h1>

            <form id="registrForm" action="" method="POST">
                <div class="input-group">
                    <label for="login">Введите логин:</label>
                    <input type="text" id="login" name="login" placeholder="Введите логин"
                        value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>" required>
                </div>
                <div class="input-group">
                    <label for="password">Введите пароль:</label>
                    <input type="password" id="password" name="password" placeholder="Введите пароль" required>
                </div>
                <div class="input-group">
                    <label for="name">Ваше ФИО:</label>
                    <input type="text" id="name" name="fio" placeholder="Введите Ваше ФИО"
                        value="<?php echo isset($_POST['fio']) ? htmlspecialchars($_POST['fio']) : ''; ?>" required>
                </div>
                <div class="input-group">
                    <label for="phone">Ваш телефон:</label>
                    <input type="text" id="phone" name="phone" placeholder="+7 (___) ___-__-__"
                        value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                        oninput="formatPhone(this)" required>
                </div>
                <div class="input-group">
                    <label for="email">Ваша электронная почта:</label>
                    <input type="email" id="email" name="email" placeholder="name@example.com"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>

                <button type="submit" class="btn btn--dark">Зарегистрироваться</button>
                <div class="links">
                    <p>Если аккаунт уже есть, <a href="login.php" class="central underline">войдите</a></p>
                </div>
            </form>
        </div>
    </section>

</body>

</html>