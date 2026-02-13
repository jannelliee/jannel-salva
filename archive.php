<?php get_header(); ?>

<section class="container blog-archive">
    <h1><?php the_archive_title(); ?></h1>

    <?php if (have_posts()) : ?>
        <div class="blog-grid">
            <?php while (have_posts()) : the_post(); ?>
                <?php get_template_part('template-parts/content', 'post'); ?>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
