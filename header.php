<?php $pass = get_template_directory_uri(); ?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-N8HF29R');
    </script>
    <!-- End Google Tag Manager -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <meta name="format-detection" content="telephone=no">
    <!-- reset -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/destyle.css@1.0.15/destyle.css" />
    <!-- /reset -->
    <link rel="icon" type="image/png" href="<?php echo $pass ?>/img/favicon.ico" sizes="32x32">
    <link rel="apple-touch-icon" href="/img/iphone.png" />
    <!-- google icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <!-- /google icons -->
    <!-- fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/yakuhanjp@4.1.1/dist/css/yakuhanjp.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&family=Noto+Sans+JP:wght@100..900&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- /fonts -->
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <?php if (is_front_page()) : ?>
        <link href='<?php echo $pass ?>/fullcalendar/core/main.css' rel='stylesheet' />
        <link href='<?php echo $pass ?>/fullcalendar/daygrid/main.css' rel='stylesheet' />
        <link href='<?php echo $pass ?>/fullcalendar/list/main.css' rel='stylesheet' />
        <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <script src='<?php echo $pass ?>/fullcalendar/core/main.js'></script>
        <script src='<?php echo $pass ?>/fullcalendar/interaction/main.js'></script>
        <script src='<?php echo $pass ?>/fullcalendar/daygrid/main.js'></script>
        <script src='<?php echo $pass ?>/fullcalendar/list/main.js'></script>
        <script src='<?php echo $pass ?>/fullcalendar/google-calendar/main.js'></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

        <?php
        function enqueue_scripts()
        {
            // FullCalendar用スクリプト
            wp_enqueue_script('calendar-script', get_template_directory_uri() . '/js/calendar.js', [], null, true);

            // Google Maps APIスクリプト
            wp_enqueue_script('google-maps-api', 'https://maps.googleapis.com/maps/api/js?key=' . GOOGLE_API_KEY . '&callback=initMap', [], null, true);
        }
        add_action('wp_enqueue_scripts', 'enqueue_scripts');
        ?>
        <script>
            function initMap() {
                var latlng = new google.maps.LatLng(36.243661, 140.283883); //中心の緯度, 経度
                var map = new google.maps.Map(document.getElementById('map'), {
                    zoom: 15, //ズームの調整
                    center: latlng //上で設定した中心
                });
                var marker = new google.maps.Marker({
                    position: latlng,
                    map: map,
                    icon: new google.maps.MarkerImage(
                        '<?php echo $pass ?>/img/map-ico.png', //マーカー画像URL
                        new google.maps.Size(57, 84), //マーカー画像のサイズ
                        new google.maps.Point(0, 0), //マーカー画像表示の起点（変更しない）
                        new google.maps.Point(30, 80) //マーカー位置の調整
                    ),
                });
            }
        </script>
        <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDEFiuX55S_HidTQsMDFHrO2CjjqiVWs3w&callback=initMap" type="text/javascript"></script>
    <?php endif; ?>
    <?php wp_head(); ?>
    <?php $pass = get_template_directory_uri(); ?>
</head>

<body <?php body_class(); ?>>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N8HF29R" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php if (!is_home() || !is_front_page()) : ?>
        <div class="page-fix-bg">
            <img src="<?php echo $pass ?>/img/page_bg.png" alt="">
        </div>
    <?php endif; ?>
    <header class="header">
        <div class="header__inner">
            <h1 class="header__logo">
                <a href="/">
                    <img src="<?php echo $pass ?>/img/logo02.png" alt="就労継続支援B型事業所 ジョブタマ">
                </a>
            </h1>
            <nav class="nav">
                <input class="checkbox-toggle" type="checkbox">
                <div class="nav__button">
                    <span></span>
                </div>
                <div class="nav__menu">
                    <ul class="menu">
                        <li><a href="/">TOP</a></li>
                        <li><a href="/about/">ジョブタマとは？</a></li>
                        <li><a href="/event/">イベント</a></li>
                        <li><a href="/blog/">ブログ</a></li>
                        <li><a href="/notice/">お知らせ</a></li>
                        <li class="accessLink"><a href="/#access">アクセス</a></li>
                        <li><a href="https://minne.com/@jobtama" target="_black">ショップ</a></li>
                        <li class="contact"><a href="/contact/">お問い合わせ</a></li>
                    </ul>
                    <ul class="sns">
                        <li>
                            <a href="https://www.instagram.com/jobtama_hatori/" target="_blank"><img src="<?php echo $pass ?>/img/SVG/insta.svg" alt="Instagram"></a>
                        </li>
                        <li>
                            <a href="https://twitter.com/jobtama_hatori/" target="_blank"><img src="https://jobtama.lotus-towa.com/wp-content/themes/jobtamaV2/img/SVG/twitter.svg" alt="twitter"></a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>