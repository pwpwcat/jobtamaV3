<?php get_header(); ?>
<?php $path = get_template_directory_uri(); ?>
<main class="top">
    <section class="mv">
        <h2 class="mv__text">
            <div class="top">
                <span>「たまご」の中から</span>
                <span>なにが出る？</span>
            </div>
            <div class="bottom">
                <span>あなたの個性を、</span>
                <span>社会で活かそう。</span>
            </div>
            <!-- <div class="event-link">
                <a href="#event" class="button">2025年のイベントはこちら！</a>
            </div> -->
        </h2>
        <div class="news">
            <div class="news-lists">
                <?php
                $args = array(
                    'posts_per_page' => 5,
                    'category__in' => array(3, 4)
                );
                $posts = get_posts($args);
                $index = 0; // インデックス用変数の初期化
                foreach ($posts as $post) : setup_postdata($post);
                ?>
                    <div class="news-item" id="news-item-<?php echo $index++; ?>">
                        <a href="<?php the_permalink(); ?>">
                            <div class="news__heading">
                                <h2>NEWS</h2>
                                <time datetime="<?php echo get_the_date('Y-n-j'); ?>">
                                    <?php echo get_the_date(); ?>
                                </time>
                                <?php keika_time(7); ?>
                            </div>
                            <div class="feed-title-block">
                                <?php
                                $title = get_the_title();
                                $max_length = 50;
                                if (mb_strlen($title) > $max_length) {
                                    $title = mb_substr($title, 0, $max_length) . '...';
                                }
                                ?>
                                <h3 class="feed-title"><?php echo $title; ?></h3>
                            </div>
                            <span class="news__arrow material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                <?php
                endforeach;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>
    <section class="about fadein" id="about">
        <div class="l-inner">
            <div class="about__inner">
                <div class="about__detail">
                    <h2 class="about__title">
                        <span>私たちは、様々な障がいを</span>
                        <span>「個性」と考えます。</span>
                    </h2>
                    <p class="about__text">
                        私たちは、様々な障がいを<br class="sp-display">「個性」と考えます。<br>
                        その「個性」を社会でどう活かせるか？<br>
                        あなたが求める場所がある。<br>あなたを求める人がいる。
                    </p>
                    <div class="about__button">
                        <a href="/about/" class="button">ジョブタマとは？<span class="material-symbols-outlined">
                                chevron_right
                            </span></a>
                    </div>
                </div>
                <div class="about__image">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/illust-pc.png" alt="" class="img-responsive center-block" />
                </div>
            </div>
        </div>
    </section>
    <section class="message fadein">
        <div class="l-inner">
            <h2>国の政策支援により、<br class="sp-display">多くの方は利用料0円で<br>ご利用いただけます。</h2>
            <p>まずは週に1日からでも<br class="sp-display">構いません。<br>今まで知らなかった<br class="sp-display">自分に出会おう！</p>
        </div>
    </section>
    <section class="event fadein" id="event">
        <div class="swiper event-swiper">
            <div class="swiper-wrapper">
                <?php
                // $event_infos = SCF::get('イベント情報', 2495);
                $event_infos = SCF::get('イベント情報', 2983);
                if (is_array($event_infos) && !empty($event_infos)) :
                    foreach ($event_infos as $event) :
                        $month = esc_html($event['month']);
                        $funny = $event['funny'];
                        $event_field = $event['event'];
                        $work = $event['work'];
                        $image_id = $event['image'];
                        $image_url = wp_get_attachment_image_url($image_id, 'full');
                        $color = esc_attr($event['color']);
                ?>
                        <div class="swiper-slide" data-month="<?php echo $month; ?>">
                            <div class="event__item<?php echo ($month == date('n')) ? ' current' : ''; ?>" style="background-color: <?php echo $color; ?>">
                                <?php if ($image_url): ?>
                                    <div class="event__image">
                                        <img src="<?php echo esc_url($image_url); ?>" alt="">
                                    </div>
                                <?php else: ?>
                                    <div class="event__image" style="background-color:#75bea4;">
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/no-image.gif" alt="画像なし">
                                    </div>
                                <?php endif; ?>
                                <div class="event__detail">
                                    <div class="month" style="background-color: <?php echo $color; ?>">
                                        <?php echo $month; ?><span>月</span>
                                    </div>
                                    <?php if (!empty($funny)) : ?>
                                        <div class="field field--funny">
                                            <p class="label">お楽しみ</p>
                                            <div class="content"><?php echo apply_filters('the_content', $funny); ?></div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($event_field)) : ?>
                                        <div class="field field--event">
                                            <p class="label">イベント</p>
                                            <div class="content"><?php echo apply_filters('the_content', $event_field); ?></div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($work)) : ?>
                                        <div class="field field--work">
                                            <p class="label">作業</p>
                                            <div class="content"><?php echo apply_filters('the_content', $work); ?></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                <?php
                    endforeach;
                endif;
                ?>
            </div>
            <!-- ナビゲーション -->
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            <!-- ページネーション（任意） -->
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <section class="blog fadein">
        <div class="blog__inner">
            <div class="blog__heading">
                <h2>ブログ</h2>
                <p>ジョブタマでの日々の様子を<br class="pc-display">お届けします。</p>
                <div class="blog__button pc-display">
                    <a href="/blog/" class="button">ブログ一覧へ<span class="material-symbols-outlined">
                            chevron_right
                        </span></a>
                </div>
            </div>
            <ul class="blog__feed">
                <?php
                $args = array(
                    'posts_per_page' => 4, // 表示件数の指定
                    'category' => 2
                );
                $posts = get_posts($args);
                foreach ($posts as $post) : // ループの開始
                    setup_postdata($post); // 記事データの取得

                ?>
                    <li>
                        <a href="<?php the_permalink(); ?>">
                            <div class="heading">
                                <time datetime="<?php echo get_the_date('Y-n-j'); ?>">
                                    <?php echo get_the_date(); ?>
                                </time>
                                <?php keika_time(7); ?>
                            </div>

                            <div class="feed-title-block">
                                <p class="feed-title">
                                    <?php the_title(); ?>
                                </p>
                            </div>
                            <span class="material-symbols-outlined">
                                arrow_right_alt
                            </span>
                        </a>
                    </li>
                <?php
                endforeach; // ループの終了
                wp_reset_postdata(); // 直前のクエリを復元する
                ?>
            </ul>
            <div class="blog__button sp-display">
                <a href="/blog/" class="button">ブログ一覧へ<span class="material-symbols-outlined">
                        chevron_right
                    </span></a>
            </div>
        </div>
    </section>
    <section class="access fadein" id="access">
        <div class="access__inner">
            <div class="access__heading">
                <h2>アクセス</h2>
                <ul class="access__detail">
                    <li>
                        <h3>サービス利用日</h3>
                        <p>月〜金（土日祝休み）</p>
                    </li>
                    <li>
                        <h3>サービス利用時間</h3>
                        <p>10時〜15時</p>
                    </li>
                    <li>
                        <h3>住所</h3>
                        <p><a href="https://maps.app.goo.gl/oiTyLZrQWgDxq4rX8" target="_blank" rel="noopener noreferrer">〒319-0123 茨城県小美玉市羽鳥2491</a></p>
                        <!-- <a href="https://goo.gl/maps/guQRhpV8VY62" target="_blank">Googleマップへ<img src="https://jobtama.lotus-towa.com/wp-content/themes/jobtamaV2/img/link.svg"></a> -->
                    </li>
                    <li>
                        JR常磐線「羽鳥駅」より 徒歩約8分（約650m）<br>
                        バス停「羽鳥十字路」より 徒歩約5分（約400m）
                    </li>
                </ul>
                <ul class="access__mapButton">
                    <li class="root" data-scroll="toggle(.fromBottomIn, .fromBottomOut)"><a href="https://maps.google.com/maps?saddr=現在地&amp;daddr=36.243661,140.283883&amp;dirflg=r" target="_blank" class="button">
                            <span class="material-symbols-outlined">
                                route
                            </span>現在地からのルートを表示</a></li>
                    <li class="" data-scroll="toggle(.fromBottomIn, .fromBottomOut)">
                        <a href="https://maps.app.goo.gl/5QQyQUWBvGAo2Mgi6" target="_blank" class="button">
                            <span class="material-symbols-outlined">
                                location_on
                            </span>
                            GoogleMapでみる</a>
                    </li>
                </ul>
            </div>
            <div id="map" class="map"></div>
        </div>
    </section>
</main>
<div class="main-bg">
    <img src="<?php echo $path ?>/img/top_bg_pc.png" alt="" class="pc-display">
    <img src="<?php echo $path ?>/img/top_bg_sp.png" alt="" class="sp-display">
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const todayMonth = new Date().getMonth() + 1;
        const slides = document.querySelectorAll('.swiper-slide');
        let initialSlideIndex = 0;

        slides.forEach((slide, index) => {
            if (slide.dataset.month == todayMonth) {
                initialSlideIndex = index;
            }
        });

        const swiper = new Swiper('.event-swiper', {
            loop: true,
            centeredSlides: true,
            spaceBetween: 20,
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev'
            },
            breakpoints: {
                0: {
                    slidesPerView: 1.2,
                    spaceBetween: 20
                },
                768: {
                    slidesPerView: 1.2,
                    spaceBetween: 30
                },
                1024: {
                    slidesPerView: 3.5,
                }
            },
            on: {
                init: function(swiperInstance) {
                    swiperInstance.slideToLoop(initialSlideIndex, 0);
                }
            }
        });
    });
</script>



<?php get_footer();
?>