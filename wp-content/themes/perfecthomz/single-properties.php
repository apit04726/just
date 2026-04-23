<?php
get_header();
?>

<?php $heroBannerHide = get_field('hero_banner_hide'); ?>
<?php if (!$heroBannerHide): ?>
    <div id="homes">
        <div class="swiper banner-swiper">
            <div class="swiper-wrapper">
                <?php
                $heroBanner = get_field('hero_banner');
                if (!empty($heroBanner) && is_array($heroBanner)) {
                    foreach ($heroBanner as $value):
                        if (!empty($value['image'])): ?>
                            <div class="swiper-slide">
                                <img src="<?php echo esc_url($value['image']); ?>" alt="Banner Image" style="width: 100%;">
                            </div>
                        <?php endif;
                    endforeach;
                }
                ?>
            </div>
            <div class="swiper-pagination banner-pagination"></div>
        </div>
    </div>
<?php endif; ?>
<?php
$aboutSectionHide = get_field('about_section_hide');
$aboutSection = get_field('about_section');
if (!$aboutSectionHide): ?>
    <section id="home" class="padding">
        <div class="container feature3">
            <div class="row">
                <!-- Left Column: Content -->
                <div class="col-md-6 col-sm-6">
                    <?php
                    if (!empty($aboutSection['content'])) {
                        echo wp_kses_post($aboutSection['content']);
                    }
                    ?>
                </div>

                <!-- Right Column: Image -->
                <div class="col-md-6 col-sm-6">
                    <div class="feature_main">
                        <?php
                        if (!empty($aboutSection['image'])): ?>
                            <img src="<?php echo esc_url($aboutSection['image']); ?>" alt="featured" class="img-fluid">
                        <?php endif; ?>
                        <div class="bottom clearfix"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br />
<?php endif; ?>
<?php

$about3Hide = get_field("about_content_section_hide");
$about3 = get_field("about_content_section");
if (!$about3Hide): ?>
    <section id="home5" class="padding">
        <div class="container feature3">
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <?= $about3['left_column']['heading']; ?>
                    <img src="<?= $about3['left_column']['image_1']; ?>" alt="featured" class="img-fluid">
                </div>
                <div class="col-md-6 col-sm-6">
                    <div class="feature_main">
                        <img src="<?= $about3['right_column']['image_1']; ?>" alt="featured" class="img-fluid">
                        <div class="bottom clearfix">
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-6">
                    <?= $about3['left_column']['content_2']; ?>
                    <img src="<?= $about3['left_column']['image_2']; ?>" alt="featured" class="img-fluid">
                </div>
                <div class="col-md-6 col-sm-6">
                    <br />
                    <br />
                    <?= $about3['right_column']['content_1']; ?>
                </div>
            </div>
        </div>
    </section>
    <br />
<?php endif; ?>
<?php
$masterplanSectionHide = get_field('master_plan_hide');
$masterplanSection = get_field('master_plan');
if (!$masterplanSectionHide): ?>
    <section id="home2" class="padding">
        <div class="container feature3">
            <div class="row">
                <div class="col-md-12 col-sm-12 text-center">
                    <?php if (!empty($masterplanSection['heading'])): ?>
                        <h2 class="text-uppercase text-center"><?= esc_html($masterplanSection['heading']); ?></h2>
                    <?php endif; ?>

                    <?php if (!empty($masterplanSection['image'])): ?>
                        <img src="<?= esc_url($masterplanSection['image']); ?>" alt="Master Plan" class="img-fluid">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <br />
<?php endif; ?>

<?php
$homeplanSectionHide = get_field('home_plans_hide');
if (!$homeplanSectionHide):
    ?>
    <section id="pricing" class="padding">
        <div class="container feature3">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <?php $homePlansHeading = get_field('home_plans_heading'); ?>
                    <?php if ($homePlansHeading): ?>
                        <h2 class="text-uppercase text-center"><?= esc_html($homePlansHeading); ?></h2>
                    <?php endif; ?>
                </div>

                <?php
                $home_planss = get_field('home_plans');
                if (!empty($home_planss) && is_array($home_planss)):
                    foreach ($home_planss as $value): ?>
                        <div class="col-md-4 col-sm-4 mb20">
                            <div class="feature_main">
                                <?php if (!empty($value['image'])): ?>
                                    <img src="<?= esc_url($value['image']); ?>" alt="<?= esc_attr($value['heading']); ?>"
                                        class="img-fluid">
                                <?php endif; ?>

                                <div class="bottom clearfix builtup">
                                    <?php if (!empty($value['heading'])): ?>
                                        <h3><?= esc_html($value['heading']); ?></h3>
                                    <?php endif; ?>

                                    <?php if (!empty($value['text'])): ?>
                                        <p><?= wp_kses_post($value['text']); ?></p>
                                    <?php endif; ?>

                                    <?php if (!empty($value['button_title'])): ?>
                                        <a href="#propertyForm" data-bs-toggle="modal" data-bs-target="#propertyForm"
                                            class="border_radius btn-yellow text-uppercase"><?= esc_html($value['button_title']); ?></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;
                endif; ?>
                <div class="col-md-12 text-center">
                    <?php
                    $cookieTitle = strtolower(str_replace(' ', '_', get_the_title()));
                    $CookieName = $cookieTitle . '_brochure_downloaded';

                    if (isset($_COOKIE[$CookieName]) && $_COOKIE[$CookieName] == 'true') {
                        $propertyInfo = get_field('property_info');
                        if (!empty($propertyInfo['brochure'])): ?>
                            <a href="<?= esc_url($propertyInfo['brochure']); ?>" target="_blank"
                                class="border_radius btn-yellow text-uppercase">
                                Download <?= esc_html(get_the_title()); ?> Brochure
                            </a>
                        <?php endif;
                    } else { ?>
                        <a href="#propertyForm" data-bs-toggle="modal" data-bs-target="#propertyForm"
                            class="border_radius btn-yellow text-uppercase">
                            Download <?= esc_html(get_the_title()); ?> Brochure
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
    <br />
<?php endif; ?>
<!-- Featured Property -->
<?php
$landmarksSectionHide = get_field('landmarks_section_hide');
$landmarksSection = get_field('landmarks_section');

if (!$landmarksSectionHide):
    ?>
    <section id="home0" class="padding">
        <div class="container feature3">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <h2 class="text-uppercase text-center"><?php echo esc_html($landmarksSection['heading'] ?? ''); ?></h2>
                </div>
                <?php if (!empty($landmarksSection['boxs'])): ?>
                    <?php foreach ($landmarksSection['boxs'] as $value): ?>
                        <div class="col-md-4 col-sm-4 mb20">
                            <div class="feature_main">
                                <div class="bottom clearfix landmark">
                                    <?php echo wp_kses_post($value['content'] ?? ''); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <div class="col-md-12 text-center">
                    <?php
                    $cookieTitle = strtolower(str_replace(' ', '_', get_the_title()));
                    $CookieName = $cookieTitle . '_brochure_downloaded';

                    if (isset($_COOKIE[$CookieName]) && $_COOKIE[$CookieName] == 'true') {
                        $propertyInfo = get_field('property_info');
                        if (!empty($propertyInfo['brochure'])): ?>
                            <a href="<?= esc_url($propertyInfo['brochure']); ?>" target="_blank"
                                class="border_radius btn-yellow text-uppercase">
                                Download <?= esc_html(get_the_title()); ?> Brochure
                            </a>
                        <?php endif;
                    } else { ?>
                        <a href="#propertyForm" data-bs-toggle="modal" data-bs-target="#propertyForm"
                            class="border_radius btn-yellow text-uppercase">
                            Download <?= esc_html(get_the_title()); ?> Brochure
                        </a>
                    <?php } ?>
                </div>

            </div>
        </div>
    </section>
    <br>
<?php endif; ?>
<?php
$amenitiesHide = get_field('amenities_section_hide');
$amenities = get_field('amenities_section');
if (!$amenitiesHide):
    ?>
    <section id="amenities" class="padding icons">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h2 class="text-uppercase"><?php echo esc_html($amenities['heading'] ?? ''); ?></h2>
                </div>
            </div>
            <div class="swiper amenities-swiper">
                <div class="swiper-wrapper">
                    <?php if (!empty($amenities['amenities'])): ?>
                        <?php foreach ($amenities['amenities'] as $value): ?>
                            <div class="swiper-slide">
                                <div class="property_item heading_space">
                                    <div class="image">
                                        <?php if (!empty($value['image']['url'])): ?>
                                            <img src="<?php echo esc_url($value['image']['url']); ?>"
                                                alt="<?php echo esc_attr($value['text'] ?? 'Amenity Image'); ?>"
                                                class="img-respon center">
                                        <?php endif; ?>
                                        <p class="txt-center"><?php echo esc_html($value['text'] ?? ''); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <br>
<?php endif; ?>
<?php
$gallerySectionHide = get_field("gallery_section_hide");
$gallerySection = get_field("gallery_section");
if (!$gallerySectionHide):
    ?>
    <section id="gallery" class="padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12 listing1 property-details">
                    <h2 class="text-uppercase text-center"><?php echo esc_html($gallerySection['heading'] ?? ''); ?></h2>
                    <div class="row bottom40">
                        <?php if (!empty($gallerySection['gallery'])): ?>
                            <?php foreach ($gallerySection['gallery'] as $value): ?>
                                <div class="col-md-4 col-sm-4 col-xs-12">
                                    <div class="pro-img">
                                        <figure class="wpf-demo-gallery">
                                            <img src="<?php echo esc_url($value); ?>" alt="image">
                                            <figcaption class="view-caption">
                                                <a href="<?php echo esc_url($value); ?>" data-fancybox="gallery">
                                                    <i class="icon-focus"></i>
                                                </a>
                                            </figcaption>
                                        </figure>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>
<?php endif; ?>
<?php
$floorplanSectionHide = get_field("floor_plan_section_hide");
$floorplanSection = get_field("floor_plan_section");
if (!$floorplanSectionHide):
    ?>
    <section id="floorplan" class="padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12 listing1 property-details">
                    <h2 class="text-uppercase text-center"><?php echo esc_html($floorplanSection['heading'] ?? ''); ?></h2>
                    <div class="row">
                        <?php if (!empty($floorplanSection['floors'])): ?>
                            <?php foreach ($floorplanSection['floors'] as $value): ?>
                                <div class="col-md-4 col-sm-4 col-xs-12">
                                    <div class="pro-img">
                                        <figure class="wpf-demo-gallery">
                                            <img src="<?php echo esc_url($value['image']); ?>" alt="image">
                                            <figcaption class="view-caption">
                                                <a data-fancybox-group="gallery" class="fancybox"
                                                    href="<?php echo esc_url($value['image']); ?>">
                                                    <i class="icon-focus"></i>
                                                </a>
                                            </figcaption>
                                        </figure>
                                        <h3 class="text-center" style="margin-top: 10px">
                                            <strong><?php echo esc_html($value['heading'] ?? ''); ?></strong>
                                        </h3>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>
<?php endif; ?>
<?php
$propertyFormSectionHide = get_field("get_in_touch_section_hide");
$propertyFormSection = get_field("get_in_touch_section");
if (!$propertyFormSectionHide):
    ?>
    <!-- Location Detail Start -->
    <section id="location" class="padding">
        <div class="container">
            <div class="row">
                <h2 class="text-uppercase text-center"><?php echo esc_html($propertyFormSection['heading'] ?? ''); ?></h2>
                <div class="col-md-6 listing1 property-details">
                    <?php echo $propertyFormSection['map'] ?? ''; ?>
                </div>
                <div class="col-md-6 listing1 property-details">
                    <div class="bg-dark">
                        <?php echo do_shortcode('[contact-form-7 id="435fcfb" title="Property Form"]'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>
<?php endif; ?>
<?php
$findYourWayHomeHide = get_field("find_your_way_home_hide");
$findYourWayHome = get_field("find_your_way_home");
if (!$findYourWayHomeHide):
    ?>
    <section id="home2" class="padding">
        <div class="container feature3">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <h2 class="text-uppercase text-center"><?php echo esc_html($findYourWayHome['heading'] ?? ''); ?></h2>
                    <?php if (!empty($findYourWayHome['image'])): ?>
                        <img src="<?php echo esc_url($findYourWayHome['image']); ?>" alt="featured" class="img-fluid">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <br>
<?php endif; ?>
<!-- Featured Property -->
<?php
$theStoryHide = get_field("the_story_hide");
$theStory = get_field("the_story");
if (!$theStoryHide):
    ?>
    <section id="home1" class="padding youtube-video">
        <div class="container feature3">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <h2 class="text-uppercase text-center"><?php echo esc_html($theStory['heading'] ?? ''); ?></h2>
                </div>
                <?php if (!empty($theStory['videos'])): ?>
                    <?php foreach ($theStory['videos'] as $value): ?>
                        <div class="col-md-6 col-sm-6">
                            <?php echo $value['video'] ?? ''; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <br>
<?php endif; ?>
<!-- Schedule Your Visit -->
<section id="home111" class="padding">
    <div class="intr">
        <div class="container">
            <div class="row">
                <div class="col-md-12 intr-content">
                    <div class="intr1">Schedule your <br>visit to come home.</div>
                    <a href="#propertyForm" data-bs-toggle="modal" data-bs-target="#propertyForm"
                        class="border_radius btn-yellow text-uppercase">I AM INTERESTED</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Property -->
<?php
$about2Hide = get_field("about_group_hide");
$about2 = get_field("about_group");
if (!$about2Hide):
    ?>
    <br>
    <section id="home3" class="padding">
        <div class="container feature3">
            <div class="row">
                <div class="col-md-8 col-sm-8">
                    <?php echo $about2['content'] ?? ''; ?>
                </div>
                <div class="col-md-4 col-sm-4">
                    <div class="feature_main">
                        <?php if (!empty($about2['image'])): ?>
                            <img src="<?php echo esc_url($about2['image']); ?>" alt="featured" class="img-fluid">
                        <?php endif; ?>
                        <div class="bottom clearfix"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<div class="modal fade" id="propertyForm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="propertyFormLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row justify-content-center">
                    <div class="col-12 d-flex justify-content-end">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="col-lg-8 text-center mb-4">
                        <img src="<?= get_template_directory_uri() . '/assets/images/nikoo-logo.png'; ?>" alt=""
                            class="img-fluid mb-4" width="120">
                        <h3 class="text-red">Express Your Interest</h3>
                    </div>
                    <div class="col-12">
                        <?php echo do_shortcode('[contact-form-7 id="20e4606" title="Property Form PopUp"]'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var projectName = "<?= get_the_title() ?>";

        var projectDropdown = document.getElementById("property-projects");

        if (projectDropdown) {
            for (var i = 0; i < projectDropdown.options.length; i++) {
                if (projectDropdown.options[i].text === projectName) {
                    projectDropdown.selectedIndex = i;
                    break;
                }
            }
        }

        var projectDropdown2 = document.getElementById("property-projects-popup");

        if (projectDropdown2) {
            for (var i = 0; i < projectDropdown2.options.length; i++) {
                if (projectDropdown2.options[i].text === projectName) {
                    projectDropdown2.selectedIndex = i;
                    break;
                }
            }
        }
    });
</script>