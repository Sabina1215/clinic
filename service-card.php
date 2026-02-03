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

    
    <section class="service-card">
        <div class="container">
            <div class="service-header">
                <div class="service-img">
                    <img src="img/фото4.jpg" alt="Услуга: Диагностика слуха">
                    <div class="service-title-overlay">
                        <h1>Диагностика слуха</h1>
                         <a href="appointment-diplom.php" class="btn button-service">Записаться на прием</a>
                    </div>
                </div>
            </div>

            
            <div class="service-content">
                <h2>Описание услуги</h2>
                <p>Диагностика слуха — это комплекс процедур, направленных на выявление уровня слуха пациента, определение возможных нарушений и причин их возникновения. Ранняя диагностика позволяет предотвратить дальнейшее ухудшение слуха и подобрать эффективное лечение или коррекцию.</p>

                <h3>Что включает диагностика?</h3>
                <ul>
                    <li>Тоновая пороговая аудиометрия — определение чувствительности к звукам разной частоты</li>
                    <li>Речевая аудиометрия — проверка восприятия речи на разных расстояниях</li>
                    <li>Импедансометрия — оценка состояния среднего уха и слуховой трубы</li>
                    <li>Отоакустическая эмиссия — неинвазивный метод для проверки работы внутреннего уха</li>
                    <li>Аудиологическое обследование у детей (в том числе новорождённых)</li>
                </ul>

                <h3>Показания к диагностике</h3>
                <p>Обратиться за диагностикой рекомендуется при следующих симптомах:</p>
                <ul>
                    <li>Снижение слуха или ощущение заложенности ушей</li>
                    <li>Шум, звон или другие посторонние звуки в ушах</li>
                    <li>Частые головокружения или потеря равновесия</li>
                    <li>Трудности в понимании речи, особенно в шумной обстановке</li>
                </ul>

                <h3>Преимущества нашей клиники</h3>
                <p>В «Аудио Клиник» используется современное оборудование последнего поколения, а все исследования проводят сертифицированные сурдологи и отоларингологи с многолетним опытом. Мы гарантируем точность результатов и индивидуальный подход к каждому пациенту.</p>
            </div>
        </div>
    </section>

   <section class="service-advantages-section">
    <div class="container">
        <div class="service-advantages-grid">
            <div class="service-advantage-card">
                <div class="advantage-icon"><i class="icon-white icon-md" data-icon="doctor"></i></div>
                <div class="advantage-description">
                    <div class="advantage-title">Безболезненная и комфортная диагностика</div>
                    <p class="advantage-desc">Все процедуры проходят без дискомфорта. Мы учитываем индивидуальные
                        особенности пациента — даже малыши проходят обследование спокойно и легко.</p>
                </div>
            </div>
            <div class="service-advantage-card">
                <div class="advantage-icon"><i class="icon-white icon-md" data-icon="doctor"></i></div>
                <div class="advantage-description">
                    <div class="advantage-title">Результат за один визит</div>
                    <p class="advantage-desc">Уже через 30–40 минут вы получите полную картину состояния слуха, заключение специалиста и рекомендации — без повторных посещений.</p>
                </div>
            </div>
            <div class="service-advantage-card">
                <div class="advantage-icon"><i class="icon-white icon-md" data-icon="doctor"></i></div>
                <div class="advantage-description">
                    <div class="advantage-title">Современное оборудование мирового уровня</div>
                    <p class="advantage-desc">Используем сертифицированные аудиометры и диагностические системы от ведущих производителей (MAICO, Interacoustics), обеспечивающие точность до 99%.</p>
                </div>
            </div>
            <div class="service-advantage-card">
                <div class="advantage-icon"><i class="icon-white icon-md" data-icon="doctor"></i></div>
                <div class="advantage-description">
                    <div class="advantage-title">Конфиденциальность и забота</div>
                    <p class="advantage-desc">Ваша личная информация надёжно защищена. В нашей клинике царит атмосфера доверия, уважения и внимательного отношения к каждому пациенту.</p>
                </div>
            </div>
        </div>
    </div>
</section>

    <footer>
        <?php include 'footer.php'; ?>
    </footer>
</body>
</html>