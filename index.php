<?php
get_header();
?>

<main id="main-content" class="site-main">
    <?php if ( have_posts() ) : ?>
        <section class="posts-list">
            <?php
            while ( have_posts() ) :
                the_post(); ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="post-header">
                        <h2 class="post-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <div class="post-meta">
                            <span class="author">By <?php the_author(); ?></span> |
                            <span class="date"><?php echo get_the_date(); ?></span>
                        </div>
                    </header>

                    <div class="post-content">
                        <?php the_excerpt(); ?>
                    </div>

                    <footer class="post-footer">
                        <a href="<?php the_permalink(); ?>">Read More →</a>
                    </footer>
                </article>

            <?php endwhile; ?>

            <div class="pagination">
                <?php
                echo paginate_links();
                ?>
            </div>
        </section>

    <?php else : ?>
        <p>No posts found.</p>
    <?php endif; ?>
</main>

<?php
get_sidebar();
get_footer();
?>
