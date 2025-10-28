<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header" role="banner">
  <div class="site">
    <div class="site-branding">
      <?php
      if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
          the_custom_logo();
      } else { ?>
        <a class="site-title" href="<?php echo esc_url( home_url('/') ); ?>"><?php bloginfo('name'); ?></a>
        <p class="site-description"><?php bloginfo('description'); ?></p>
      <?php } ?>
    </div>

    <nav class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'developerportfolio' ); ?>">
      <?php
        wp_nav_menu( array(
          'theme_location' => 'primary',
          'container' => false,
          'menu_class' => '',
          'fallback_cb' => 'wp_page_menu'
        ) );
      ?>
    </nav>
  </div>
</header>