<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html prefix="og: http://ogp.me/ns#" <?php print lang_attributes(); ?>>
<head>
    <title>{content_meta_title}</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>

    <meta property="og:title" content="{content_meta_title}"/>
    <meta name="keywords" content="{content_meta_keywords}"/>
    <meta name="description" content="{content_meta_description}"/>
    <meta property="og:type" content="{og_type}"/>
    <meta property="og:url" content="{content_url}"/>
    <meta property="og:image" content="{content_image}"/>
    <meta property="og:description" content="{og_description}"/>
    <meta property="og:site_name" content="{og_site_name}"/>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/hostel.css') }}" type="text/css">

    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Hostel">

<header class="site-header">
    <div class="container">
        <div class="header-inner edit" field="hostel-header" rel="global">
            <module type="logo" class="mw-big-header-logo"/>
            <nav class="header-nav">
                <module type="menu" name="header_menu" template="navbar"/>
            </nav>
        </div>
    </div>
</header>

<main>
    <div class="edit main-content" data-layout-container rel="content" field="content">

        <section class="section hero-section" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
            <div class="hero-overlay"></div>
            <div class="container hero-inner">
                <div class="row text-center">
                    <div class="col-12 mx-auto">
                        <h1 class="header-section-title mb-7">Describe your company</h1>
                        <p class="header-section-p mb-7">Describe your company and services with few words and explain why you are the best choice.</p>
                        <module type="btn" button_style="btn-primary" button_size="btn-lg px-5" text="Call to action"/>
                    </div>
                </div>
            </div>
        </section>

        <section class="section features-skin-2">
            <div class="container">
                <div class="row text-center">
                    <div class="col-12 col-lg-8 mx-auto">
                        <h4>The Feature Title</h4>
                    </div>
                </div>
                <div class="row text-center mt-7">
                    <div class="mx-auto col-md-6 col-lg-4 col-12 mb-5 text-center">
                        <i class="features-skin-2-icons mb-2 mw-micon-Add-User"></i>
                        <div class="text-center mt-6">
                            <p>To get started in learning how to observe the stars much better, there are some basic things.</p>
                        </div>
                        <module class="mt-md-4 mt-3" type="btn" button_style="btn-outline-primary" button_size="btn-md" text="Learn More"/>
                    </div>
                    <div class="mx-auto col-md-6 col-lg-4 col-12 mb-5 text-center">
                        <i class="features-skin-2-icons mb-2 mw-micon-Add-UserStar"></i>
                        <div class="text-center mt-6">
                            <p>To get started in learning how to observe the stars much better, there are some basic things.</p>
                        </div>
                        <module class="mt-md-4 mt-3" type="btn" button_style="btn-outline-primary" button_size="btn-md" text="Learn More"/>
                    </div>
                    <div class="mx-auto col-md-6 col-lg-4 col-12 mb-5 text-center">
                        <i class="features-skin-2-icons mb-2 mw-micon-Administrator"></i>
                        <div class="text-center mt-6">
                            <p>To get started in learning how to observe the stars much better, there are some basic things.</p>
                        </div>
                        <module class="mt-md-4 mt-3" type="btn" button_style="btn-outline-primary" button_size="btn-md" text="Learn More"/>
                    </div>
                </div>
            </div>
        </section>

        <section class="section video-section">
            <div class="container">
                <div class="row text-center">
                    <div class="col-12 col-lg-10 mx-auto">
                        <h1>Share your story <br> with a video</h1>
                        <p>
                            Authenticity is key. <br> Share your journey, your passion, and the real reason behind your venture. <br>
                            People connect with genuine stories.
                        </p>
                        <module type="video" template="default" url="{{ template_asset('videos/example.mp4') }}" height="500"/>
                    </div>
                </div>
            </div>
        </section>

        <section class="section gallery-section">
            <div class="container">
                <module type="layout_content" colMdCalculate="3" align="center"/>
            </div>
        </section>

        <section class="section content-section">
            <div class="container text-center">
                <div class="row">
                    <div class="col-12 col-lg-8 mx-auto">
                        <div class="mb-4">
                            <i class="mw-micon-Anchor mb-4 icon-size-64px"></i>
                        </div>
                        <h3>Your Story Should Evolve Over Time</h3>
                        <p class="mb-3">Update your audience on new developments and how
                            <br>
                            you're overcoming challenges.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section blog-section">
            <div class="container">
                <module type="posts" template="skin-1" slides-md="2" slides-lg="3" adaptive_height="true"/>
            </div>
        </section>

        <section class="section testimonials-section">
            <div class="container">
                <div class="row text-center">
                    <div class="col-12 col-lg-8 mx-auto">
                        <h5>Pictures In The Sky</h5>
                        <p>The $79 iWork '08 appears to be a good deal for anyone needing an affordable office suite for the Mac. Apple has finally added a spreadsheet application. At first glance, Numbers is an elegant no-brainer for anyone migrating from Microsoft Excel.</p>
                        <br><br>
                    </div>
                </div>
                <module type="testimonials" template="skin-10" project_name="Testimonials 1"/>
            </div>
        </section>

    </div>
</main>

<footer class="site-footer">
    <div class="container-fluid">
        <div class="row text-md-start text-center edit" field="hostel-footer" rel="global">
            <div class="col-lg-5 col">
                <p class="font-weight-bold">Website Builder and CMS</p>
                <br>
                <small>This is a website builder and content management system of new generation.</small>
                <module type="menu" class="footer-menu d-flex justify-content-lg-start justify-content-center ps-0 mt-3" template="simple" name="footer_menu"/>
            </div>
            <div class="col-lg-4">
                <small>Phone</small>
                <p class="mt-2">123-456-7890</p>
                <small>Email</small>
                <p class="mt-2"><a href="#">mail@yourcompany.com</a></p>
                <p>Social</p>
                <module type="social_links" template="skin-4"/>
            </div>
            <div class="col-lg-3">
                <small>California</small>
                <p class="mt-2">21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                <small>New York</small>
                <p class="mt-2">74 Howell Islands Suite 834 Rochester, NY</p>
            </div>
        </div>
        <div class="row py-2">
            <div class="col-12 text-center">
                <small>&copy; All Rights Reserved.</small>
            </div>
        </div>
    </div>
</footer>

<button id="to-top" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up mdi-18px"></i></button>

<script>
    (function () {
        var toTop = document.getElementById('to-top');
        if (toTop) {
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    })();
</script>

</body>
</html>
