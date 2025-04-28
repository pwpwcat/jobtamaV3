<?php get_header(); ?>

<main class="page-shop">
    <div class="page-heading">
        <h2>SHOP</h2>
    </div>
    <div class="l-inner">
        <div class="product-list">
            <?php
            $args = array(
                'post_type' => 'products',
                'posts_per_page' => -1,
                'orderby' => 'date',
                'order' => 'DESC',
            );
            $the_query = new WP_Query($args);

            if ($the_query->have_posts()) :
                while ($the_query->have_posts()) : $the_query->the_post();
                    // SCFからサムネイル画像IDを取得
                    $thumb_id = SCF::get('thumb');
                    $thumbnail_url = '';
                    if (!empty($thumb_id)) {
                        $thumb_id = is_array($thumb_id) ? $thumb_id[0] : $thumb_id;
                        $thumbnail_url = wp_get_attachment_image_url($thumb_id, 'medium');
                    }
            ?>
                    <?php
                    $product_id = SCF::get('product_id');
                    $product_data = get_shopify_product_data($product_id);
                    ?>
                    <div class="product-item">
                        <a href="<?php the_permalink(); ?>">
                            <div class="image">
                                <?php if (!empty($product_data['image'])) : ?>
                                    <img src="<?php echo esc_url($product_data['image']); ?>" alt="<?php echo esc_attr($product_data['title']); ?>">
                                <?php else : ?>
                                    <div class="no-image">画像なし</div>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($product_data['title'])) : ?>
                                <h3><?php echo esc_html($product_data['title']); ?></h3>
                            <?php else : ?>
                                <h3><?php the_title(); ?></h3>
                            <?php endif; ?>

                            <?php if (!empty($product_data['price'])) : ?>
                                <p class="price">¥<?php echo number_format($product_data['price']); ?><span>（税込）</span></p>
                            <?php endif; ?>
                        </a>
                    </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>商品が登録されていません。</p>';
            endif;
            ?>
        </div>
    </div>
</main>
<script type="text/javascript" src="https://sdks.shopifycdn.com/buy-button/latest/buy-button-storefront.min.js"></script>
<script>
    (function() {
        if (window.ShopifyBuy) {
            if (window.ShopifyBuy.UI) {
                ShopifyCartInit();
            } else {
                loadScript();
            }
        } else {
            loadScript();
        }

        function loadScript() {
            var script = document.createElement('script');
            script.async = true;
            script.src = 'https://sdks.shopifycdn.com/buy-button/latest/buy-button-storefront.min.js';
            document.head.appendChild(script);
            script.onload = ShopifyCartInit;
        }

        function ShopifyCartInit() {
            var client = ShopifyBuy.buildClient({
                domain: '9wmnis-0q.myshopify.com',
                storefrontAccessToken: 'e507e249e88bcee79868db5bb942af2a'
            });

            ShopifyBuy.UI.onReady(client).then(function(ui) {
                ui.createComponent('cart', {
                    options: {
                        cart: {
                            styles: {
                                button: {
                                    "background-color": "#75bea6",
                                    ":hover": {
                                        "background-color": "#69ab95"
                                    },
                                    ":focus": {
                                        "background-color": "#69ab95"
                                    },
                                    "border-radius": "40px"
                                }
                            },
                            text: {
                                total: "小計",
                                button: "購入へ進む"
                            }
                        },
                        toggle: {
                            styles: {
                                toggle: {
                                    "background-color": "#75bea6",
                                    ":hover": {
                                        "background-color": "#69ab95"
                                    },
                                    ":focus": {
                                        "background-color": "#69ab95"
                                    },
                                },
                                count: {
                                    "font-size": "18px",
                                    "color": "#fff"
                                },
                                iconPath: {
                                    "fill": "#fff"
                                }
                            }
                        }
                    }
                });
            });

        }
    })();
</script>

<?php get_footer(); ?>