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


    <section id="service-container">
         <div class="container">
  <h1>Каталог слуховых аппаратов</h1>

  <div class="filters-section">
    <form id="filtersForm" method="GET">
      <div class="filters-grid">
        <div class="filter-group">
          <label for="brand">Бренд</label>
          <select id="brand" name="brand">
            <option value="">Все бренды</option>
            <option value="Phonak">Phonak</option>
            <option value="Oticon">Oticon</option>
            <option value="Signia">Signia</option>
            <option value="Widex">Widex</option>
          </select>
        </div>

        <div class="filter-group">
          <label for="manufacturer">Производитель</label>
          <select id="manufacturer" name="manufacturer">
            <option value="">Все производители</option>
            <option value="Sonova">Sonova</option>
            <option value="Demant">Demant</option>
            <option value="WS Audiology">WS Audiology</option>
            <option value="GN Group">GN Group</option>
          </select>
        </div>

        <div class="filter-group">
          <label for="case_type">Тип корпуса</label>
          <select id="case_type" name="case_type">
            <option value="">Все типы</option>
            <option value="Заушный (BTE)">Заушный (BTE)</option>
            <option value="Внутриканальный (ITC)">Внутриканальный (ITC)</option>
            <option value="Полностью в слуховом проходе (CIC)">Полностью в слуховом проходе (CIC)</option>
            <option value="Раковинный (ITE)">Раковинный (ITE)</option>
          </select>
        </div>

        <div class="filter-group">
          <label for="sound_type">Тип звука</label>
          <select id="sound_type" name="sound_type">
            <option value="">Все типы</option>
            <option value="Аналоговый">Аналоговый</option>
            <option value="Цифровой">Цифровой</option>
            <option value="С Bluetooth">С Bluetooth</option>
            <option value="С шумоподавлением">С шумоподавлением</option>
          </select>
        </div>

        <div class="filter-buttons">
          <button type="button" onclick="resetFilters()" class="btn btn--outline">Сбросить фильтры</button>
        </div>
      </div>
    </form>
  </div>

  <!-- Секция с аппаратами -->
  <div class="devices-section">
    <div class="devices-grid">
      <!-- Пример карточки слухового аппарата -->
      <div class="device-card">
        <img src="img/XTM S P6.png" alt="Phonak Audeo" class="device-image">
        <div class="device-content">
          <h3 class="device-title">Phonak Audeo Paradise</h3>
          <div class="device-specs">
            <div class="spec-item"><span class="spec-label">Бренд:</span><span class="spec-value">Phonak</span></div>
            <div class="spec-item"><span class="spec-label">Производитель:</span><span class="spec-value">Sonova</span></div>
            <div class="spec-item"><span class="spec-label">Тип корпуса:</span><span class="spec-value">Заушный (BTE)</span></div>
            <div class="spec-item"><span class="spec-label">Тип звука:</span><span class="spec-value">Цифровой, с Bluetooth</span></div>
          </div>
          <div class="device-price">120 000 ₽</div>
          <a href="catalog-card.php" style="width: 100%;" class="btn btn--primary" onclick="openAppointmentModal(1, 'Phonak Audeo Paradise')">Читать подробнее</a>
        </div>
      </div>

      <div class="device-card">
        <img src="img/XTM S P6.png" alt="Oticon More" class="device-image">
        <div class="device-content">
          <h3 class="device-title">Oticon More</h3>
          <div class="device-specs">
            <div class="spec-item"><span class="spec-label">Бренд:</span><span class="spec-value">Oticon</span></div>
            <div class="spec-item"><span class="spec-label">Производитель:</span><span class="spec-value">Demant</span></div>
            <div class="spec-item"><span class="spec-label">Тип корпуса:</span><span class="spec-value">Заушный (BTE)</span></div>
            <div class="spec-item"><span class="spec-label">Тип звука:</span><span class="spec-value">Цифровой, с ИИ</span></div>
          </div>
          <div class="device-price">135 000 ₽</div>
          <a href="catalog-card.php" style="width: 100%;" class="btn btn--primary" onclick="openAppointmentModal(1, 'Phonak Audeo Paradise')">Читать подробнее</a>
        </div>
      </div>

      <div class="no-results">По вашему запросу ничего не найдено. Попробуйте изменить параметры фильтрации.</div>
    </div>
  </div>
  </div>
</section>

    <script>
        function resetFilters() {
            window.location.href = window.location.pathname;
        }
        
        function openAppointmentModal(deviceId, deviceName) {
            window.location.href = 'appointment.php?device_id=' + deviceId + '&device_name=' + encodeURIComponent(deviceName);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const filters = document.querySelectorAll('#filtersForm select');
            filters.forEach(filter => {
                filter.addEventListener('change', function() {
                    document.getElementById('filtersForm').submit();
                });
            });
        });
    </script>

     <!-- Блок полезных статей -->
    <section id="articles-section">
  <div class="container">
    <h2>Полезные статьи</h2>

    <div class="articles-slider">
      <div class="articles-container">
        <!-- Статья 1 -->
        <div class="article-card">
          <img src="img/article-img-1.jpg" alt="Как правильно ухаживать за слуховым аппаратом">
          <div class="article-content-index">
            <h3>Как правильно ухаживать за слуховым аппаратом</h3>
            <a href="article.php" class="read-more">Читать далее</a>
          </div>
        </div>

        <!-- Статья 2 -->
        <div class="article-card">
          <img src="img/article-img-1.jpg" alt="Первые признаки потери слуха">
          <div class="article-content-index">
            <h3>Первые признаки потери слуха</h3>
            <a href="article.php" class="read-more">Читать далее</a>
          </div>
        </div>

        <!-- Статья 3 -->
        <div class="article-card">
          <img src="img/article-img-1.jpg" alt="Современные методы диагностики слуха">
          <div class="article-content-index">
            <h3>Современные методы диагностики слуха</h3>
            <a href="design/article.php" class="read-more">Читать далее</a>
          </div>
        </div>


        <!-- Статья 3 -->
        <div class="article-card">
          <img src="img/article-img-1.jpg" alt="Современные методы диагностики слуха">
          <div class="article-content-index">
            <h3>Современные методы диагностики слуха</h3>
            <a href="design/article.php" class="read-more">Читать далее</a>
          </div>
        </div>


        <!-- Статья 3 -->
        <div class="article-card">
          <img src="img/article-img-1.jpg" alt="Современные методы диагностики слуха">
          <div class="article-content-index">
            <h3>Современные методы диагностики слуха</h3>
            <a href="design/article.php" class="read-more">Читать далее</a>
          </div>
        </div>

        <!-- Статья 3 -->
        <div class="article-card">
          <img src="img/article-img-1.jpg" alt="Современные методы диагностики слуха">
          <div class="article-content-index">
            <h3>Современные методы диагностики слуха</h3>
            <a href="design/article.php" class="read-more">Читать далее</a>
          </div>
        </div>
      </div>

      <p><a id="contact"></a></p>

      <div class="slider-controls">
        <button class="slider-nav prev">‹</button>
        <button class="slider-nav next">›</button>
      </div>
    </div>
  </div>
</section>

    <script src="js/article-slider.js"></script>

    <footer>
        <?php include 'footer.php'; ?>
    </footer>
</body>
</html>