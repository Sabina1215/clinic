<div class="container">
        <div class="header">
            <div class="logo-header">
                <a href="index.php"><img src="img/logo.svg" alt="Логотип клиники"></a>
                <div class="header-contact">
                    <div class="header-phone"><i class="icon-success icon-sm" data-icon="phone-header"></i><a
                            href="tel:+79271232323">+7(927) 123-23-23</a></div>
                    <p>
                        ул.Коммунистическая 132<br>
                        Пн-Пт: 9:00-17:00</p>
                </div>
            </div>

            <button class="mobile-menu-btn">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="right-header">
                <a href="appointment-diplom.php" class="btn btn--primary">Записаться на прием</a>
                <div class="account">
                    <a href="login.php">
                        <p>Войти</p><i class="icon-black icon-md" data-icon="account"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="navigation">
            <a href="../design/index.php">Главная</a>
            <a href="../design/catalog.php">Каталог аппаратов</a>
            <a href="../design/services.php">Услуги</a>
            <a href="/">Специалисты</a>
            <a href="../design/articles.php">Статьи</a>
            <a href="../design/contact.php">Контакты</a>
            <div class="mobile-login">
                <div class="mobile-only">
                <a href="login.php" class="mobile-account-link">
                    
                    <i class="icon-black icon-md" data-icon="account"></i>
                    Войти
                </a>
            </div>
            <div class="mobile-only">
                <a href="appointment-diplom.php" class="button-mobile">Записаться на прием</a>
            </div>

            </div>
            
        </div>
    </div>

    
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const headerContainer = document.querySelector('#header-container');
        const navigation = document.querySelector('.navigation');
        const mobileMenuBtn = document.querySelector('.mobile-menu-btn'); // берём из HTML

        if (!mobileMenuBtn) return; // защита на случай, если кнопки нет

        mobileMenuBtn.addEventListener('click', function () {
            navigation.classList.toggle('active');
            mobileMenuBtn.classList.toggle('active');
        });

        navigation.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navigation.classList.remove('active');
                mobileMenuBtn.classList.remove('active');
            });
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 576) {
                navigation.classList.remove('active');
                mobileMenuBtn.classList.remove('active');
            }
        });

        window.addEventListener('scroll', function () {
            headerContainer.classList.toggle('scrolled', window.scrollY > 100);
        });
    });

</script>