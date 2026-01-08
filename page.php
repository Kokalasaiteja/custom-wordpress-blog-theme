<?php
get_header();
?>

<main id="main-content" class="site-main">

    <?php
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <header class="entry-header">
                    <h1 class="page-title"><?php the_title(); ?></h1>
                </header>

                <div class="entry-content">
                    <?php
                    the_content();
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Pages:', 'custom-blog-theme'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>

            </article>

        <?php endwhile;
    else : ?>
        <p><?php esc_html_e('No content found.', 'custom-blog-theme'); ?></p>
    <?php endif; ?>

</main>

<?php
get_sidebar();
get_footer();
?>
