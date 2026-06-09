<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-gray-50 text-gray-900 font-sans'); ?>>
    <section id="gotop" class="container mx-auto">
        <header class="py-4 flex justify-between items-center">
            <a href="<?php echo site_url();?>" class="font-semibold text-2xl">eli<span
                    class="text-orange-600">ott</span></a>

            <?php 
                    if ( is_front_page() ) {
    // This displays the menu designated for the homepage
    wp_nav_menu( array(
        'theme_location' => 'frontPageMenu',
        'container'      => 'ul',
        'menu_class'     => 'flex space-x-4'
    ) );
} else {
    // This displays the menu for all other pages
    wp_nav_menu( array(
       'theme_location' => 'otherPagesMenu',
        'container'      => 'ul',
        'menu_class'     => 'flex space-x-4'
    ) );
}
                    ?>

            <!-- <ul class="flex space-x-4">
               
                 // <li><a href="#about">About</a></li>
                // <li><a href="#blog">Blog</a></li>
                // <li><a href="#contact">Contact</a></li> 
            </ul> -->
        </header>
    </section>