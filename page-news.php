<?php
get_header();
$paged = max(1, get_query_var('paged'), get_query_var('page'));
$query = new WP_Query(array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => 6,
    'paged' => $paged,
));
?>
<main class="news-main" id="main-content">
  <section class="section news-hero" aria-labelledby="news-hero-title">
    <div class="container">
      <div class="news-hero__inner">
        <h1 id="news-hero-title">お知らせ一覧</h1>
        <p class="text text--medium">製品の更新情報から採用ニュースまで、当社の最新情報をお届けします。</p>
      </div>
    </div>
  </section>

  <section class="section posts-archive" id="posts" aria-labelledby="posts-archive-title">
    <div class="container">
      <div class="posts-archive__toolbar">
        <div class="posts-archive__intro">
          <p class="tagline">Blog</p>
          <div class="posts-archive__intro-text">
            <h2 id="posts-archive-title" class="heading heading--2">最新のお知らせ</h2>
            <p class="text text--medium">技術情報、導入事例、イベント出展などの記事一覧です。</p>
          </div>
        </div>
      </div>

      <div class="posts-archive__grid">
        <?php if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post(); ?>
          <article class="archive-card">
            <div class="archive-card__img">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large'); ?>
              <?php else : ?>
                <img src="<?php echo sakamoto_test_asset('img/blog-thumb.png'); ?>" alt="" />
              <?php endif; ?>
            </div>
            <div class="archive-card__body">
              <div class="archive-card__meta">
                <span class="tag"><?php echo esc_html(get_the_date('Y.m.d')); ?></span>
                <span class="text text--small text--semibold">News</span>
              </div>
              <div class="archive-card__text">
                <h3 class="heading heading--5"><?php the_title(); ?></h3>
                <p class="text"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 30, '...')); ?></p>
              </div>
            </div>
            <a class="btn btn--text btn--lg" href="<?php the_permalink(); ?>">詳しく見る<img class="btn__icon" src="<?php echo sakamoto_test_asset('img/chevron-right.png'); ?>" alt="" width="24" height="24" /></a>
          </article>
        <?php endwhile; else : ?>
          <p class="text">お知らせはまだありません。</p>
        <?php endif; wp_reset_postdata(); ?>
      </div>

      <?php
      $pagination = paginate_links(array(
        'current' => $paged,
        'total' => $query->max_num_pages,
        'type' => 'array',
      ));
      if (!empty($pagination)) :
      ?>
      <nav class="posts-pagination" aria-label="ページ送り">
        <?php foreach ($pagination as $link) : ?>
          <span class="posts-pagination__link"><?php echo wp_kses_post($link); ?></span>
        <?php endforeach; ?>
      </nav>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
