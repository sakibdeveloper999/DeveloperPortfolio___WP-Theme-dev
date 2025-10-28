<aside id="secondary" class="widget-area" role="complementary">
  <div class="site">
    <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
      <?php dynamic_sidebar( 'sidebar-1' ); ?>
    <?php else: ?>
      <section class="widget">
        <h3 class="widget-title"><?php esc_html_e('About Me','developerportfolio'); ?></h3>
        <p><?php esc_html_e('A WordPress developer and problem solver. Add widgets to this sidebar from Appearance → Widgets.','developerportfolio'); ?></p>
      </section>
    <?php endif; ?>
  </div>
</aside>