<?php
// Template Name: Properties
get_header();
$category = isset($_GET['category']) ? sanitize_text_field($_GET['category']) : '';
?>
<section class="inner-page-banner">
    <img src="<?= get_template_directory_uri() . "/assets/images/banner-1.jpg" ?>" alt="" class="img-fluid">
    <div class="inner-page-banner-content">
        <div class="container">
            <h1><?=isset($_GET['category']) ? sanitize_text_field($_GET['category']) : 'Properties'; ?></h1>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="row gy-4">
                    <?php
                    // Get the category from the URL
                    $category = isset($_GET['category']) ? sanitize_text_field($_GET['category']) : '';

                    // Set up the property query arguments
                    $propertyQuery = [
                        'post_type' => 'properties',
                        'post_status' => 'publish',
                        'orderby' => 'number',
                        'order' => 'DESC',
                    ];

                    // Add tax query if a category is set
                    if (!empty($category)) {
                        $propertyQuery['tax_query'] = [
                            [
                                'taxonomy' => 'properties_category', // Adjust taxonomy slug as necessary
                                'field' => 'name',
                                'terms' => $category,
                            ],
                        ];
                    }

                    // Execute the query
                    $property2 = new WP_Query($propertyQuery);

                    // Check if there are properties
                    if ($property2->have_posts()):
                        while ($property2->have_posts()):
                            $property2->the_post();
                            $propertyImg = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
                            $propertyInfo = get_field("property_info", get_the_ID()); // Get the current post ID
                    
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <a href="<?= esc_url(get_the_permalink()); ?>"
                                    style="color: var(--body-bg-black-color); text-decoration: none;">
                                    <div class="card property-card">
                                        <div class="card-image">
                                            <?php if (!empty($propertyImg)): ?>
                                                <img src="<?= esc_url($propertyImg[0]); ?>" class="card-img-top"
                                                    alt="<?= esc_attr(get_the_title()); ?>">
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-body">
                                            <h3 class="card-title"><?= esc_html(get_the_title()); ?></h3>
                                            <ul>
                                                <?php if (!empty($propertyInfo['sqft'])): ?>
                                                    <li>
                                                        <svg aria-hidden="true" class="e-font-icon-svg e-fas-ruler-combined"
                                                            viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M160 288h-56c-4.42 0-8-3.58-8-8v-16c0-4.42 3.58-8 8-8h56v-64h-56c-4.42 0-8-3.58-8-8v-16c0-4.42 3.58-8 8-8h56V96h-56c-4.42 0-8-3.58-8-8V72c0-4.42 3.58-8 8-8h56V32c0-17.67-14.33-32-32-32H32C14.33 0 0 14.33 0 32v448c0 2.77.91 5.24 1.57 7.8L160 329.38V288zm320 64h-32v56c0 4.42-3.58 8-8 8h-16c-4.42 0-8-3.58-8-8v-56h-64v56c0 4.42-3.58 8-8 8h-16c-4.42 0-8-3.58-8-8v-56h-64v56c0 4.42-3.58 8-8 8h-16c-4.42 0-8-3.58-8-8v-56h-41.37L24.2 510.43c2.56.66 5.04 1.57 7.8 1.57h448c17.67 0 32-14.33 32-32v-96c0-17.67-14.33-32-32-32z">
                                                            </path>
                                                        </svg>
                                                        <span><?= esc_html($propertyInfo['sqft']); ?> sqft</span>
                                                    </li>
                                                <?php endif; ?>
                                                <?php if (!empty($propertyInfo['location'])): ?>
                                                    <li>
                                                        <svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt"
                                                            viewBox="0 0 384 512" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z">
                                                            </path>
                                                        </svg>
                                                        <span><?= esc_html($propertyInfo['location']); ?></span>
                                                    </li>
                                                <?php endif; ?>
                                                <?php if (!empty($propertyInfo['possession_starts'])): ?>
                                                    <li>
                                                        <svg aria-hidden="true" class="e-font-icon-svg e-fas-exclamation-circle"
                                                            viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M504 256c0 136.997-111.043 248-248 248S8 392.997 8 256C8 119.083 119.043 8 256 8s248 111.083 248 248zm-248 50c-25.405 0-46 20.595-46 46s20.595 46 46 46 46-20.595 46-46-20.595-46-46-46zm-43.673-165.346l7.418 136c.347 6.364 5.609 11.346 11.982 11.346h48.546c6.373 0 11.635-4.982 11.982-11.346l7.418-136c.375-6.874-5.098-12.654-11.982-12.654h-63.383c-6.884 0-12.356 5.78-11.981 12.654z">
                                                            </path>
                                                        </svg>
                                                        <span><?= esc_html($propertyInfo['possession_starts']); ?></span>
                                                    </li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata(); // Reset post data after the loop
                    else:
                        ?>
                        <div class="col-12 text-center">
                            <h2>No Properties Found</h2>
                            <p>Unfortunately, there are no properties available in this category.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
</section>
<?php
get_footer();
?>