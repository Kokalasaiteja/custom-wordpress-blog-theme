<?php
?>

<section class="no-content">
    <header class="page-header">
        <h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'custom-blog-theme' ); ?></h1>
    </header>

    <div class="page-content">
        <p>
            <?php
            if ( is_home() && current_user_can( 'publish_posts' ) ) :
                printf(
                    wp_kses(
                        __( 'Ready to publish your first post? <a href="%s">Get started here</a>.', 'custom-blog-theme' ),
                        array( 'a' => array( 'href' => array() ) )
                    ),
                    esc_url( admin_url( 'post-new.php' ) )
                );
            elseif ( is_search() ) :
                esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with different keywords.', 'custom-blog-theme' );
                get_search_form();
            else :
                esc_html_e( 'It seems we can’t find what you’re looking for. Perhaps searching can help.', 'custom-blog-theme' );
                get_search_form();
            endif;
            ?>
        </p>
    </div>
</section>
