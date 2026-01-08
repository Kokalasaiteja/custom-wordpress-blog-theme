<?php
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

    <header class="entry-header">
        <h1 class="entry-title"><?php the_title(); ?></h1>
        <div class="entry-meta">
            <span class="author">By <?php the_author(); ?></span> |
            <span class="date"><?php echo get_the_date(); ?></span> |
            <span class="comments-link"><?php comments_popup_link( 'No Comments', '1 Comment', '% Comments' ); ?></span>
        </div>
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

    <footer class="entry-footer">
        <?php
        $categories_list = get_the_category_list(', ');
        if ( $categories_list ) :
            echo '<span class="cat-links">Categories: ' . $categories_list . '</span>';
        endif;

        $tags_list = get_the_tag_list('', ', ');
        if ( $tags_list ) :
            echo '<span class="tags-links">Tags: ' . $tags_list . '</span>';
        endif;
        ?>
    </footer>

    <?php
    if ( comments_open() || get_comments_number() ) :
        comments_template();
    endif;
    ?>

</article>
