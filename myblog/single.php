<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <article <?php post_class('post'); ?>>
    <h1><?php the_title(); ?></h1>
    <p class="meta">
      Posted on <?php echo esc_html( get_the_date() ); ?>
      by <?php the_author_posts_link(); ?> ·
      <?php comments_number( '0 Comments', '1 Comment', '% Comments' ); ?>
    </p>

    <?php if ( has_post_thumbnail() ) the_post_thumbnail( 'large' ); ?>

    <div class="content">
      <?php the_content(); ?>
    </div>

    <div class="author-box">
      <div class="author-avatar"><?php echo get_avatar( get_the_author_meta('ID'), 64 ); ?></div>
      <div>
        <strong><?php the_author_posts_link(); ?></strong>
        <p><?php echo wp_kses_post( get_the_author_meta('description') ); ?></p>
      </div>
    </div>

    <div class="post-tax">
      <p><?php the_category(', '); ?> <?php the_tags( ' · Tags: ', ', ' ); ?></p>
    </div>
  </article>

<?php comments_template(); ?>

<?php endwhile; endif; ?>
<?php get_footer(); ?>