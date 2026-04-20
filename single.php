<?php
get_header();
while (have_posts()) : the_post();
?>
<main class="news-single-main" id="main-content">
  <article class="section news-single" aria-labelledby="news-title">
    <div class="container">
      <header class="news-single__header">
        <p class="tagline"><?php echo esc_html(get_the_date('Y.m.d')); ?></p>
        <h1 id="news-title" class="heading heading--2"><?php the_title(); ?></h1>
      </header>
      <div class="news-single__media">
        <?php if (has_post_thumbnail()) : ?>
          <?php the_post_thumbnail('large'); ?>
        <?php else : ?>
          <img src="<?php echo sakamoto_test_asset('img/blog-thumb.png'); ?>" alt="" />
        <?php endif; ?>
      </div>
      <div class="news-single__content text text--medium">
        <?php the_content(); ?>
      </div>
      <div class="actions">
        <a class="btn btn--outline btn--lg" href="<?php echo sakamoto_test_page_url('news'); ?>">一覧へ戻る</a>
      </div>
    </div>
  </article>
</main>
<?php endwhile; get_footer(); ?>
