<?php
function custom_scripts()
{

    /* <!------------------------- STYLE -------------------------!> */
    wp_enqueue_style('bootstrap-css', "https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css", [], 1);
    wp_enqueue_style('bootstrap-icons-css', "https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css", [], 1);
    wp_enqueue_style('swiper-css', "https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.css", [], 1);
    wp_enqueue_style('aos-css', "https://unpkg.com/aos@2.3.1/dist/aos.css", [], 1);
    wp_enqueue_style('custom-css', get_template_directory_uri() . "/assets/css/style.css", [], 1);

    /* <!------------------------- SCRIPT -------------------------!> */
    wp_enqueue_script("jQuery", "https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js", [], 1, true);
    wp_enqueue_script("bootstrap-js", "https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js", [], 1, true);
    wp_enqueue_script("swiper-js", "https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js", [], 1, true);
    wp_enqueue_script("aos-js", "https://unpkg.com/aos@2.3.1/dist/aos.js", [], 1, true);
    wp_enqueue_script("main-js", get_template_directory_uri() . "/assets/js/main.js", [], 1, true);

    if (is_singular('properties')) {
        wp_enqueue_style('fancybox-scss', "https://raw.githack.com/SochavaAG/example-mycode/master/pens/1_plugins/fancybox-3.1.25/jquery.fancybox.min.css", [], 1);
        wp_enqueue_style('property-single-css', get_template_directory_uri() . "/assets/css/property-single.css", [], 1);
        wp_enqueue_script("jquery.fancybox-js", "https://raw.githack.com/SochavaAG/example-mycode/master/pens/1_plugins/fancybox-3.1.25/jquery.fancybox.min.js", [], 1, true);
        wp_enqueue_script("property-single-js", get_template_directory_uri() . "/assets/js/property-single.js", [], 1, true);
    }

}

add_action("wp_enqueue_scripts", "custom_scripts");
