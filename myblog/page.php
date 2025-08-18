<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <article <?php post_class('post'); ?>>
    <h1><?php the_title(); ?></h1>
    <div class="content"><?php the_content(); ?></div>
  </article>
<?php endwhile; endif; ?>
<?php get_footer(); ?>

archive.php
<?php get_header(); ?>
<h1><?php the_archive_title(); ?></h1>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <article <?php post_class('post'); ?>>
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <p class="meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author_posts_link(); ?></p>
    <?php if ( has_post_thumbnail() ) the_post_thumbnail('medium'); ?>
    <div><?php the_excerpt(); ?></div>
  </article>
<?php endwhile; the_posts_pagination(); else: ?>
  <p>No posts found.</p>
<?php endif; ?>
<?php get_footer(); ?>

sidebar.php (optional)
<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
  <aside class="sidebar">
    <?php dynamic_sidebar( 'sidebar-1' ); ?>
  </aside>
<?php endif; ?>