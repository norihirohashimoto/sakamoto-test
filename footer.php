<footer class="site-footer">
  <div class="container footer__grid">
    <div class="footer__brand">
      <a class="logo" href="<?php echo sakamoto_test_page_url(''); ?>" aria-label="ホーム">
        <img src="<?php echo sakamoto_test_asset('img/logo-wide-desktop.png'); ?>" alt="" width="70" height="36" />
      </a>
      <div class="footer__contact">
        <div>
          <p class="text text--small text--semibold">住所</p>
          <p class="text text--small">東京都渋谷区道玄坂1-2-3</p>
        </div>
        <div>
          <p class="text text--small text--semibold">電話</p>
          <p class="text text--small"><a class="link-underline" href="tel:+81312345678">03-1234-5678</a></p>
          <p class="text text--small"><a class="link-underline" href="mailto:info@sakamoto-test.jp">info@sakamoto-test.jp</a></p>
        </div>
      </div>
      <div class="footer__social" aria-label="ソーシャル">
        <a href="#" class="footer__social-link" aria-label="Facebook"><img src="<?php echo sakamoto_test_asset('img/social-facebook.png'); ?>" alt="" width="24" height="24" /></a>
        <a href="#" class="footer__social-link" aria-label="Instagram"><img src="<?php echo sakamoto_test_asset('img/social-instagram.png'); ?>" alt="" width="24" height="24" /></a>
        <a href="#" class="footer__social-link" aria-label="X"><img src="<?php echo sakamoto_test_asset('img/social-x.png'); ?>" alt="" width="24" height="24" /></a>
        <a href="#" class="footer__social-link" aria-label="YouTube"><img src="<?php echo sakamoto_test_asset('img/social-youtube.png'); ?>" alt="" width="24" height="24" /></a>
      </div>
    </div>
    <div class="footer__links">
      <nav class="footer__col" aria-label="フッター1">
        <a class="footer__link" href="<?php echo sakamoto_test_page_url(''); ?>">ホーム</a>
        <a class="footer__link" href="<?php echo sakamoto_test_page_url('about'); ?>">会社紹介</a>
        <a class="footer__link" href="<?php echo sakamoto_test_page_url('products'); ?>">製品ページ</a>
        <a class="footer__link" href="<?php echo sakamoto_test_page_url('strengths'); ?>">強み</a>
        <a class="footer__link" href="<?php echo sakamoto_test_page_url('works'); ?>">実績</a>
      </nav>
      <nav class="footer__col" aria-label="フッター2">
        <a class="footer__link" href="<?php echo sakamoto_test_page_url('recruitment'); ?>">採用</a>
        <a class="footer__link" href="<?php echo sakamoto_test_page_url('news'); ?>">お知らせ</a>
        <a class="footer__link" href="<?php echo esc_url(get_post_type_archive_link('case')); ?>">導入事例</a>
        <a class="footer__link" href="<?php echo sakamoto_test_page_url('contact'); ?>">問い合わせ</a>
        <a class="footer__link" href="<?php echo sakamoto_test_page_url('sentakun'); ?>">せんたくんについて</a>
      </nav>
    </div>
  </div>
  <div class="container footer__bottom">
    <div class="footer__divider" role="presentation">
      <img src="<?php echo sakamoto_test_asset('img/divider.png'); ?>" alt="" width="1280" height="1" />
    </div>
    <div class="footer__credits">
      <p class="text text--small footer__copyright">&copy; <?php echo esc_html(date_i18n('Y')); ?> Sakamoto. All rights reserved.</p>
      <a class="link-underline text text--small footer__privacy" href="#">プライバシーポリシー</a>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
