    <?php if (!is_front_page()): ?>
        <!-- WordPress footer for non-homepage -->
        <footer id="colophon" class="site-footer bg-gray-900 text-white py-8">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="footer-widget-area">
                        <?php dynamic_sidebar('sidebar-1'); ?>
                    </div>
                    
                    <div class="footer-navigation">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_id'        => 'footer-menu',
                            'container'      => false,
                            'menu_class'     => 'flex flex-col space-y-2',
                        ));
                        ?>
                    </div>
                    
                    <div class="site-info">
                        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
                        <p>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="text-blue-400 hover:text-blue-300">
                                <?php esc_html_e('Back to Store', 'golmee'); ?>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    <?php endif; ?>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>