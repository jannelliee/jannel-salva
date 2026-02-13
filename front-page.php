<?php get_header(); ?>

<?php //echo '<pre>'.print_r($cta_button,'true').'</pre>'; ?>


<div class="banner-section">
    <div class="banner-left">
        <div class="banner-inner">
            <?php

                $banner_buttons = get_field('banner_buttons');
                $staticstics = get_field('staticstics');

                if ( get_field('banner_title') ) {
                    echo '<h1>' . get_field('banner_title') . '</h1>';
                }

                if ( get_field('banner_content') ) {
                    echo '<div class="banner-content">' . get_field('banner_content') . '</div>';
                }

                if ( $banner_buttons ) {
                    echo '<div class="banner-btns">';
                        if ( $banner_buttons['button_one'] ) {
                            echo '<a href="'.$banner_buttons['button_one']['url'].'" target="'.$banner_buttons['button_one']['target'].'" class="btn-secondary">'.$banner_buttons['button_one']['title'].'</a>';
                        }

                        if ( $banner_buttons['button_two'] ) {
                            echo '<a href="'.$banner_buttons['button_two']['url'].'" target="'.$banner_buttons['button_two']['target'].'" class="btn-primary">'.$banner_buttons['button_two']['title'].'</a>';
                        }

                    echo '</div>';
                }

                if( $staticstics ) {
                    echo '<div class="banner-stats">';
                        foreach ( $staticstics as $stat ) {
                            // We clean the number just in case there are commas or plus signs
                            $target = preg_replace('/[^0-9]/', '', $stat['stat_number']); 
                            
                            echo '<div class="stat">';
                                echo '<span class="stat-num" data-target="' . $target . '">0</span>';
                                echo '<span class="stat-append">' . $stat['stat_append'] . '</span>';
                                echo '<div class="stat-text">' . $stat['stat_text'] . '</div>';
                            echo '</div>';
                        }
                    echo '</div>';
                }
            ?>
            
        </div>
    </div>

    <div class="banner-right">
        <?php 
            $image = get_field('banner_image');
            $banner_logo = get_field('banner_logo');

            if( !empty( $image ) ): 
                echo '<img src="'.esc_url($image['url']).'" alt="'.esc_attr($image['alt']).'" class="banner-img"  />';
            endif; 

            if( $banner_logo ): 
                echo '<a href="'.esc_url($banner_logo['banner_logo_link']).'" class="banner-logo-link"><img src="'.esc_url($banner_logo['banner_logo_img']['url']).'" alt="'.esc_attr($banner_logo['banner_logo_img']['alt']).'" class="banner-logo"/></a>';
            endif; 
        ?>
    </div>
</div>


<div class="buttons-section">
    <div class="buttons-inner">
        <?php
            $buttons_section = get_field('buttons_section');

            //echo '<pre>'.print_r($buttons_section,'true').'</pre>';

            if( $buttons_section ) {
                foreach ( $buttons_section as $button ) {
                    echo '<div class="bs-btn">';
                        echo '<a href="'.$button['link'].'" class="bs-btn-link">';
                            echo '<span class="bs-btn-img"><img src="'.$button['icon']['url'].'" alt="'.$button['icon']['alt'].'" /></span>';
                            echo '<span class="bs-btn-text">' . $button['text'] . '</span>';
                            echo '<img class="bs-btn-arrow" src="'.get_stylesheet_directory_uri().'/assets/images/arrow.png" alt="Arrow">';
                        echo '</a>';
                    echo '</div>';
                }
            }
        ?>
    </div>
</div>


<div class="properties-section">
    <div class="container flex-section">
        <div class="properties-left flex-left">
            <?php
                get_template_part('template-parts/content-spark'); 

                if ( get_field('properties_title') ) {
                    echo '<h2>' . get_field('properties_title') . '</h2>';
                }

                if ( get_field('properties_content') ) {
                    echo '<div class="properties-content">' . get_field('properties_content') . '</div>';
                }
            ?>
        </div>

        <div class="properties-right flex-right">
            <?php
                $properties_button = get_field('properties_button');
                if ( $properties_button ) {
                    
                    echo '<a href="' . $properties_button['url'].'" target="'.$properties_button['target'].'" class="btn-secondary">' .$properties_button['title']. '</a>';
                }
            ?>
        </div>
    </div>

    <div class="cs-slider-section">
        <div class="container">
            <div class="cs-slick-slider">
                <?php
                $args = array(
                    'post_type' => 'properties',
                    'posts_per_page' => -1, 
                );
                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post(); 
                        $price_raw = get_field('property_price');
                        $clean_price = preg_replace('/[^\d.]/', '', $price_raw);
                        $display_price = $clean_price ? number_format((float)$clean_price) : '0';
                        ?>
                        
                        <div class="cs-card">
                            <div class="card-inner">
                                <div class="image-wrapper">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('large'); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="card-content">
                                    <h3><?php the_title(); ?></h3>
                                    <div class="cs-description">
                                        <p>
                                            <?php 
                                                $content = get_the_content();
                                                $trimmed_content = wp_trim_words($content, 15, '...'); 
                                                echo $trimmed_content; 
                                            ?>
                                            <a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
                                        </p>
                                    </div>
                                    <div class="cs-meta">
                                        <span><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon-bed.png" alt="Bed"><?php the_field('bedroom'); ?>-Bedroom</span>
                                        <span><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon-bath.png" alt="Bath"><?php the_field('bath'); ?>-Bathroom</span>
                                        <?php if(get_field('villa')): ?><span><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon-villa.png" alt="Villa">Villa</span><?php endif; ?>
                                    </div>
                                    <div class="card-footer">
                                        <div class="price-box">
                                            <span>Price</span>
                                            <strong>$<?php echo $display_price; ?></strong>
                                        </div>
                                        <a href="<?php the_permalink(); ?>" class="btn-primary">View Property Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata(); 
                endif; ?>
            </div>

            <div class="slider-controls">
                <div class="slider-counter">
                    <span class="current">01</span> <small>of</small> <span class="total">00</span>
                </div>
                <div class="slider-arrows"></div>
            </div>
        </div>
    </div>

</div>



<div class="clients-section">
    <div class="container flex-section">
        <div class="clients-left flex-left">
            <?php
                if ( get_field('client_title') ) {
                    get_template_part('template-parts/content-spark'); 
                    echo '<h2>' . get_field('client_title') . '</h2>';
                }

                if ( get_field('client_content') ) {
                    echo '<div class="client-content">' . get_field('client_content') . '</div>';
                }
            ?>
        </div>

        <div class="clients-right flex-right">
            <?php
                $client_button = get_field('client_button');
                if ( $client_button ) {
                    
                    echo '<a href="' . $client_button['url'].'" target="'.$client_button['target'].'" class="btn-secondary">' .$client_button['title']. '</a>';
                }
            ?>
        </div>
    </div>

    <div class="cs-slider-section">
        <div class="container">
            <div class="cs-slick-slider">
                <?php
                $args = array(
                    'post_type' => 'testimonials',
                    'posts_per_page' => -1, 
                );
                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post(); 
                        $price_raw = get_field('property_price');
                        $clean_price = preg_replace('/[^\d.]/', '', $price_raw);
                        $display_price = $clean_price ? number_format((float)$clean_price) : '0';
                        ?>
                        
                        <div class="cs-card">
                            <div class="card-inner">
                                <div class="star-rating">
                                    <?php 
                                        $rating_value = get_field('rating');
                                        $stars = ['one'=>1, 'two'=>2, 'three'=>3, 'four'=>4, 'five'=>5];
                                        $count = $stars[$rating_value] ?? 5;
                                        for($i=0; $i<$count; $i++) echo '<span><img src="'.get_stylesheet_directory_uri().'/assets/images/icon-star.png" alt="Star"></span>'; 
                                    ?>
                                </div>
                                <div class="card-content">
                                    <h3><?php the_title(); ?></h3>
                                    <div class="cs-description">
                                        <p><?php echo get_the_content(); ?></p>
                                    </div>
                                </div>

                                <div class="card-testi-cont">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="image-wrapper">
                                            <?php the_post_thumbnail('large'); ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="card-testi-text">
                                        <span class="testi-name"><?php echo the_field('testimonial_name'); ?></span>
                                        <span class="testi-location"><?php echo the_field('testimonial_location'); ?></span>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata(); 
                endif; ?>
            </div>

            <div class="slider-controls">
                <div class="slider-counter">
                    <span class="current">01</span> <small>of</small> <span class="total">00</span>
                </div>
                <div class="slider-arrows"></div>
            </div>
        </div>
        </div>










    </div>
</div>


<div class="faq-section">
    <div class="container flex-section">
        <div class="faq-left flex-left">
            <?php
                if ( get_field('faq_title') ) {
                    get_template_part('template-parts/content-spark'); 
                    echo '<h2>' . get_field('faq_title') . '</h2>';
                }

                if ( get_field('faq_content') ) {
                    echo '<div class="faq-content">' . get_field('faq_content') . '</div>';
                }
            ?>
        </div>

        <div class="faq-right flex-right">
            <?php
                $faq_button = get_field('faq_button');
                if ( $faq_button ) {
                    
                    echo '<a href="' . $faq_button['url'].'" target="'.$faq_button['target'].'" class="btn-secondary">' .$faq_button['title']. '</a>';
                }
            ?>
        </div>
    </div>

    <div class="cs-slider-section">
        <div class="container">
            <div class="cs-slick-slider">
                <?php
                $args = array(
                    'post_type' => 'faq',
                    'posts_per_page' => -1, 
                );
                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post(); 
                        ?>
                        
                        <div class="cs-card">
                            <div class="card-inner">
                                <div class="card-content">
                                    <h3><?php the_title(); ?></h3>
                                    <div class="cs-description">
                                        <p><?php echo get_the_content(); ?></p>
                                    </div>
                                    <a href="<?php the_permalink(); ?>" class="btn-secondary">Read More</a>
                                </div>
                            
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata(); 
                endif; ?>
            </div>

            <div class="slider-controls">
                <div class="slider-counter">
                    <span class="current">01</span> <small>of</small> <span class="total">00</span>
                </div>
                <div class="slider-arrows"></div>
            </div>
        </div>
        </div>
    </div>





</div>



<div class="cta-section">
    <div class="container flex-section">
        <div class="cta-left flex-left">
            <?php
                if ( get_field('cta_title') ) {
                    echo '<h2>' . get_field('cta_title') . '</h2>';
                }

                if ( get_field('cta_content') ) {
                    echo '<div class="cta-content">' . get_field('cta_content') . '</div>';
                }
            ?>
        </div>

        <div class="cta-right flex-right">
            <?php
                $cta_button = get_field('cta_button');
                if ( $cta_button ) {
                    
                    echo '<a href="' . $cta_button['url'].'" target="'.$cta_button['target'].'" class="btn-primary">' .$cta_button['title']. '</a>';
                }
            ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
