<?php get_header(); ?>
<main class="site" id="site-content">
  <div class="site">
    <?php
    while ( have_posts() ) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class('entry-card'); ?>>
        <h1 class="entry-title"><?php the_title(); ?></h1>
        <div class="entry-meta"><?php echo get_the_date(); ?> — <?php the_author(); ?></div>
        <div class="entry-content"><?php the_content(); ?></div>
        <?php
          wp_link_pages( array(
            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'developerportfolio' ),
            'after'  => '</div>',
          ) );
        ?>
      </article>
      <?php
      // comments_template(); // enable if desired
    endwhile;
    ?>
  </div>
</main>
<?php get_footer(); ?>