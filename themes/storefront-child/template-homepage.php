<?php
/**
 * The template for displaying the homepage.
 *
 * This page template will display any functions hooked into the `homepage` action.
 * By default this includes a variety of product displays and the page content itself. To change the order or toggle these components
 * use the Homepage Control plugin.
 * https://wordpress.org/plugins/homepage-control/
 *
 * Template name: Homepage
 *
 * @package storefront
 */

get_header(); ?>

<div class="header-slider">
    <?php if (have_rows('section_1_slider')) : ?>
    <?php while (have_rows('section_1_slider')) : the_row(); ?>
    <div class="header-slider-section">
        <div class="header-slider-left-image">
            <?php if (get_sub_field("section_1_slider_image")): ?>
            <img src="<?php the_sub_field("section_1_slider_image");?>" alt="">
            <?php endif;?>
        </div>
        <div class="header-slider-center-image">
            <div class="header-slider-description">
                <h1><?php the_sub_field("slider_title");?></h1>
                <span><?php the_sub_field("slider_second_title");?></span>
                <?php the_sub_field("slider_content");?>
                <?php if (get_sub_field("slider_text")): ?>
                <div class="header-button">
                    <a href="<?php the_sub_field("slider_text_url");?>"> <?php the_sub_field("slider_text");?></a>
                </div>
                <?php endif;?>
            </div>
        </div>
        <?php if (get_sub_field("section_1_slider_second_image")): ?>
        <div class="header-slider-right-image">
            <img src="<?php the_sub_field("section_1_slider_second_image");?>" alt="">
        </div>
        <?php endif;?>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>
</div>

<div class="col-full">
    <div id="primary" class="content-area">
        <main id="main" class="site-main" role="main">

            <?php
			/**
			 * Functions hooked in to homepage action
			 *
			 * @hooked storefront_homepage_content      - 10
			 * @hooked storefront_product_categories    - 20
			 * @hooked storefront_recent_products       - 30
			 * @hooked storefront_popular_products      - 50
             * @hooked storefront_featured_products     - 40
			 * @hooked storefront_on_sale_products      - 60
			 * @hooked storefront_best_selling_products - 70
			 */
			// do_action( 'homepage' );
			?>

            <div class="home-section-4">
                <h2><?php the_field("section_2_title");?></h2>
                <?php the_field("section_2_content");?>
                <div class="home-section-4-description">
                    <?php if (have_rows('section_2_repeater')) : ?>
                    <?php while (have_rows('section_2_repeater')) : the_row(); ?>
                    <div class="home-section-4-image">
                        <a href="<?php the_sub_field("section_2_repeater_url");?>">
                            <img src="<?php the_sub_field("section_2_repeater_image");?>" alt="">
                        </a>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>


            <div class="container home-section-5">
                <h2><?php the_field("section_3_heading");?></h2>

                <?php $cn = 0;
                 if (have_rows('section_3_repeater')) : ?>
                <?php while (have_rows('section_3_repeater')) : the_row(); ?>
                <div class="row <?php echo $cn % 2 == 0 ? 'cn-left' : 'cn-right ' ?>">

                    <?php if ($cn % 2 === 0) { ?>
                    <div class="home-section-5-left">
                        <div class="home-section-5-description home-section-5-text-section">
                            <h3><?php the_sub_field("section_3_repeater_title");?></h3>
                            <?php the_sub_field("section_3_repeater_content");?>
                            <div class="home-section-5-button">
                                <a href="<?php the_sub_field("section_3_repeater_url");?>">
                                    <?php the_sub_field("section_3_repeater_text");?>
                                </a>
                            </div>
                        </div>
                        <div class="home-section-5-image-1 home-section-5-description">
                            <img src="<?php the_sub_field("section_3_repeater_image");?>" alt="">
                        </div>
                        <div class="home-section-5-image-2 home-section-5-description">
                            <img src="<?php the_sub_field("section_3_repeater_image_2");?>" alt="">
                        </div>
                    </div>

                    <?php } ?>

                    <?php if ($cn % 2 !== 0) { ?>
                    <div class="home-section-5-left">
                        <div class="home-section-5-image-1 home-section-5-description">
                            <img src="<?php the_sub_field("section_3_repeater_image");?>" alt="">
                        </div>
                        <div class="home-section-5-image-2 home-section-5-description">
                            <img src="<?php the_sub_field("section_3_repeater_image_2");?>" alt="">
                        </div>
                        <div class="home-section-5-description home-section-5-text-section">
                            <h3><?php the_sub_field("section_3_repeater_title");?></h3>
                            <?php the_sub_field("section_3_repeater_content");?>
                            <div class="home-section-5-button">
                                <a href="<?php the_sub_field("section_3_repeater_url");?>">
                                    <?php the_sub_field("section_3_repeater_text");?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
                <?php $cn++ ?>
                <?php endwhile;  ?>
                <?php endif; ?>
            </div>


            <div class="home-section-3-repeater">
                <h2><?php the_field("section_4_title");?></h2>
                <?php the_field("section_4_content");?>
            </div>
            <div class="row home-section-3">

                <?php
                        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                        $args = array(
                            'post_type' => 'product',
                            'order' => 'DESC',
                            'orderby' => 'ID',
                        );

                        $the_query = new WP_Query($args);
                        if ($the_query->have_posts()) {
                            while ($the_query->have_posts()) {
                                $the_query->the_post(); ?>

                <div class="home-section-3-slider">
                    <article>
                        <div class="home-section-3-slider-image" itemprop="BlogPosting">
                            <a href="<?php the_permalink() ?>">
                                <div itemprop="thumbnailUrl" class="card-image">
                                    <?php the_post_thumbnail() ?>
                                </div>
                            </a>
                        </div>
                    </article>
                </div>
                <?php
                            }
                        } else {
                            // no posts found
                        }
                        /* Restore original Post Data */
                        wp_reset_postdata(); ?>
            </div>


            <div class="home-section-2">
                <div class="home-section-2-left">
                    <?php if (have_rows('section_5_repeater')) : ?>
                    <?php while (have_rows('section_5_repeater')) : the_row(); ?>
                    <?php the_sub_field("video");?>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <div class="home-section-2-right">
                    <?php if (have_rows('section_5_repeater')) : ?>
                    <?php while (have_rows('section_5_repeater')) : the_row(); ?>
                    <div>
                        <div class="home-section-2-right-description">
                            <div class="home-section-2-right-heading">
                                <h2><?php the_sub_field("heading");?></h2>
                                <span><?php the_sub_field("title");?></span>
                            </div>
                            <img src="<?php the_sub_field("icon");?>" alt="">
                        </div>
                        <div class="home-section-2-right-description-bottom">
                            <img src="<?php the_sub_field("image");?>" alt="">
                            <div class="home-section-2-right-bottom">
                                <?php the_sub_field("content");?>
                                <div class="home-section-2-name">
                                    <div class="home-section-2-line"></div>
                                    <span><?php the_sub_field("name");?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>

        </main><!-- #main -->
    </div><!-- #primary -->
</div><!-- #primary -->
<?php
 get_footer();