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



    <section id="hero-section">
        <div class="container">
            <div class="hero-container-services">
                <div class="text-services">
                    Мы предлагаем следующие
                    <h1 class="title-services">Услуги</h1>
                    <p class="description-services">В нашей клинике каждая услуга разработана с учётом индивидуальных потребностей пациента. От первичной диагностики до подбора и настройки слухового аппарата — мы сопровождаем вас на каждом этапе.</p>
                    <a href="#appointment-form" class="btn btn--outline">Получить консультацию</a>
                </div>
                <div class="photo-services">
                    <img src="img/photo-hero.png" alt="Врач-сурдолог консультирует пациента" class="desktop-image"> 
                    <img src="img/photo-hero-mobile.png" alt="Врач-сурдолог консультирует пациента" class="mobile-image">
                </div>
            </div>
            

        </div>
    </section>

    
    <section id="service-section">
        
        <div class="container">
            <h2>Наши услуги</h2>
        <div class="about-service-section">
            <div id="button1" class="card" style="background-image: url(img/фото1.webp);">
                <p>Аудиометрия</p>
            </div>
            <div id="button2" class="card" style="background-image: url(img/фото2.webp);">
                <p>Ремонт слуховых аппаратов</p>
            </div>
            <div id="button3" class="card" style="background-image: url(img/фото3.jpg);">
                <p>Настройка слухового аппарата</p>
            </div>
            <div id="button4" class="card" style="background-image: url(img/фото4.jpg);">
                <p>Услуги сурдолога</p>
            </div>
            <div id="button5" class="card" style="background-image: url(img/фото5.jpg);">
                <p>Электронный сертификат</p>
            </div>
            <div id="button6" class="card" style="background-image: url(img/фото6.webp);">
                <p>Изготовление вкладышей</p>
            </div>
        </div>
        </div>
    </section>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const serviceButtons = [
                { id: 'button1', page: 'service-card.php' },
                { id: 'button2', page: 'service-card.php' },
                { id: 'button3', page: 'service-card.php' },
                { id: 'button4', page: 'service-card.php' },
                { id: 'button5', page: 'service-card.php' },
                { id: 'button6', page: 'service-card.php' }
            ];

            serviceButtons.forEach(button => {
                const element = document.getElementById(button.id);
                if (element) {
                    element.addEventListener('click', function () {
                        window.location.href = button.page;
                    });
                }
            });
        });
    </script>

    



    <section id="contact-section">
        <div class="container">
            <h2>Контакты</h2>
        <div class="contacts-clinic">
            <div class="contact">
                <div class="adress">
                    <p class="bold">Адрес клиники:</p>
                    <p>г.Самара, ул. Коммунистическая, 23</p>
                </div>

                <div class="phone">
                    <p class="bold">Телефон:</p>7 (846) 291-57-83
                    <p class="bold">E-mail:</p>
                    <p>info@sluh-clinic.ru</p>
                </div>

                <div class="time-work">
                    <p class="bold">График работы:</p>
                    <p>Понедельник – Пятница: с 9:00 до 17:00</p>
                </div>

                <div class="contact-questions">
                    <p class="bold">У вас есть вопросы?</p>
                    <p>Не стесняйтесь позвонить нам прямо сейчас! Наши администраторы с радостью помогут выбрать удобное
                        время для визита и ответят на все ваши вопросы.</p>
                </div>

            </div>

            <div class="map-container">
                    <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Ae577ac37ff008fe29c2a1bfa2a360b319222febfad1f1aa3793dcd140fd8d831&amp;source=constructor" width="100%" height="100%" frameborder="0.8rem"></iframe>
            </div>
        </div>
        </div>
    </section>
    </main>






    <footer>
        <?php include 'footer.php'; ?>
    </footer>
</body>

</html>