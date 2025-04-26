	<?php get_header(); ?>
	<main class="single" id="single">
		<div class="l-inner">
			<?php
			$category = get_the_category();
			$cat_id   = $category[0]->cat_ID;
			$cat_name = $category[0]->cat_name;
			$cat_slug = $category[0]->category_nicename;
			?>
			<?php if (have_posts()) : the_post(); ?>
				<article <?php post_class('kiji'); ?>>
					<!--投稿日・著者を表示-->
					<div class="single__heading">
						<div class="single__time">
							<!--投稿日を取得-->
							<span class="kiji-date">
								<i class="fas fa-pencil-alt"></i>
								<time datetime="<?php echo get_the_date('Y-m-d'); ?>">
									<?php echo get_the_date(); ?>
								</time>
							</span>
							<!--カテゴリ取得-->
							<?php if (has_category()) : ?>
								<span class="cat-data">
									<?php echo get_the_category_list(' '); ?>
								</span>
							<?php endif; ?>
						</div>
						<h2 class="single__title"><?php the_title(); ?></h2>
					</div>
					<div class="single__contents">
						<!--アイキャッチ取得-->
						<?php if (has_post_thumbnail()) : ?>
							<div class="single__thumb">
								<?php the_post_thumbnail('large'); ?>
							</div>
						<?php endif; ?>
						<!--本文取得-->
						<?php the_content(); ?>
					</div>

				</article>
				<div class="single__button">
					<a href="/contact/" class="button">お問い合わせフォームはこちら<span class="material-symbols-outlined">
							chevron_right
						</span></a>
				</div>
			<?php endif; ?>
			<ul class="single__page-link">
				<li class="prev"><?php previous_post_link('%link', '←&nbsp;前のページへ'); ?></li>
				<li class="next"><?php next_post_link('%link', '次のページへ&nbsp;→'); ?></li>
			</ul>
		</div>
	</main>
	<?php get_footer(); ?>