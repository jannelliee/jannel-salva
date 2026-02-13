<footer class="site-footer">
    <div class="footer-top">
        <div class="container">
            <div class="ft-top-col ft-logo">
                <?php 
                    the_custom_logo(); 
                    echo do_shortcode('[gravityform id="1" title="false" ajax="true"]');
                ?>
            </div>

            <?php if( has_nav_menu('home') ) :?>
            <div class="ft-top-col ft-nav">
                <span>Home</span>
                <nav class="ft-nav-menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'home',
                        'menu_class'     => 'home-menu',
                        'container'      => false,
                    ));
                    ?>
                </nav>
            </div>
            <?php endif; ?>

            <?php if( has_nav_menu('about-us') ) :?>
            <div class="ft-top-col ft-nav">
                <span>About Us</span>
                <nav class="ft-nav-menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'about-us',
                        'menu_class'     => 'about-us-menu',
                        'container'      => false,
                    ));
                    ?>
                </nav>
            </div>
            <?php endif; ?>

            
            <div class="ft-top-col ft-nav">
                <?php if( has_nav_menu('properties') ) :?>
                <span>Properties</span>
                <nav class="ft-nav-menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'properties',
                        'menu_class'     => 'properties-menu',
                        'container'      => false,
                    ));
                    ?>
                </nav>
                <?php endif; ?>
                
                <div class="ft-top-col ft-nav desktop-hidden">
                    <?php if( has_nav_menu('contact') ) :?>
                        <span>Contact</span>
                        <nav class="ft-nav-menu">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'contact',
                                'menu_class'     => 'contact-menu',
                                'container'      => false,
                            ));
                            ?>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
            

            <?php if( has_nav_menu('services') ) :?>
            <div class="ft-top-col ft-nav">
                <span>Services</span>
                <nav class="ft-nav-menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'services',
                        'menu_class'     => 'services-menu',
                        'container'      => false,
                    ));
                    ?>
                </nav>
            </div>
            <?php endif; ?>

            <?php if( has_nav_menu('contact') ) :?>
            <div class="ft-top-col ft-nav hidden-tablet">
                <span>Contact</span>
                <nav class="ft-nav-menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'contact',
                        'menu_class'     => 'contact-menu',
                        'container'      => false,
                    ));
                    ?>
                </nav>
            </div>
            <?php endif; ?>

        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="ft-bottom-col copyright">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All Rights Reserved.</p>
                <p><a href="#">Terms & Conditions</a></p>
            </div>
            <div class="ft-bottom-col socials">
                <?php
                    $social_media_link = get_field('social_media_link', 'option');
                    if($social_media_link['facebook_url']) {
                        echo '<a href="'.$social_media_link['facebook_url'].'" target="_blank"><img src="'.get_stylesheet_directory_uri().'/assets/images/icon-fb.png" alt="Facebook"></a>';
                    }

                    if($social_media_link['linkedin_url']) {
                        echo '<a href="'.$social_media_link['linkedin_url'].'" target="_blank"><img src="'.get_stylesheet_directory_uri().'/assets/images/icon-linkedin.png" alt="Linkedin"></a>';
                    }

                    if($social_media_link['twitter_url']) {
                        echo '<a href="'.$social_media_link['twitter_url'].'" target="_blank"><img src="'.get_stylesheet_directory_uri().'/assets/images/icon-twitter.png" alt="Twitter"></a>';
                    }

                    if($social_media_link['youtube_url']) {
                        echo '<a href="'.$social_media_link['youtube_url'].'" target="_blank"><img src="'.get_stylesheet_directory_uri().'/assets/images/icon-yt.png" alt="Youtube"></a>';
                    }
                ?>
            </div>
        </div>
    </div>
    
</footer>

<?php wp_footer(); ?>
</body>
</html>
