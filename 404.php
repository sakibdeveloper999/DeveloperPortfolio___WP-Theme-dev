<?php get_header(); ?>
<main class="site" id="site-content">
  <div class="site">
    <section class="entry-card">
      <h1><?php esc_html_e('Page not found','developerportfolio'); ?></h1>
      <p><?php esc_html_e('Sorry, but the page you were looking for could not be found. Try searching or return to the homepage.','developerportfolio'); ?></p>
      <?php get_search_form(); ?>
    </section>
  </div>
</main>
<?php get_footer(); ?>