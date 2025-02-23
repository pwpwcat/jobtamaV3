<?php get_header(); // ヘッダーを取得 
?>

<main class="cat">
  <div class="page-heading">
    <h2><?php single_cat_title(); ?></h2>
  </div>

  <div class="l-inner">
    <?php
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    // 現在のカテゴリーIDを取得
    $current_category = get_queried_object_id();

    $args = array(
      'post_type' => 'post',
      'posts_per_page' => 9,
      'paged' => $paged,
      'cat' => $current_category, // 現在のカテゴリーIDをクエリにセット
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) :
    ?>
      <div class="cat__list">
        <?php while ($query->have_posts()) : $query->the_post(); // 投稿のループ開始
        ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <a href="<?php the_permalink(); ?>" class="cat__link">
              <div class="cat__thumb">
                <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('medium'); ?>
                <?php else : ?>
                  <img src="<?php echo get_template_directory_uri(); ?>/img/no-image.gif" alt="no-img" class="img-responsive center-block" />
                <?php endif; ?>
              </div>
              <div class="cat__heading">
                <time datetime="<?php echo get_the_date('Y-m-d'); ?>">
                  <?php echo get_the_date(); ?>
                </time>
                <h2 class=""><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
              </div>
              <div class="entry-summary">
                <a href="<?php the_permalink(); ?>">
                  <?php the_excerpt(); // 投稿の抜粋を表示 
                  ?>
                </a>
              </div>
            </a>
          </article>

        <?php endwhile; // 投稿のループ終了
        ?>
      </div>

      <?php
      // ページネーション
      the_posts_pagination(array(
        'mid_size' => 2,
        'prev_text' => __('&laquo; 前へ', 'text-domain'),
        'next_text' => __('次へ &raquo;', 'text-domain'),
      ));
      ?>

    <?php endif;
    wp_reset_postdata(); ?>
  </div>
</main>

<?php get_footer(); // フッターを取得 
?>