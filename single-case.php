<?php
get_header();
while (have_posts()) : the_post();
?>
<main class="case-main" id="main-content">
  <header class="section case-hero" aria-labelledby="case-hero-title">
    <div class="container">
      <div class="case-hero__header">
        <div class="case-hero__top">
          <nav class="case-hero__breadcrumbs" aria-label="パンくず">
            <a href="<?php echo sakamoto_test_page_url(''); ?>">ホーム</a>
            <img class="case-hero__chev" src="<?php echo sakamoto_test_asset('img/chevron-right.png'); ?>" alt="" width="16" height="16" />
            <a href="<?php echo esc_url(get_post_type_archive_link('case')); ?>">導入事例</a>
          </nav>
          <h1 id="case-hero-title" class="case-hero__title"><?php the_title(); ?></h1>
        </div>
      </div>
      <div class="case-hero__media">
        <?php if (has_post_thumbnail()) : the_post_thumbnail('large'); else : ?><img src="<?php echo sakamoto_test_asset('img/section-card-image-1.png'); ?>" alt="" /><?php endif; ?>
      </div>
    </div>
  </header>

  <section class="section case-single-content">
    <div class="container text text--medium">
      <?php the_content(); ?>
      <div class="actions" style="margin-top:32px;">
        <a class="btn btn--outline btn--lg" href="<?php echo esc_url(get_post_type_archive_link('case')); ?>">導入事例一覧へ</a>
      </div>
    </div>
  </section>
</main>
<?php endwhile; get_footer(); ?>
