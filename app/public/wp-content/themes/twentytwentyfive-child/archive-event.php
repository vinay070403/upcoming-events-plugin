<?php
get_header();
?>

<div class="container">
    <h1>Upcoming Events</h1>

    <?php if ( have_posts() ) : ?>
        <div class="event-list">
            <?php while ( have_posts() ) : the_post(); ?>
                <div class="event-card" style="border:1px solid #ddd; padding:15px; margin-bottom:20px; border-radius:8px;">
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div><?php the_post_thumbnail( 'medium' ); ?></div>
                    <?php endif; ?>

                    <p><strong>Date:</strong> <?php echo esc_html( get_post_meta( get_the_ID(), '_ce_event_date', true ) ); ?></p>
                    <p><strong>Venue:</strong> <?php echo esc_html( get_post_meta( get_the_ID(), '_ce_event_venue', true ) ); ?></p>
                    <p><?php the_excerpt(); ?></p>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="pagination">
            <?php the_posts_pagination(); ?>
        </div>

    <?php else : ?>
        <p>No events found.</p>
    <?php endif; ?>
</div>

<?php
get_footer();
?>
