<?php
// Template Name: Contact Us
get_header();
?>
<section class="inner-page-banner">
    <img src="<?= get_template_directory_uri() . "/assets/images/banner-2.jpg" ?>" alt="" class="img-fluid">
    <div class="inner-page-banner-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xxl-7">
                    <h1 class="mb-3 mb-lg-4">Contact Us</h1>
                    <p>Get in touch with us today to discuss your real estate needs and schedule viewings – your dream
                        property
                        awaits!</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="row gy-4">
                    <div class="col-lg-4">
                        <div class="contact-info-box">
                            <img src="<?= get_template_directory_uri() . '/assets/images/icon-03.webp'; ?>" alt=""
                                class="img-fluid">
                            <p><b>Phone</b></p>
                            <p><a href="tel:+919741202106">+91 9741202106</a></p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="contact-info-box">
                            <img src="<?= get_template_directory_uri() . '/assets/images/icon-02.webp'; ?>" alt=""
                                class="img-fluid">
                            <p><b>Address</b></p>
                            <address>No : 164, 1st Cross, RMV Stage 2, AECS Layout, Sanjaynagar, Bengaluru, Karnataka -
                                560094</address>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="contact-info-box">
                            <img src="<?= get_template_directory_uri() . '/assets/images/icon-01.webp'; ?>" alt=""
                                class="img-fluid">
                            <p><b>Email</b></p>
                            <p><a href="mailto:info@perfecthomz.com">info@perfecthomz.com</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-padding mb-lg-5">
    <div class="container">
        <div class="row g-lg-0">
            <div class="col-lg-6">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.0082254667605!2d77.5759156!3d13.035147999999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae17e8338b68f3%3A0x58296d549632ee28!2s164%2C%201st%20Cross%20Rd%2C%20NGEF%20Layout%2C%20Postal%20Colony%2C%20Sanjayanagara%2C%20Bengaluru%2C%20Karnataka%20560094!5e0!3m2!1sen!2sin!4v1727418342009!5m2!1sen!2sin"
                    width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" id="map"></iframe>
            </div>
            <div class="col-lg-6">
                <div class="contact-form-box">
                    <h2 class="h4 text-red mb-4 fw-bold">DROP US A LINE</h2>
                    <?php echo do_shortcode('[contact-form-7 id="7cb3b5b" title="Contact Us"]'); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>