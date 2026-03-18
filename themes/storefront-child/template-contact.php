<?php
/**
 * The template for displaying contact pages.
 *
 * Template Name: contact
 *
 * @package storefront
 */

get_header(); ?>

<div id="primary" class="content-area about-section">
    <main id="main" class="site-main" role="main">

        <?php
			while ( have_posts() ) :
				the_post();?>

        <div class="contact-left-section col2-set">
            <h2><?php the_field("section_1_title");?></h2>
            <div class="contact-form">
                <?php the_content();?>
            </div>
        </div>
        <div class="contact-right-section" id="order_review">
            <?php if (have_rows('section_1_repeater')) : ?>
            <?php while (have_rows('section_1_repeater')) : the_row(); ?>
            <div class="contact-right-section-description">
                <h3><?php the_sub_field("section_1_repeater_title");?></h3>
                <?php the_sub_field("section_1_repeater_content");?>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>

            <h3><?php the_field("section_1_right_title");?></h3>
            <div class="socia-site-icons row">
                <?php $Case = get_field('section_1_right_repeater');
                    if (is_array($Case)) {
                        foreach ($Case as $Case_list) {
                    ?>
                <div class="social-icon-app">
                    <a target="_blank" href="<?php echo $Case_list['icon_url']; ?>">
                        <img src="<?php echo $Case_list['icon']; ?>" alt="">
                    </a>
                </div>
                <?php
                        }
                    }
                    ?>
            </div>
        </div>

        <div class="contact-section-2">
            <div class="col-md-12 contact-section-2-image">
                <img src="<?php the_field("contact_image");?>" alt="">
            </div>
        </div>
        <?php
			endwhile; // End of the loop.
			?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();