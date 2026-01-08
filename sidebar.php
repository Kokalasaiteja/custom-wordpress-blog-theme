<aside id="secondary" class="widget-area">
    <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
        <?php dynamic_sidebar( 'sidebar-1' ); ?>
    <?php else : ?>
        <section class="widget">
            <h3 class="widget-title">About This Blog</h3>
            <p>Welcome! Add some widgets to your sidebar from the WordPress dashboard.</p>
        </section>

        <section class="widget">
            <h3 class="widget-title">Recent Posts</h3>
            <ul>
                <?php
                $recent_posts = wp_get_recent_posts(array(
                    'numberposts' => 5,
                    'post_status' => 'publish',
                ));
                foreach( $recent_posts as $post_item ) : ?>
                    <li>
                        <a href="<?php echo get_permalink($post_item['ID']); ?>">
                            <?php echo esc_html($post_item['post_title']); ?>
                        </a>
                    </li>
                <?php endforeach; wp_reset_query(); ?>
            </ul>
        </section>
    <?php endif; ?>
</aside>
