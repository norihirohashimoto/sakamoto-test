<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="container container--header">
    <a class="logo" href="<?php echo sakamoto_test_page_url(''); ?>" aria-label="ホーム">
      <img class="logo__img logo__img--desktop" src="<?php echo sakamoto_test_asset('img/logo-wide-desktop.png'); ?>" alt="" width="70" height="36" />
      <img class="logo__img logo__img--mobile" src="<?php echo sakamoto_test_asset('img/logo-wide-mobile.png'); ?>" alt="" width="70" height="36" />
    </a>
    <nav class="nav nav--desktop" aria-label="メイン">
      <a class="nav__link" href="<?php echo sakamoto_test_page_url(''); ?>">ホーム</a>
      <a class="nav__link" href="<?php echo sakamoto_test_page_url('about'); ?>">会社紹介</a>
      <a class="nav__link" href="<?php echo sakamoto_test_page_url('products'); ?>">製品ページ</a>
      <a class="nav__link" href="<?php echo sakamoto_test_page_url('strengths'); ?>">強み</a>
      <a class="nav__link" href="<?php echo sakamoto_test_page_url('works'); ?>">実績</a>
      <a class="nav__link" href="<?php echo sakamoto_test_page_url('recruitment'); ?>">採用</a>
      <a class="nav__link" href="<?php echo sakamoto_test_page_url('news'); ?>">お知らせ</a>
      <a class="nav__link" href="<?php echo esc_url(get_post_type_archive_link('case')); ?>">導入事例</a>
      <a class="nav__link" href="<?php echo sakamoto_test_page_url('contact'); ?>">問い合わせ</a>
      <a class="nav__link" href="<?php echo sakamoto_test_page_url('sentakun'); ?>">せんたくんについて</a>
    </nav>
    <div class="header__actions header__actions--desktop">
      <a class="btn btn--primary" href="<?php echo sakamoto_test_page_url('contact'); ?>">問い合わせ</a>
    </div>
    <div class="header__mobile">
      <a class="btn btn--primary btn--compact" href="<?php echo sakamoto_test_page_url('contact'); ?>">問い合わせ</a>
      <button type="button" class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="mobile-drawer">
        <span class="visually-hidden">メニューを開く</span>
        <span class="menu-toggle__icon" aria-hidden="true"></span>
      </button>
    </div>
  </div>
  <div id="mobile-drawer" class="mobile-drawer" hidden role="dialog" aria-modal="true" aria-label="サイトメニュー">
    <nav class="mobile-drawer__nav" aria-label="モバイルメニュー">
      <a class="mobile-drawer__link" href="<?php echo sakamoto_test_page_url(''); ?>">ホーム</a>
      <a class="mobile-drawer__link" href="<?php echo sakamoto_test_page_url('about'); ?>">会社紹介</a>
      <a class="mobile-drawer__link" href="<?php echo sakamoto_test_page_url('products'); ?>">製品ページ</a>
      <a class="mobile-drawer__link" href="<?php echo sakamoto_test_page_url('strengths'); ?>">強み</a>
      <a class="mobile-drawer__link" href="<?php echo sakamoto_test_page_url('works'); ?>">実績</a>
      <a class="mobile-drawer__link" href="<?php echo sakamoto_test_page_url('recruitment'); ?>">採用</a>
      <a class="mobile-drawer__link" href="<?php echo sakamoto_test_page_url('news'); ?>">お知らせ</a>
      <a class="mobile-drawer__link" href="<?php echo esc_url(get_post_type_archive_link('case')); ?>">導入事例</a>
      <a class="mobile-drawer__link" href="<?php echo sakamoto_test_page_url('contact'); ?>">問い合わせ</a>
      <a class="mobile-drawer__link" href="<?php echo sakamoto_test_page_url('sentakun'); ?>">せんたくんについて</a>
    </nav>
  </div>
</header>
