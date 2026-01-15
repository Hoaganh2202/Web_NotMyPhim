<?php get_header(); ?>

<main id="primary" class="site-main">
    <?php
    while (have_posts()) :
        the_post();
        ?>
        <h1><?php the_title(); ?></h1>
        <div><?php the_content(); ?></div>

        <?php
        $video_url = get_field('link_video');
        if ($video_url): ?>
            <video controls width="100%" style="max-width: 720px;">
                <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
                Trình duyệt không hỗ trợ video.
            </video>
        <?php else: ?>
            <p><em>Không có video</em></p>
        <?php endif;
    endwhile;
    ?>
</main>

<?php get_footer(); ?>
