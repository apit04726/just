<?php
// Template Name: Homepage
get_header();
?>
<section class="hero-banner">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="<?= get_template_directory_uri() . "/assets/images/banner-1.jpg" ?>" alt=""
                    class="img-fluid bg-image">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 mb-3 mb-lg-4">
                            <h2>Your Path to Real Estate Excellence Starts Now</h2>
                            <p>Discover Your Ideal Home and Lucrative Investment Opportunities with Perfect Homz</p>
                        </div>
                        <div class="col-lg-8 d-flex gap-3 flex-column align-items-start flex-lg-row">
                            <a href="<?= get_the_permalink(156); ?>" class="btn btn-outline-danger">Explore Properties
                                <svg aria-hidden="true" class="e-font-icon-svg e-fas-external-link-alt"
                                    viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M432,320H400a16,16,0,0,0-16,16V448H64V128H208a16,16,0,0,0,16-16V80a16,16,0,0,0-16-16H48A48,48,0,0,0,0,112V464a48,48,0,0,0,48,48H400a48,48,0,0,0,48-48V336A16,16,0,0,0,432,320ZM488,0h-128c-21.37,0-32.05,25.91-17,41l35.73,35.73L135,320.37a24,24,0,0,0,0,34L157.67,377a24,24,0,0,0,34,0L435.28,133.32,471,169c15,15,41,4.5,41-17V24A24,24,0,0,0,488,0Z">
                                    </path>
                                </svg></a>
                            <a href="<?= get_the_permalink(180); ?>" class="btn btn-outline-white">Contact Now <svg
                                    aria-hidden="true" class="e-font-icon-svg e-fas-long-arrow-alt-right"
                                    viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M313.941 216H12c-6.627 0-12 5.373-12 12v56c0 6.627 5.373 12 12 12h301.941v46.059c0 21.382 25.851 32.09 40.971 16.971l86.059-86.059c9.373-9.373 9.373-24.569 0-33.941l-86.059-86.059c-15.119-15.119-40.971-4.411-40.971 16.971V216z">
                                    </path>
                                </svg></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <img src="<?= get_template_directory_uri() . "/assets/images/banner-2.jpg" ?>" alt=""
                    class="img-fluid bg-image">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 mb-3 mb-lg-4">
                            <h2>Your Gateway to Real Estate Triumph Awaits</h2>
                            <p>Unlock the Door to Your Dream Home and Exceptional Investment Opportunities with Perfect
                                Homz</p>
                        </div>
                        <div class="col-lg-8 d-flex gap-3 flex-column align-items-start flex-lg-row">
                            <a href="<?= get_the_permalink(156); ?>" class="btn btn-outline-danger">Explore Properties
                                <svg aria-hidden="true" class="e-font-icon-svg e-fas-external-link-alt"
                                    viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M432,320H400a16,16,0,0,0-16,16V448H64V128H208a16,16,0,0,0,16-16V80a16,16,0,0,0-16-16H48A48,48,0,0,0,0,112V464a48,48,0,0,0,48,48H400a48,48,0,0,0,48-48V336A16,16,0,0,0,432,320ZM488,0h-128c-21.37,0-32.05,25.91-17,41l35.73,35.73L135,320.37a24,24,0,0,0,0,34L157.67,377a24,24,0,0,0,34,0L435.28,133.32,471,169c15,15,41,4.5,41-17V24A24,24,0,0,0,488,0Z">
                                    </path>
                                </svg></a>
                            <a href="<?= get_the_permalink(180); ?>" class="btn btn-outline-white">Contact Now <svg
                                    aria-hidden="true" class="e-font-icon-svg e-fas-long-arrow-alt-right"
                                    viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M313.941 216H12c-6.627 0-12 5.373-12 12v56c0 6.627 5.373 12 12 12h301.941v46.059c0 21.382 25.851 32.09 40.971 16.971l86.059-86.059c9.373-9.373 9.373-24.569 0-33.941l-86.059-86.059c-15.119-15.119-40.971-4.411-40.971 16.971V216z">
                                    </path>
                                </svg></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-3-box">
    <div class="grid">
        <?php
        // Fetch terms from the 'properties_category' taxonomy
        $terms = get_terms(array(
            'taxonomy' => 'properties_category',
            'hide_empty' => false,
        ));

        // Check if terms exist
        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                // Retrieve the custom field for the term
                $image = get_field("image", "properties_category_" . $term->term_id);
                ?>
                <div class="grid-item">
                    <a href="<?= get_the_permalink(156) . '?category=' . $term->name ?>">
                        <img src="<?= esc_url($image); ?>" alt="<?= esc_attr($term->name); ?>" class="img-fluid bg-image">
                        <h3><?= esc_html($term->name); ?></h3>
                    </a>
                </div>
                <?php
            }
        } else {
            echo '<p>No categories found.</p>';
        }
        ?>
    </div>
</section>
<section class="section-padding" id="properties">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-4 mb-lg-5" data-aos="fade-up">
                <h2 class="heading-2 mb-0">Trending Properties</h2>
            </div>
            <div class="col-12 mb-4 mb-lg-5">
                <div class="row gy-4">
                    <?php
                    $propertyQuery = [
                        'post_type' => 'properties',
                        'post_status' => 'publish',
                        'orderby' => 'number',
                        'order' => 'DESC',
                    ];

                    $property2 = new WP_Query($propertyQuery);
                    while ($property2->have_posts()) {
                        $property2->the_post();
                        $propertyImg = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
                        $propertyInfo = get_field("property_info", $post->ID); // Use $post->ID to get the current post ID
                        ?>
                        <div class="col-md-6 col-lg-4">
                            <a href="<?= get_the_permalink($post->ID); ?>"
                                style="color: var(--body-bg-black-color); text-decoration: none;">
                                <div class="card property-card">
                                    <div class="card-image">
                                        <?php if (isset($propertyImg)): ?>
                                            <img src="<?php echo $propertyImg[0]; ?>" class="card-img-top"
                                                alt="<?php the_title(); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-body">
                                        <h3 class="card-title"><?php the_title(); ?></h3>
                                        <ul>
                                            <?php if (!empty($propertyInfo['sqft'])): ?>
                                                <li>
                                                    <svg aria-hidden="true" class="e-font-icon-svg e-fas-ruler-combined"
                                                        viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M160 288h-56c-4.42 0-8-3.58-8-8v-16c0-4.42 3.58-8 8-8h56v-64h-56c-4.42 0-8-3.58-8-8v-16c0-4.42 3.58-8 8-8h56V96h-56c-4.42 0-8-3.58-8-8V72c0-4.42 3.58-8 8-8h56V32c0-17.67-14.33-32-32-32H32C14.33 0 0 14.33 0 32v448c0 2.77.91 5.24 1.57 7.8L160 329.38V288zm320 64h-32v56c0 4.42-3.58 8-8 8h-16c-4.42 0-8-3.58-8-8v-56h-64v56c0 4.42-3.58 8-8 8h-16c-4.42 0-8-3.58-8-8v-56h-64v56c0 4.42-3.58 8-8 8h-16c-4.42 0-8-3.58-8-8v-56h-41.37L24.2 510.43c2.56.66 5.04 1.57 7.8 1.57h448c17.67 0 32-14.33 32-32v-96c0-17.67-14.33-32-32-32z">
                                                        </path>
                                                    </svg>
                                                    <span><?= $propertyInfo['sqft']; ?> </span>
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
                                                    <span><?= $propertyInfo['location']; ?></span>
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
                                                    <span><?= $propertyInfo['possession_starts']; ?></span>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php
                    }
                    ?>

                </div>
            </div>
            <div class="col-12 d-flex gap-3 flex-wrap align-items-start flex-lg-row justify-content-center"
                data-aos="fade-up">
                <a href="<?= get_the_permalink(156); ?>" class="btn btn-danger">Explore Properties <svg
                        aria-hidden="true" class="e-font-icon-svg e-fas-external-link-alt" viewBox="0 0 512 512"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M432,320H400a16,16,0,0,0-16,16V448H64V128H208a16,16,0,0,0,16-16V80a16,16,0,0,0-16-16H48A48,48,0,0,0,0,112V464a48,48,0,0,0,48,48H400a48,48,0,0,0,48-48V336A16,16,0,0,0,432,320ZM488,0h-128c-21.37,0-32.05,25.91-17,41l35.73,35.73L135,320.37a24,24,0,0,0,0,34L157.67,377a24,24,0,0,0,34,0L435.28,133.32,471,169c15,15,41,4.5,41-17V24A24,24,0,0,0,488,0Z">
                        </path>
                    </svg></a>
                <a href="<?= get_the_permalink(180); ?>" class="btn btn-outline-black">Contact Now <svg
                        aria-hidden="true" class="e-font-icon-svg e-fas-long-arrow-alt-right" viewBox="0 0 448 512"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M313.941 216H12c-6.627 0-12 5.373-12 12v56c0 6.627 5.373 12 12 12h301.941v46.059c0 21.382 25.851 32.09 40.971 16.971l86.059-86.059c9.373-9.373 9.373-24.569 0-33.941l-86.059-86.059c-15.119-15.119-40.971-4.411-40.971 16.971V216z">
                        </path>
                    </svg></a>
            </div>
        </div>
</section>
<section class="testimonials section-padding"
    style="--bg-image: url('<?= get_template_directory_uri() . "/assets/images/bg-08.webp" ?>')">
    <div class="container">
        <div class="row justify-content-center my-5">
            <div class="col-lg-9">
                <div class="testimonial-box">
                    <div class="swiper testimonial-swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="row justify-content-center" data-aos="fade-up">
                                    <div class="col-lg-9">
                                        <p>Perfect Homz made my home-buying experience seamless and enjoyable. Their
                                            team was knowledgeable, professional, and truly cared about my needs. I
                                            found my dream home, and I couldn't be happier!</p>
                                        <h3>Ravi Kumar</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="row justify-content-center" data-aos="fade-up">
                                    <div class="col-lg-9">
                                        <p>The team at Perfect Homz was incredibly helpful in selling my property. They
                                            gave great advice on staging and marketing, and the house sold quickly at a
                                            great price. Thank you!</p>
                                        <h3>Priya Sharma</h3>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="swiper-pagination testimonial-swiper-pagination"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-padding pt-0" id="about">
    <div class="container">
        <div class="row gx-lg-5 gy-4">
            <div class="col-lg-6" data-aos="fade-up">
                <img src="<?= get_template_directory_uri() . "/assets/images/Real-Estate-Agency-in-Bangalore-RSquare-Reality.webp" ?>"
                    alt="" class="img-fluid h-100" style="object-fit: cover">
            </div>
            <div class="col-lg-6" data-aos="fade-up">
                <h2 class="heading-2">
                    About Us
                </h2>
                <p>Perfect Homz is a premier real estate agency based in Bangalore, dedicated to helping clients find
                    their ideal homes and investment properties.</p>
                <p>With a focus on personalized service and deep market expertise, we guide our clients through the
                    vibrant Bangalore real estate landscape, ensuring they discover not just a property but a place to
                    call home. Whether you’re in search of your dream residence or looking for a high-return investment
                    opportunity, trust Perfect Homz to deliver professional guidance and integrity every step of the
                    way.</p>
                <ul class="about-check-list mt-4">
                    <li>
                        <svg aria-hidden="true" class="e-font-icon-svg e-fas-check" viewBox="0 0 512 512"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z">
                            </path>
                        </svg>
                        <span>Personalized Service</span>
                    </li>
                    <li>
                        <svg aria-hidden="true" class="e-font-icon-svg e-fas-check" viewBox="0 0 512 512"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z">
                            </path>
                        </svg>
                        <span>Market Expertise</span>
                    </li>
                    <li>
                        <svg aria-hidden="true" class="e-font-icon-svg e-fas-check" viewBox="0 0 512 512"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z">
                            </path>
                        </svg>
                        <span>Trustworthy Guidance</span>
                    </li>
                    <li>
                        <svg aria-hidden="true" class="e-font-icon-svg e-fas-check" viewBox="0 0 512 512"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z">
                            </path>
                        </svg>
                        <span>High-Return Investments</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="container">
        <div class="row gy-4" data-aos="fade-up">
            <div class="col-lg-3">
                <div class="card card-black-box">
                    <svg aria-hidden="true" class="e-font-icon-svg e-fas-home" viewBox="0 0 576 512"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M280.37 148.26L96 300.11V464a16 16 0 0 0 16 16l112.06-.29a16 16 0 0 0 15.92-16V368a16 16 0 0 1 16-16h64a16 16 0 0 1 16 16v95.64a16 16 0 0 0 16 16.05L464 480a16 16 0 0 0 16-16V300L295.67 148.26a12.19 12.19 0 0 0-15.3 0zM571.6 251.47L488 182.56V44.05a12 12 0 0 0-12-12h-56a12 12 0 0 0-12 12v72.61L318.47 43a48 48 0 0 0-61 0L4.34 251.47a12 12 0 0 0-1.6 16.9l25.5 31A12 12 0 0 0 45.15 301l235.22-193.74a12.19 12.19 0 0 1 15.3 0L530.9 301a12 12 0 0 0 16.9-1.6l25.5-31a12 12 0 0 0-1.7-16.93z">
                        </path>
                    </svg>
                    <h3 class="heading-2">100 +</h3>
                    <span>Properties Listed</span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card card-black-box">
                    <svg aria-hidden="true" class="e-font-icon-svg e-far-thumbs-up" viewBox="0 0 512 512"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M466.27 286.69C475.04 271.84 480 256 480 236.85c0-44.015-37.218-85.58-85.82-85.58H357.7c4.92-12.81 8.85-28.13 8.85-46.54C366.55 31.936 328.86 0 271.28 0c-61.607 0-58.093 94.933-71.76 108.6-22.747 22.747-49.615 66.447-68.76 83.4H32c-17.673 0-32 14.327-32 32v240c0 17.673 14.327 32 32 32h64c14.893 0 27.408-10.174 30.978-23.95 44.509 1.001 75.06 39.94 177.802 39.94 7.22 0 15.22.01 22.22.01 77.117 0 111.986-39.423 112.94-95.33 13.319-18.425 20.299-43.122 17.34-66.99 9.854-18.452 13.664-40.343 8.99-62.99zm-61.75 53.83c12.56 21.13 1.26 49.41-13.94 57.57 7.7 48.78-17.608 65.9-53.12 65.9h-37.82c-71.639 0-118.029-37.82-171.64-37.82V240h10.92c28.36 0 67.98-70.89 94.54-97.46 28.36-28.36 18.91-75.63 37.82-94.54 47.27 0 47.27 32.98 47.27 56.73 0 39.17-28.36 56.72-28.36 94.54h103.99c21.11 0 37.73 18.91 37.82 37.82.09 18.9-12.82 37.81-22.27 37.81 13.489 14.555 16.371 45.236-5.21 65.62zM88 432c0 13.255-10.745 24-24 24s-24-10.745-24-24 10.745-24 24-24 24 10.745 24 24z">
                        </path>
                    </svg>
                    <h3 class="heading-2">95 %</h3>
                    <span>Customer Satisfaction Rate</span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card card-black-box">
                    <svg aria-hidden="true" class="e-font-icon-svg e-fas-chart-line" viewBox="0 0 512 512"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M496 384H64V80c0-8.84-7.16-16-16-16H16C7.16 64 0 71.16 0 80v336c0 17.67 14.33 32 32 32h464c8.84 0 16-7.16 16-16v-32c0-8.84-7.16-16-16-16zM464 96H345.94c-21.38 0-32.09 25.85-16.97 40.97l32.4 32.4L288 242.75l-73.37-73.37c-12.5-12.5-32.76-12.5-45.25 0l-68.69 68.69c-6.25 6.25-6.25 16.38 0 22.63l22.62 22.62c6.25 6.25 16.38 6.25 22.63 0L192 237.25l73.37 73.37c12.5 12.5 32.76 12.5 45.25 0l96-96 32.4 32.4c15.12 15.12 40.97 4.41 40.97-16.97V112c.01-8.84-7.15-16-15.99-16z">
                        </path>
                    </svg>
                    <h3 class="heading-2">30 %</h3>
                    <span>Average Increase in Property Value</span>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card card-black-box">
                    <svg aria-hidden="true" class="e-font-icon-svg e-far-handshake" viewBox="0 0 640 512"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M519.2 127.9l-47.6-47.6A56.252 56.252 0 0 0 432 64H205.2c-14.8 0-29.1 5.9-39.6 16.3L118 127.9H0v255.7h64c17.6 0 31.8-14.2 31.9-31.7h9.1l84.6 76.4c30.9 25.1 73.8 25.7 105.6 3.8 12.5 10.8 26 15.9 41.1 15.9 18.2 0 35.3-7.4 48.8-24 22.1 8.7 48.2 2.6 64-16.8l26.2-32.3c5.6-6.9 9.1-14.8 10.9-23h57.9c.1 17.5 14.4 31.7 31.9 31.7h64V127.9H519.2zM48 351.6c-8.8 0-16-7.2-16-16s7.2-16 16-16 16 7.2 16 16c0 8.9-7.2 16-16 16zm390-6.9l-26.1 32.2c-2.8 3.4-7.8 4-11.3 1.2l-23.9-19.4-30 36.5c-6 7.3-15 4.8-18 2.4l-36.8-31.5-15.6 19.2c-13.9 17.1-39.2 19.7-55.3 6.6l-97.3-88H96V175.8h41.9l61.7-61.6c2-.8 3.7-1.5 5.7-2.3H262l-38.7 35.5c-29.4 26.9-31.1 72.3-4.4 101.3 14.8 16.2 61.2 41.2 101.5 4.4l8.2-7.5 108.2 87.8c3.4 2.8 3.9 7.9 1.2 11.3zm106-40.8h-69.2c-2.3-2.8-4.9-5.4-7.7-7.7l-102.7-83.4 12.5-11.4c6.5-6 7-16.1 1-22.6L367 167.1c-6-6.5-16.1-6.9-22.6-1l-55.2 50.6c-9.5 8.7-25.7 9.4-34.6 0-9.3-9.9-8.5-25.1 1.2-33.9l65.6-60.1c7.4-6.8 17-10.5 27-10.5l83.7-.2c2.1 0 4.1.8 5.5 2.3l61.7 61.6H544v128zm48 47.7c-8.8 0-16-7.2-16-16s7.2-16 16-16 16 7.2 16 16c0 8.9-7.2 16-16 16z">
                        </path>
                    </svg>
                    <h3 class="heading-2">100 +</h3>
                    <span>Successful Transactions</span>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-4 mb-lg-4">
                <h2 class="heading-2 mb-0" data-aos="fade-up">
                    Our Partners
                </h2>
            </div>
            <div class="col-12 group-grid" data-aos="fade-up">
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/prestige-group.svg" ?>"
                        alt="Prestige Group" class="img-fluid" style="width: 90px"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/godrej-properties.jpg" ?>"
                        alt="Godrej Properties" class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/bbrigade-group.png" ?>"
                        alt="Brigade Group" class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/sobha-ltd.svg" ?>"
                        alt="Sobha Ltd" class="img-fluid" style="height: 130px"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/lodha.png" ?>" alt="Lodha"
                        class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/embassy.png" ?>" alt="Embassy"
                        class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/bhartiya-city.png" ?>"
                        alt="Bhartiya City" class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/century.png" ?>" alt="Century"
                        class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/total-environment.jpg" ?>"
                        alt="Total Environment" class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/purvankara.jpg" ?>"
                        alt="Purvankara" class="img-fluid"></div>
                <div class="grid-item"><img src="<?= get_template_directory_uri() . "/assets/images/groups/snn.png" ?>"
                        alt="SNN" class="img-fluid"></div>
                <div class="grid-item"><img src="<?= get_template_directory_uri() . "/assets/images/groups/assetz." ?>"
                        alt="Assetz" class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/adarsh-group.jpg" ?>"
                        alt="Adarsh Group" class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/casagrand.jpg" ?>"
                        alt="Casagrand" class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/salarpuria.jpg" ?>"
                        alt="Salarpuria" class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/rohan-builders.jpg" ?>"
                        alt="Rohan Builders" class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/sumadhura.png" ?>"
                        alt="Sumadhura" class="img-fluid"></div>
                <div class="grid-item"><img
                        src="<?= get_template_directory_uri() . "/assets/images/groups/vajram-group.png" ?>"
                        alt="Vajram Group" class="img-fluid"></div>
            </div>
        </div>
    </div>
</section>
<section class="contact-info" id="contact">
    <div class="container">
        <div class="row g-0 flex-column-reverse flex-lg-row">
            <div class="col-lg-6 section-padding">
                <p class="fs-3 text-red mb-2"><b>Find Your Dream Home Today!</b></p>
                <p>Contact Us Now for Expert Guidance</p>
                <div class="mt-4 mt-lg-5">
                    <a href="https://wa.me/+919741202106?text=Hi%20there%2C%20I%20came%20here%20from%20your%20website%20and%20would%20like%20to%20enquiry%20regarding%20your%20service."
                        target="_blank" class="contact-btn" data-aos="fade-up">
                        <svg aria-hidden="true" class="e-font-icon-svg e-fab-whatsapp" viewBox="0 0 448 512"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z">
                            </path>
                        </svg>
                        <span>+91 9741202106</span>
                    </a>
                    <a href="tel:+919741202106" class="contact-btn" data-aos="fade-up">
                        <svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewBox="0 0 512 512"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z">
                            </path>
                        </svg>
                        <span>+91 9741202106</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up">
                <img src="<?= get_template_directory_uri() . "/assets/images/prestige-vaishnaoi-rainbow-waters-02.webp" ?>"
                    alt="" class="img-fluid contact-img">
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>