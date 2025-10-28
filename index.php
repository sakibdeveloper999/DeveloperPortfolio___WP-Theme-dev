<?php get_header(); ?>
<main class="site" id="site-content">
  <div class="content-area">
    <div class="primary">
      <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('entry-card'); ?>>
          <?php if ( has_post_thumbnail() ): ?>
            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('large'); ?></a>
          <?php endif; ?>
          <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <div class="entry-excerpt"><?php the_excerpt(); ?></div>
        </article>
      <?php endwhile; the_posts_pagination(); else: ?>
        <p><?php esc_html_e('No posts found','developerportfolio'); ?></p>
      <?php endif; ?>
    </div>

    <?php get_sidebar(); ?>
  </div>
</main>
<?php get_footer(); ?>