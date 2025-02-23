<?php $pass = get_template_directory_uri(); ?>
<?php if (!is_front_page()) : ?>
    <div class="l-inner">
        <div class="breadcrumbs" typeof="BreadcrumbList" vocab="https://schema.org/">
            <?php if (function_exists('bcn_display')) {
                bcn_display();
            } ?>
        </div>
    </div>
<?php endif; ?>
<footer class="footer">
    <div class="l-inner">
        <ul class="footer__detail">
            <li class="logo"><img src="<?php bloginfo('template_directory'); ?>/img/logo.png" class="img-responsive"></li>
            <li class="address">
                <a href="https://maps.app.goo.gl/oiTyLZrQWgDxq4rX8" target="_blank" rel="noopener noreferrer">〒319-0123 茨城県小美玉市羽鳥2491</a>
            </li>
            <li class="tel">
                <a href="tel:0299-57-6871">TEL | 0299-57-6871</a>
                <p>FAX | 0299-57-6872</p>
            </li>
            <li class="link"><a href="/policy/">プライバシーポリシー</a> | <a href="/company/">経営理念</a></li>
        </ul>
        <small>Copyright © jobtama</small>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script defer type="text/javascript" src="<?php echo $pass ?>/js/include.js"></script>
<?php wp_footer(); ?>
</body>

</html>