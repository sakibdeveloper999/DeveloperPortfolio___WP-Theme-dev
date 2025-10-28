<?php get_header(); ?>
<main class="site" id="site-content">
  <div class="site">
    <header class="archive-header">
      <h1 class="entry-title"><?php the_archive_title(); ?></h1>
      <div class="archive-description"><?php the_archive_description(); ?></div>
    </header>
    <div class="content-area">
      <div class="primary">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class('entry-card'); ?>>
            <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <div class="entry-excerpt"><?php the_excerpt(); ?></div>
          </article>
        <?php endwhile; the_posts_navigation(); else: ?>
          <p><?php esc_html_e('No posts found','developerportfolio'); ?></p>
        <?php endif; ?>
      </div>
      <?php get_sidebar(); ?>
    </div>
  </div>
</main>
<?php get_footer(); ?>