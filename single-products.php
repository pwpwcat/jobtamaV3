<?php get_header(); ?>
<main class="single-product">
    <div class="l-inner">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <div class="product-detail">
                    <div class="product-description">
                        <?php the_content(); ?>
                    </div>
                    <div class="buy-button">
                        <?php
                        $buy_button_code = SCF::get('buy_button_code'); // SCFからボタンコードを取得
                        if (!empty($buy_button_code)) {
                            echo $buy_button_code; // そのまま出力
                        }
                        ?>
                    </div>
                </div>
        <?php endwhile;
        endif; ?>
    </div>
    <a href="/shop/" class="button">一覧へ戻る</a>
</main>
<?php get_footer(); ?>