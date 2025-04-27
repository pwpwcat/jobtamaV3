<?php get_header(); ?>
<main class="page-shop">
    <div class="l-inner">
        <?php
        $shop_items = SCF::get('商品リスト');


        if (!empty($shop_items) && is_array($shop_items)) :
        ?>
            <div class="buy-button-list">
                <?php foreach ($shop_items as $item) :
                    $buy_button_code = $item['buy_button_code'];
                    if (!empty($buy_button_code)) :
                        echo '<div class="buy-button-item">';
                        echo $buy_button_code;
                        echo '</div>';
                    endif;
                endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>