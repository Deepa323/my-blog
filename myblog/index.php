<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <article <?php post_class('post'); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
      <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
    <?php endif; ?>
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <p class="meta">
      Posted on <?php echo esc_html( get_the_date() ); ?>
      by <?php the_author_posts_link(); ?> ·
      <?php comments_popup_link( '0 Comments', '1 Comment', '% Comments' ); ?>
    </p>
    <div><?php the_excerpt(); ?></div>
  </article>
<?php endwhile; the_posts_pagination(); else: ?>
  <p>No posts yet.</p>
<?php endif; ?>
<?php get_sidebar(); ?>
<?php get_footer(); ?>