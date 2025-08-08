<?php
get_header();
?>

<div class="container">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

        <article class="event-detail" style="border:1px solid #ccc; padding:20px; border-radius:10px;">
            <h1><?php the_title(); ?></h1>

            <?php if ( has_post_thumbnail() ) : ?>
                <div><?php the_post_thumbnail( 'large' ); ?></div>
            <?php endif; ?>

            <p><strong>Date:</strong> <?php echo esc_html( get_post_meta( get_the_ID(), '_ce_event_date', true ) ); ?></p>
            <p><strong>Venue:</strong> <?php echo esc_html( get_post_meta( get_the_ID(), '_ce_event_venue', true ) ); ?></p>
            <p><strong>Registration Link:</strong>
                <?php
                $link = get_post_meta( get_the_ID(), '_ce_event_link', true );
                if ( $link ) {
                    echo '<a href="' . esc_url( $link ) . '" target="_blank" rel="noopener noreferrer">Register Here</a>';
                }
                ?>
            </p>

            <div class="event-content">
                <?php the_content(); ?>
            </div>
        </article>

    <?php endwhile; endif; ?>
</div>

<?php
get_footer();
?>
