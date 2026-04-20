<?php
get_header();
$paged = max(1, get_query_var('paged'));
$query = new WP_Query(array(
    'post_type' => 'case',
    'post_status' => 'publish',
    'posts_per_page' => 6,
    'paged' => $paged,
));
?>
<main class="case-main" id="main-content">
  <header class="section case-hero" aria-labelledby="case-hero-title">
    <div class="container">
      <div class="case-hero__header">
        <div class="case-hero__top">
          <nav class="case-hero__breadcrumbs" aria-label="パンくず">
            <a href="<?php echo sakamoto_test_page_url(''); ?>">ホーム</a>
            <img class="case-hero__chev" src="<?php echo sakamoto_test_asset('img/chevron-right.png'); ?>" alt="" width="16" height="16" />
            <span aria-current="page">導入事例</span>
          </nav>
          <h1 id="case-hero-title" class="case-hero__title">導入事例</h1>
        </div>
      </div>
    </div>
  </header>

  <section class="section case-archive" aria-labelledby="case-archive-title">
    <div class="container">
      <div class="case-archive__head">
        <p class="tagline tagline--center">事例</p>
        <div class="case-archive__head-text">
          <h2 id="case-archive-title" class="heading heading--2">実績から学ぶ</h2>
          <p class="text text--medium">坂本製作所の導入事例をご紹介します</p>
        </div>
      </div>

      <div class="case-archive__grid">
        <?php if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post(); ?>
          <article class="archive-card">
            <div class="archive-card__img">
              <?php if (has_post_thumbnail()) : the_post_thumbnail('large'); else : ?><img src="<?php echo sakamoto_test_asset('img/section-card-image-1.png'); ?>" alt="" /><?php endif; ?>
            </div>
            <div class="archive-card__body">
              <div class="archive-card__meta">
                <span class="tag">Case</span>
                <span class="text text--small text--semibold"><?php echo esc_html(get_the_date('Y年n月')); ?></span>
              </div>
              <div class="archive-card__text">
                <h3 class="heading heading--5"><?php the_title(); ?></h3>
                <p class="text"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 25, '...')); ?></p>
              </div>
            </div>
            <a class="btn btn--text btn--lg" href="<?php the_permalink(); ?>">詳細へ<img class="btn__icon" src="<?php echo sakamoto_test_asset('img/chevron-right.png'); ?>" alt="" width="24" height="24" /></a>
          </article>
        <?php endwhile; else : ?>
          <p class="text">導入事例はまだありません。</p>
        <?php endif; wp_reset_postdata(); ?>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
