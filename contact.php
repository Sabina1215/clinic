<!DOCTYPE html>
<html lang="en">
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


    <section id="contact-section" class="contact-section">
         <div class="container">
    <h1>Контакты</h1>
    <div class="clinic-contact">
  <div class="contact-info">
    <div class="contact-item">
      <div class="contact-name">Телефон</div>
      <div>
        <a href="tel:+79271232323">+7 (927) 123-23-23</a>
        <div class="contact-hint">Для записи на приём и связи с администратором</div>
      </div>
    </div>
    <div class="contact-item">
      <div class="contact-name">Email</div>
      <div>
        <a href="mailto:info@sluh.ru">info@sluh.ru</a>
        <div class="contact-hint">Письма принимаются круглосуточно</div>
      </div>
    </div>
    <div class="contact-item">
      <div class="contact-name">Адрес</div>
      <div>
        г. Самара, ул. Коммунистическая, д. 132
      </div>
    </div>
  
        <div class="contact-item">
  <div class="contact-name">Режим работы</div>
  <div>
    Пн–Пт: 9:00–17:00<br>
    Сб, Вс: выходной
    <div class="contact-hint">Приём по предварительной записи</div>
  </div>
</div>
      </div>
      <div class="contact-img">
        <img src="img/фото4.jpg" alt="Кабинет слуховой клиники Аудио Клиник">
      </div>
    </div>

    <div class="map-container">
        <iframe 
          src="https://yandex.ru/map-widget/v1/?um=constructor%3Ae577ac37ff008fe29c2a1bfa2a360b319222febfad1f1aa3793dcd140fd8d831&amp;source=constructor" 
          width="100%" 
          height="100%" 
          frameborder="0"></iframe>
    </div>

    <div class="cta-final">
      <p>Заботитесь о своём слухе? Запишитесь на приём уже сегодня!</p>
      <a href="appointment-diplom.php" class="btn btn--primary">Записаться на приём</a>
    </div>
 
  </div>
</section>


    <footer>
        <?php include 'footer.php'; ?>
    </footer>
</body>
</html>