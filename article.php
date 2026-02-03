<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Клиника слуха "Аудио Клиник"</title>
    <link rel="stylesheet" href="icon.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/LOGO.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body>
    <header id="header-container" class="header-container">
    <?php include 'header-quest.php'; ?>
    </header>

    <section class="article">
        <div class="container">
            <div class="article-container">
                <div class="article-header">
                    <h1 class="article-title">Название статьи</h1>
                    <div class="article-meta">
                        Опубликовано: 08.01.2026
                    </div>
                </div>

                <div class="article-content">
                    <img src="img/article-img-1.jpg" alt="Название статьи" class="article-image">
                    <p>Полное содержимое статьи. Здесь может быть любой HTML-контент: абзацы, списки, цитаты и т.д.</p>
                    <h2>fwvagbagb</h2>
                    <h3>dfthswyhswyh</h3>
                    <ul>
                        <li>первое</li>
                        <li>второе</li>
                        <li>третье</li>
                    </ul>
                    <div class="message-box">
                        <div class="icon"></div>
                        <p class="bold">У вас есть вопросы?</p>
                        <p>Не стесняйтесь позвонить нам прямо сейчас! Наши администраторы с радостью помогут выбрать
                            удобное время для визита и ответят на все ваши вопросы.</p>
                    </div>
                    <p>Этот текст заменяет динамическую переменную $article['full_content'].</p>
                </div>

                <a href="javascript:history.back()" class="btn back--button">← Назад к статьям</a>
            </div>
        </div>
    </section>


    <footer>
        <?php include 'footer.php'; ?>
    </footer>
</body>

</html>