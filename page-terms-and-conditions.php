<?php

/**
 * Template Name: Terms and Conditions
 */
?>

<?php get_header(); ?>

<!-- Main content -->
<main class="main-about">
    <?php while (have_posts()) : the_post(); ?>

        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <?php if (function_exists("rank_math_the_breadcrumbs")) rank_math_the_breadcrumbs(); ?>
        </div>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <div class="page-content">
                <?php the_content(); ?>
            </div>

        </article>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>