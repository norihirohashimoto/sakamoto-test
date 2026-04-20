<?php
get_header();
while (have_posts()) : the_post();
?>
<main>
  <section class="section">
    <div class="container">
      <h1 class="heading heading--2"><?php the_title(); ?></h1>
      <div class="text" style="margin-top:24px;">
        <?php the_content(); ?>
      </div>
    </div>
  </section>
</main>
<?php
endwhile;
get_footer();
