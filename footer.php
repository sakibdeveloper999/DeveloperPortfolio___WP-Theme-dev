<footer class="site-footer" role="contentinfo">
  <div class="site">
    <nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer Menu', 'developerportfolio' ); ?>">
      <?php
        wp_nav_menu( array(
          'theme_location' => 'footer',
          'container' => false,
          'menu_class' => '',
          'depth' => 1,
        ) );
      ?>
    </nav>
    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?> — <?php esc_html_e('Built with care by a developer.','developerportfolio'); ?></p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>