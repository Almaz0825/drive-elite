<header class="container">
    <div class="burger">
        <img src="assets/image/header/burger.svg" alt="">
    </div>
    <div class="burger_nav">
        <nav>
            <a href="?page=home">Главная</a>
            <a href="?page=catalog">Каталог</a>
            <a href="?page=about">О компании</a>
            <a href="?page=contact">Контакты</a>
            <a href="tel:+7(939)749-23-18">+7 (939) 749-23-18</a>
        </nav>
        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="0.858032" y="2.02734" width="2.66667" height="20" rx="1.33333" transform="rotate(-45 0.858032 2.02734)" fill="#100E34" />
            <rect x="2.85791" y="16.0273" width="2.66667" height="20" rx="1.33333" transform="rotate(-135 2.85791 16.0273)" fill="#100E34" />
        </svg>
    </div>
    <nav class="nav">
        <a href="?page=home">Главная</a>
        <a href="?page=catalog">Каталог</a>
        <a href="?page=about">О компании</a>
    </nav>
    <a href="?page=home" class="logo">
        <img src="assets/image/logo/logo.svg" alt="">
    </a>
    <nav class="right">
        <a href="?page=contact" class="nav">Контакты</a>
        <a href="tel:+7(939)749-23-18" class="nav">+7 (939) 749-23-18</a>
        <?
        if (isset($_SESSION['user'])) { ?>
            <div class="dropdown">
                <a href="?page=account" class="account_icon">
                    <svg width="27" height="28" viewBox="0 0 27 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.7453 23.816C18.9652 21.8279 16.3787 20.5768 13.5 20.5768C10.6213 20.5768 8.03461 21.8279 6.25445 23.816M13.5 26.1323C6.59644 26.1323 1 20.5359 1 13.6323C1 6.72876 6.59644 1.13232 13.5 1.13232C20.4036 1.13232 26 6.72876 26 13.6323C26 20.5359 20.4036 26.1323 13.5 26.1323ZM13.5 16.4101C11.1988 16.4101 9.33333 14.5446 9.33333 12.2434C9.33333 9.94225 11.1988 8.07677 13.5 8.07677C15.8012 8.07677 17.6667 9.94225 17.6667 12.2434C17.6667 14.5446 15.8012 16.4101 13.5 16.4101Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
                <div class="drop_margin">
                    <div class="drop_content">
                        <a href="?page=account&c=setting">
                            <img src="assets/image/admin_icon/settings.svg" alt="">
                            <p>Настройки</p>
                        </a>
                        <a href="?page=account&c=favorite">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M14.4421 13.9285C13.0607 15.2387 11.5751 16.4332 10 17.5C8.42493 16.4332 6.93928 15.2387 5.5579 13.9285C4.49285 12.9086 3.46435 11.764 2.70615 10.5843C1.942 9.39693 1.5 8.24459 1.5 7.19476C1.5 4.05296 3.6658 2.5 5.7704 2.5C7.1236 2.5 8.41305 3.13212 9.34295 4.26908L10 5.07204L10.6562 4.26908C11.5827 3.13554 12.8747 2.5 14.2296 2.5C16.3342 2.50085 18.5 4.05382 18.5 7.19561C18.5 8.24459 18.058 9.39607 17.2938 10.5843C16.5356 11.7631 15.5072 12.9095 14.4421 13.9285Z" stroke="#72767C" stroke-width="2" />
                            </svg>
                            <p>Избранное</p>
                        </a>
                        <a href="?page=account&c=drive">
                            <img src="assets/image/admin_icon/test-drive.svg" alt="">
                            <p>Тест-драйвы</p>
                        </a>
                        <a href="?exit">
                            <img src="assets/image/admin_icon/exit.svg" alt="">
                            <p>Выйти</p>
                        </a>
                    </div>
                </div>
            </div>
        <? } else { ?>
            <a href="?page=login" class="account_icon">
                <svg width="27" height="28" viewBox="0 0 27 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20.7453 23.816C18.9652 21.8279 16.3787 20.5768 13.5 20.5768C10.6213 20.5768 8.03461 21.8279 6.25445 23.816M13.5 26.1323C6.59644 26.1323 1 20.5359 1 13.6323C1 6.72876 6.59644 1.13232 13.5 1.13232C20.4036 1.13232 26 6.72876 26 13.6323C26 20.5359 20.4036 26.1323 13.5 26.1323ZM13.5 16.4101C11.1988 16.4101 9.33333 14.5446 9.33333 12.2434C9.33333 9.94225 11.1988 8.07677 13.5 8.07677C15.8012 8.07677 17.6667 9.94225 17.6667 12.2434C17.6667 14.5446 15.8012 16.4101 13.5 16.4101Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        <? } ?>
    </nav>
</header>