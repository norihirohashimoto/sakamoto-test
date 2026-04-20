<?php
if (is_home()) {
    include get_template_directory() . '/page-news.php';
    return;
}
get_header();
?>
<main>
  <section class="section">
    <div class="container">
      <h1 class="heading heading--2">ページが見つかりませんでした</h1>
    </div>
  </section>
</main>
<?php get_footer(); ?>
