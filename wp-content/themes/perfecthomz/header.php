<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= get_template_directory_uri() . '/assets/images/favicon.png'; ?>">
    <title><?php wp_title('-', true, 'right'); ?> Perfect Homz</title>
    <?php wp_head(); // header enqueue script and style call
    if (is_singular()) {
        $google_tags_js = get_post_meta(get_the_ID(), 'google_tags_js_for_header', true);
        if (!empty($google_tags_js)) {
            echo $google_tags_js;
        }
    }
    ?>

</head>

<body>
    <div class="header-overlay"></div>
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="<?= home_url(); ?>"><img src="<?= get_template_directory_uri() . '/assets/images/logo.png'; ?>"
                        alt="" class="img-fluid"></a>
            </div>
            <div class="menubar d-lg-none">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div id="menu">
                <ul>
                    <li>
                        <a href="<?= home_url(); ?>">Home</a>
                    </li>
                    <li>
                        <a href="<?= home_url(); ?>#about">About</a>
                    </li>
                    <li>
                        <a href="<?= get_the_permalink(156); ?>">Properties</a>
                    </li>
                    <li>
                        <a href="<?= get_the_permalink(180); ?>">Contact</a>
                    </li>
                    <li>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#getInTouch">Get In Touch</a>
                    </li>
                </ul>
            </div>
        </div>
    </header>