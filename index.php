<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iPnnate | Knowledge-driven innovation</title>
    <?php include 'components/styles.php';
    include 'components/data.php'; ?>
</head>

<body>

    <?php include 'components/header.php'; ?>

    <!-- Main -->
    <main>
        <!-- Section-1: Home Carousel -->
        <section class="HomeSwiper position-relative">
            <div class="swiper mySwiper homeSwiperSlider">
                <div class="swiper-wrapper">
                    <?php foreach ($homeSlides as $slide):
                        $slideClass   = $slide["class"];
                        $headingSize  = $slide["headingSize"];
                        $heading      = $slide["heading"];
                        $paragraph    = $slide["paragraph"];
                    ?>
                        <div class="swiper-slide <?= $slideClass ?> d-flex align-items-center justify-content-center">
                            <div class="container text-center text-white position-relative z-3">
                                <div class="row justify-content-center">
                                    <div class="col-lg-10">
                                        <h1 class="<?= $headingSize ?> fw-bold mb-4"><?= $heading ?></h1>
                                        <p class="lead mb-4"><?= $paragraph ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Section-2: About -->
        <section id="about" class="py-5 bg-white text-dark section-padding">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800&q=80"
                            alt="About IP-NNATE" class="img-fluid rounded-4 shadow-lg w-100 object-fit-cover about-img">
                    </div>
                    <div class="col-lg-6" data-aos="fade-left">
                        <h2 class="fw-bold mb-3 display-5">About us</h2>
                        <h4 class="text-primary mb-4 fw-semibold">Don’t leave A Break Through For Others To Break IN
                        </h4>
                        <p class="text-muted lead mb-4">
                            The name “IP-NNATE” succinctly captures the meaning of an inborn/natural (INNATE) expertise
                            towards Intellectual Property (IP).
                        </p>
                        <a href="#" class="btn btn-outline-primary btn-lg rounded-pill px-5">Read More</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section-3: What We Offer -->
        <section id="services" class="py-5 bg-light section-padding text-dark">
            <div class="container text-center">
                <h2 class="fw-bold mb-3 display-5" data-aos="fade-up">What We Offer</h2>
                <p class="text-muted lead mb-5 mx-auto" style="max-width: 800px;" data-aos="fade-up"
                    data-aos-delay="100">
                    We are here to offer our expertise and not just services.<br><br>
                    Do not be surprised at how many aspects of your business can be protected. Your name and logo,
                    designs, inventions, works of creative or intellectual effort or trademarks that distinguish your
                    business are different forms of IP which all can be protected.
                </p>
                <div class="row g-4">
                    <?php foreach ($services as $service):
                        $svcDelay = $service["aosDelay"];
                        $svcImage = $service["image"];
                        $svcTitle = $service["title"];
                        $svcDesc  = $service["description"];
                    ?>
                        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="<?= $svcDelay ?>">
                            <div class="card h-100 border-0 shadow-sm custom-card overflow-hidden">
                                <img src="<?= $svcImage ?>"
                                    class="card-img-top object-fit-cover service-img" alt="<?= $svcTitle ?>">
                                <div class="card-body py-4 bg-white">
                                    <h4 class="card-title fw-bold mb-0"><?= $svcTitle ?></h4>
                                    <p class="small text-muted mb-0"><?= $svcDesc ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Section-4: Specialized Services (Industry Sectors) -->
        <section class="py-5 bg-white section-padding text-dark">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h2 class="fw-bold mb-3 display-5">Specialized Services</h2>
                    <h4 class="text-primary mb-4 fw-semibold">Industry Sectors</h4>
                    <p class="text-muted lead mx-auto" style="max-width: 900px;">
                        There cannot be a standard strategy in IP which can cater to all industries, therefore the
                        emphasis is given to intricacies involved in specific industries and devising strategies infused
                        with best industry practices.
                    </p>
                </div>

                <div class="row g-4 justify-content-center">
                    <?php foreach ($industrySectors as $sector):
                        $aosDelay   = $sector["aosDelay"];
                        $bgClass    = $sector["bgClass"];
                        $iconClass  = $sector["iconClass"];
                        $iconPaths  = $sector["iconPaths"];
                        $title      = $sector["title"];
                        $desc       = $sector["description"];
                    ?>
                        <div class="col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="<?= $aosDelay ?>">
                            <div class="card h-100 shadow-sm custom-card industry-card p-4 <?= $bgClass ?>">
                                <div class="icon-box">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor"
                                        class="bi <?= $iconClass ?>" viewBox="0 0 16 16">
                                        <?php foreach ($iconPaths as $path):
                                            $d        = $path["d"];
                                            $fillRule = $path["fillRule"] ?? "";
                                        ?>
                                            <path <?php if ($fillRule): ?>fill-rule="<?= $fillRule ?>" <?php endif; ?> d="<?= $d ?>" />
                                        <?php endforeach; ?>
                                    </svg>
                                </div>
                                <h5 class="fw-bold text-dark mb-3"><?= $title ?></h5>
                                <p class="small text-muted mb-0"><?= $desc ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Section-5: Recent Blogs -->
        <section id="blog" class="py-5 bg-light section-padding text-dark">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h2 class="fw-bold display-5">Recent Blogs</h2>
                    <div class="mx-auto mt-3 rounded-pill bg-primary" style="width: 60px; height: 4px;"></div>
                </div>
                <div class="row g-4">
                    <?php foreach ($blogs as $blog):
                        $blogDelay = $blog["aosDelay"];
                        $blogLink  = $blog["link"];
                        $blogImage = $blog["image"];
                        $blogTitle = $blog["title"];
                        $blogDate  = $blog["date"];
                    ?>
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $blogDelay ?>">
                            <a href="<?= $blogLink ?>" class="text-decoration-none">
                                <div class="card h-100 border-0 shadow-sm custom-card blog-card overflow-hidden">
                                    <img src="<?= $blogImage ?>"
                                        class="card-img-top object-fit-cover blog-img" alt="<?= $blogTitle ?>">
                                    <div class="card-body p-4 bg-white">
                                        <h5 class="card-title fw-bold text-dark lh-base"><?= $blogTitle ?></h5>
                                        <p class="card-text text-muted small mt-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                fill="currentColor" class="bi bi-calendar3 mb-1 me-1" viewBox="0 0 16 16">
                                                <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857z" />
                                                <path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2" />
                                            </svg>
                                            <?= $blogDate ?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>
    <?php include './components/footer.php'; ?>
</body>

</html>