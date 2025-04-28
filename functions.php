<?php
//テーマのセットアップ
// HTML5でマークアップさせる
add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
// Feedのリンクを自動で生成する
add_theme_support('automatic-feed-links');
//アイキャッチ画像を使用する設定
add_theme_support('post-thumbnails');

add_theme_support('title-tag');

function setup_my_theme()
{
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'setup_my_theme');

function add_custom_scripts()
{
    wp_enqueue_script('jquery');
}
add_action('wp_enqueue_scripts', 'add_custom_scripts');

/**********************
 記事整形
 *********************/
add_action('init', function () {
    remove_filter('the_excerpt', 'wpautop');
    remove_filter('the_content', 'wpautop');
});
add_filter('tiny_mce_before_init', function ($init) {
    $init['wpautop'] = false;
    $init['apply_source_formatting'] = true;
    return $init;
});

/**********************
 FeedのNew
 *********************/
function keika_time($days)
{
    $today = date_i18n('U');
    $entry_day = get_the_time('U');
    $keika = date('U', ($today - $entry_day)) / 86400;
    if ($days > $keika) :
        echo '<div class="entry-icon-new">NEW</div>';
    endif;
}

function keika_num($limit)
{
    global $wp_query;
    $num = $wp_query->current_post;
    echo $num;
    if ($limit > $num) :
        echo '<div class="entry-icon-new">NEW</div>';
    endif;
}

function keika_awase($day, $limit)
{
    global $wp_query;
    $days = 7;
    $today = date_i18n('U');
    $entry_day = get_the_time('U');
    $keika = date('U', ($today - $entry_day)) / 86400;
    if ($days > $keika) :
        $limit = 7;
        $num = $wp_query->current_post;
        if ($limit > $num) :
            echo '<div class="entry-icon-new">NEW</div>';
        endif;
    endif;
}

/**********************
 404 TOPへリダイレクトする
 *********************/
add_action('template_redirect', 'is404_redirect');
function is404_redirect()
{
    if (is_404()) {
        wp_safe_redirect(home_url('/'), 301);
        exit();
    }
}

/**********************
 OGP設定
 *********************/
function my_meta_ogp()
{
    if (is_front_page() || is_home() || is_singular()) {

        /*初期設定*/

        // 画像 （アイキャッチ画像が無い時に使用する代替画像URL）
        $ogp_image = '/wp-content/themes/jobtamaV2/img/no-image.gif';
        // Twitterのアカウント名 (@xxx)
        $twitter_site = '@jobtama_hatori';
        // Twitterカードの種類（summary_large_image または summary を指定）
        $twitter_card = 'summary_large_image';
        // Facebook APP ID
        $facebook_app_id = '';

        /*初期設定 ここまで*/

        global $post;
        $ogp_title = '';
        $ogp_description = '';
        $ogp_url = '';
        $html = '';
        if (is_singular()) {
            // 記事＆固定ページ
            setup_postdata($post);
            $ogp_title = $post->post_title;
            $ogp_description = mb_substr(get_the_excerpt(), 0, 100);
            $ogp_url = get_permalink();
            wp_reset_postdata();
        } elseif (is_front_page() || is_home()) {
            // トップページ
            $ogp_title = get_bloginfo('name');
            $ogp_description = get_bloginfo('description');
            $ogp_url = home_url();
        }

        // og:type
        $ogp_type = (is_front_page() || is_home()) ? 'website' : 'article';

        // og:image
        if (is_singular() && has_post_thumbnail()) {
            $ps_thumb = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
            $ogp_image = $ps_thumb[0];
        }

        // 出力するOGPタグをまとめる
        $html = "\n";
        $html .= '<meta property="og:title" content="' . esc_attr($ogp_title) . '">' . "\n";
        $html .= '<meta property="og:description" content="' . esc_attr($ogp_description) . '">' . "\n";
        $html .= '<meta property="og:type" content="' . $ogp_type . '">' . "\n";
        $html .= '<meta property="og:url" content="' . esc_url($ogp_url) . '">' . "\n";
        $html .= '<meta property="og:image" content="' . esc_url($ogp_image) . '">' . "\n";
        $html .= '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
        $html .= '<meta name="twitter:card" content="' . $twitter_card . '">' . "\n";
        $html .= '<meta name="twitter:site" content="' . $twitter_site . '">' . "\n";
        $html .= '<meta property="og:locale" content="ja_JP">' . "\n";

        if ($facebook_app_id != "") {
            $html .= '<meta property="fb:app_id" content="' . $facebook_app_id . '">' . "\n";
        }

        echo $html;
    }
}
// headタグ内にOGPを出力する
add_action('wp_head', 'my_meta_ogp');



/**
 * $user : null or WP_User or WP_Error
 * $username : 入力されたユーザー名
 * $password : 入力されたパスワード
 */
function force_email_login($user, $username, $password)
{

    //「ユーザー名またはメールアドレス」に入力された情報を email情報 としてユーザー検索
    $user_data = get_user_by('email', $username);

    if (!empty($user_data)) {
        //email情報からユーザーが見つかればログイン認証用の関数にデータを渡す
        return wp_authenticate_username_password(null, $user_data->user_login, $password);
    }
    //emailでユーザー取得できなかった場合
    return wp_authenticate_username_password(null, '___', $password);
}
add_filter('authenticate', 'force_email_login', 20, 3);


/**********************
 Google Calender API
 *********************/

// functions.php または任意のPHPファイルにAPIキーを設定
define('GOOGLE_API_KEY', 'AIzaSyDEFiuX55S_HidTQsMDFHrO2CjjqiVWs3w');

// JavaScript用に安全にAPIキーを渡す
function enqueue_google_maps_script()
{
    wp_enqueue_script('google-maps-api', 'https://maps.googleapis.com/maps/api/js?key=' . GOOGLE_API_KEY . '&callback=initMap', [], null, true);
}
add_action('wp_enqueue_scripts', 'enqueue_google_maps_script');


/**********************
 shopifyAPI（商品一覧に価格とタイトルを表示させるため）
 *********************/

function get_shopify_product_data($product_id)
{
    $store_domain = '9wmnis-0q.myshopify.com'; // ← あなたのストアドメイン
    $access_token = 'bfec97a431f300fb50024485fc146d60'; // ← あなたのStorefront APIアクセストークン

    $query = <<<GQL
{
  product(id: "gid://shopify/Product/$product_id") {
    title
    featuredImage {
      url
    }
    variants(first: 1) {
      edges {
        node {
          price {
            amount
          }
        }
      }
    }
  }
}
GQL;

    $response = wp_remote_post("https://$store_domain/api/2023-04/graphql.json", array(
        'headers' => array(
            'Content-Type' => 'application/json',
            'X-Shopify-Storefront-Access-Token' => $access_token,
        ),
        'body' => json_encode(array('query' => $query)),
    ));

    if (is_wp_error($response)) {
        return null;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);

    if (isset($body['data']['product'])) {
        $product = $body['data']['product'];
        return array(
            'title' => $product['title'],
            'image' => $product['featuredImage']['url'] ?? '',
            'price' => $product['variants']['edges'][0]['node']['price']['amount'] ?? null,
        );
    }

    // ★ キャッシュ保存（3600秒＝1時間）
    set_transient($cache_key, $result, 3600);

    return null;
}
