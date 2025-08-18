<?php
if ( post_password_required() ) return;
?>

<section id="comments" class="comments-area">
  <?php if ( have_comments() ) : ?>
    <h2 class="comments-title">
      <?php
      printf( _nx( 'One Comment', '%1$s Comments', get_comments_number(), 'comments title', 'myblog' ),
        number_format_i18n( get_comments_number() ) );
      ?>
    </h2>

    <ol class="comment-list">
      <?php
      wp_list_comments( [
        'style'       => 'ol',
        'avatar_size' => 50,
        'short_ping'  => true,
        'reply_text'  => '↪ Reply',
      ] );
      ?>
    </ol>

    <?php the_comments_navigation(); ?>
  <?php endif; ?>

  <?php if ( comments_open() ) : ?>
    <div class="comment-form-wrap">
      <?php comment_form(); ?>
    </div>
  <?php endif; ?>
</section>
