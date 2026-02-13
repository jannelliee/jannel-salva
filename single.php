<?php get_header(); ?>

<section class="container single-post">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
            the_title('<h1>', '</h1>');
            the_content();
        endwhile;
    endif;
    ?>
</section>

<?php get_footer(); ?>
