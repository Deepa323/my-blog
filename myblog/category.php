
<?php get_header(); ?>

<div class="container">
    <h1 class="page-title">
        <?php single_cat_title(); ?> <!-- Dynamically displays category name -->
    </h1>

    <?php if (have_posts()) : ?>
        <div class="blog-list">
            <?php while (have_posts()) : the_post(); ?>
                <article class="blog-item">
                    <h2>
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div class="meta">
                        <span>Posted on <?php echo get_the_date(); ?> | By <?php the_author(); ?></span>
                    </div>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="thumb">
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); ?></a>
                        </div>
                    <?php endif; ?>
                    <p><?php the_excerpt(); ?></p>
                    <a href="<?php the_permalink(); ?>" class="read-more">Read More →</a>
                </article>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else : ?>
        <p>No posts found in this category.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>


