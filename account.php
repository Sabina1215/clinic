<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аудио Клиник — диагностика и восстановление слуха в Самаре</title>
    <meta name="description" content="Проверка слуха, подбор слуховых аппаратов, консультация сурдолога. Бесплатная диагностика в клинике Аудио Клиник. Запишитесь онлайн!">
    <link rel="stylesheet" href="icon.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/LOGO.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body>
<header id="header-container" class="header-container-account">
    <?php include 'header-account.php'; ?>
</header>

<div class="container">
    <div class="dashboard-layout">
        <!-- Боковое меню -->
        <aside class="sidebar-account" id="sidebar">
            <h1>Личный кабинет</h1>
            <ul class="nav-account">
                <li><a href="#" class="active" data-target="profile">Мой профиль</a></li>
                <li><a href="#" data-target="appointments">Мои записи</a></li>
                <li><a href="#" data-target="settings">Настройки</a></li>
            </ul>
        </aside>

        <!-- Основной контент -->
        <main class="main-account">
            <section id="profile" class="account-section active">
                <div class="container">
                    <h2>Мой профиль</h2>
                    <form class="profile-form">
                        <div class="form-group">
                            <label for="full_name">ФИО</label>
                            <input type="text" id="full_name" value="Иванова Мария Петровна"/>
                        </div>
                        <div class="form-group">
                            <label for="phone">Телефон</label>
                            <input type="tel" id="phone" value="+7 (927) 123-45-67"/>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" value="maria.ivanova@example.com" />
                        </div>
                        <button type="submit" class="btn btn--primary">Сохранить изменения</button>
                    </form>
                </div>
            </section>

            <section id="appointments" class="account-section">
                <div class="container">
                    <h2>Мои записи</h2>

                    <div class="buttons">
                        <div class="button-recording">
                            <button class="btn btn--outline tab-btn active" data-tab="current">Текущие записи</button>
                            <button class="btn btn--outline tab-btn" data-tab="past">Прошлые записи</button>
                        </div>
                        <div class="new-recording">
                            <a href="recording_on_nails.php" class="btn btn--primary">Создать запись</a>
                        </div>
                    </div>

                    <div class="appointments-container">
                        <!-- Группа текущих записей -->
                        <div class="appointments-group" data-type="current">
                            <div class="appointment-card">
                                <div class="card-body">
                                    <div class="info-row">
                                        <div class="info-item">
                                            <i class="icon-black icon-md" data-icon="master"></i>
                                            <div class="info-master">
                                                <span class="value">Сидоров Андрей Викторович</span>
                                                <span class="label">Аудиолог</span>
                                            </div>
                                        </div>
                                        <span class="status status-подтверждено">Подтверждена</span>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-item">
                                            <i class="icon-black icon-md" data-icon="calendar"></i>
                                            <div class="info-date">
                                                <div><span class="label">Дата:</span> <span class="value">15.02.2026</span></div>
                                                <div><span class="label">Время:</span> <span class="value">14:30</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="card-service-price">
                                    <div>
                                        <h3 class="service-name">Подбор слухового аппарата</h3>
                                        <span class="label">Время: 60 мин</span>
                                    </div>
                                    <span class="price">3500 ₽</span>
                                </div>
                                <form method="POST" class="cancel-form">
                                    <input type="hidden" name="appointment_id" value="123">
                                    <button type="submit" name="cancel_appointment" class="btn btn--cancel">Отменить запись</button>
                                </form>
                            </div>
                        </div>

                        <!-- Группа прошлых записей -->
                       <!-- Группа прошлых записей -->
<div class="appointments-group" data-type="past" style="display: none;">
  <div class="appointment-card">
    <div class="card-body">
      <div class="info-row">
        <div class="info-item">
          <i class="icon-black icon-md" data-icon="master"></i>
          <div class="info-master">
            <span class="value">Петрова Елена Сергеевна</span>
            <span class="label">Аудиолог</span>
          </div>
        </div>
        <span class="status status-завершено">Завершено</span>
      </div>
      <div class="info-row">
        <div class="info-item">
          <i class="icon-black icon-md" data-icon="calendar"></i>
          <div class="info-date">
            <div><span class="label">Дата:</span> <span class="value">10.01.2026</span></div>
            <div><span class="label">Время:</span> <span class="value">11:00</span></div>
          </div>
        </div>
      </div>
    </div>
    <hr>
    <div class="card-service-price">
      <div>
        <h3 class="service-name">Диагностика слуха</h3>
        <span class="label">Время: 45 мин</span>
      </div>
      <span class="price">0 ₽</span>
    </div>

    <!-- Кнопка для раскрытия заключения -->
   <button class="btn btn--primary toggle-conclusion" type="button">Посмотреть заключение</button>

<!-- Скрытый блок с подробностями (изначально скрыт) -->
<div class="conclusion-details" style="display: none; margin: 20px; padding-top: 20px; border-top: 1px solid #eee;">
  
  <div class="conclusion-section">
    <h3>Модель аппарата</h3>
    <div class="conclusion-value">Phonak Audeo M90</div>
  </div>

  <div class="conclusion-section">
    <h3>Заключение врача</h3>
    <div class="conclusion-value">
      У пациента выявлена нейросенсорная тугоухость 2 степени справа. Рекомендовано ношение слухового аппарата Phonak Audeo M90.
    </div>
  </div>

  <div class="conclusion-section">
    <h3>Рекомендации</h3>
    <div class="conclusion-value">
      Избегать шумных помещений без защиты слуха. Ежемесячное посещение аудиолога для контроля. Использовать осушитель для хранения аппарата.
    </div>
  </div>

  <div class="conclusion-section">
    <h3>Результаты обследования</h3>
    <div class="conclusion-value">
      Прикреплённые файлы:
      <div class="attached-files">
        <a href="/uploads/audiogram_20260110_ivanova.pdf" target="_blank" class="download-link">
          📎 Аудиограмма от 10.01.2026.pdf
        </a>
        <a href="/uploads/conclusion_20260110_ivanova.pdf" target="_blank" class="download-link">
          📎 Заклучение врача.pdf
        </a>
      </div>
    </div>
  </div>

</div>
            </section>

    

            <section id="settings" class="account-section">
                 <div class="container">
                <h2>Настройки</h2>
                <h3>Безопасность</h3>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" value="maria.ivanova@example.com" />
                    <button class="btn btn--primary">Изменить email</button>
                </div>
                <div class="form-group">
                    <label>Новый пароль</label>
                    <input type="password" placeholder="••••••••" />
                    <input type="password" placeholder="Повторите пароль" />
                    <button class="btn btn--primary">Сохранить пароль</button>
                </div>

                <h3>Поддержка</h3>
                <div class="help-container">
                    <div class="help-card">
                    <div class="help-info">
                        <i class="icon-success icon-sm" data-icon="phone-header"></i><a href="tel:+79271232323">+7 (927) 123-23-23</a>
                    </div>
                    <p class="note">Ежедневно с 9:00 до 20:00</p>
                    </div>
                    <div class="help-card">
                    <div class="help-info">
                        <i class="icon-success icon-sm" data-icon="phone-header"></i><a href="mailto:support@clinic.local">support@clinic.local</a>
                    </div>
                    <p class="note">Ответим в течение 24 часов</p>
                    </div>
                    <div class="help-card">
                    <div class="help-info">
                        <i class="icon-success icon-sm" data-icon="phone-header"></i>г. Самара, ул. Аудиологическая, д. 15, каб. 305
                    </div>
                    <p class="note">Адрес офиса</p>
                    </div>
                </div>
                
    </div>
    </div>
</div>
</section>
 </main>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Навигация по разделам личного кабинета
    const navLinks = document.querySelectorAll('a[data-target]');
    const sections = document.querySelectorAll('.account-section');
    const sidebar = document.getElementById('sidebar');
    const navigation = document.querySelector('.navigation');
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');

    function switchSection(targetId) {
        navLinks.forEach(link => link.classList.remove('active'));
        sections.forEach(section => section.classList.remove('active'));

        document.querySelector(`a[data-target="${targetId}"]`)?.classList.add('active');
        document.getElementById(targetId)?.classList.add('active');
    }

    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = link.getAttribute('data-target');
            switchSection(targetId);

            if (window.innerWidth <= 768) {
                navigation?.classList.remove('active');
                mobileMenuBtn?.classList.remove('active');
                sidebar?.classList.remove('open');
            }
        });
    });

    // Мобильное меню
    if (mobileMenuBtn && navigation) {
        mobileMenuBtn.addEventListener('click', () => {
            navigation.classList.toggle('active');
            mobileMenuBtn.classList.toggle('active');
        });

        navigation.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navigation.classList.remove('active');
                mobileMenuBtn.classList.remove('active');
            });
        });
    }

    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            navigation?.classList.remove('active');
            mobileMenuBtn?.classList.remove('active');
            sidebar?.classList.remove('open');
        }
    });

    // Эффект прокрутки шапки
    const headerContainer = document.getElementById('header-container');
    window.addEventListener('scroll', () => {
        headerContainer?.classList.toggle('scrolled', window.scrollY > 100);
    });

    // Переключение вкладок "Текущие / Прошлые"
    document.querySelectorAll('.tab-btn').forEach(button => {
        button.addEventListener('click', function () {
            const tabType = this.getAttribute('data-tab');

            // Обновляем активную кнопку
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');

            // Скрываем все группы записей
            document.querySelectorAll('.appointments-group').forEach(group => {
                group.style.display = 'none';
            });

            // Показываем нужную группу
            const targetGroup = document.querySelector(`.appointments-group[data-type="${tabType}"]`);
            if (targetGroup) {
                targetGroup.style.display = 'block';
            }
        });
        
    });
    // Переключение видимости заключения в прошлых записях
document.querySelectorAll('.toggle-conclusion').forEach(button => {
  button.addEventListener('click', function () {
    const details = this.nextElementSibling; // .conclusion-details
    if (details.style.display === 'block') {
      details.style.display = 'none';
      this.textContent = 'Посмотреть заключение';
    } else {
      details.style.display = 'block';
      this.textContent = 'Скрыть заключение';
    }
  });
});
});
</script>

</body>
</html>