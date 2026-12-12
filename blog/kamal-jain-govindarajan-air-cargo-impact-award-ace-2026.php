<?php include('../include/header.php'); ?>
<?php
  $currentURL = urlencode("https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
?>
<style>
    .alert .close {
        display: none !important;
    }
    .post-item-description {
        text-align: justify;
    }
    .award-story-layout {
        margin-top: 15px;
    }
    .event-photo-side {
        margin: 0 auto 20px;
        max-width: 240px;
        text-align: center;
    }
    .event-photo-side img {
        display: block;
        width: 100% !important;
        height: auto !important;
        max-height: none !important;
        border-radius: 6px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
    }
    .event-photo-side figcaption {
        margin-top: 10px;
        font-size: 13px;
        line-height: 1.4;
        color: #666;
        font-style: italic;
        text-align: center;
    }
</style>

<body>
    <!-- Body Inner -->
    <div class="body-inner">
        <!-- Header -->
        <?php include('../include/menu.php'); ?>
        <!-- end: Header -->
        <!-- Page title -->
        <section id="page-title" data-bg-parallax="images/pages/contact.webp">
            <div class="bg-overlay" data-style="13"></div>
            <div class="container">
                <div class="page-title">
                    <h1>Blog</h1>
                    <span>Expert Perspectives on Tech &amp; Business Growth</span>
                </div>
                <div class="breadcrumb">
                    <ul>
                        <li><a href="index.php">Home</a> </li>
                        <li><a href="blog.php">Blog</a> </li>
                        <li class="active"><a href="#">Awards</a> </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- end: Page title -->
        <!-- FULL WIDTH PAGE -->

        <!-- Page Content -->
        <section id="page-content" class="sidebar-right">
            <div class="container">
                <div class="row">
                    <!-- content -->
                    <div class="content col-lg-12">
                        <!-- Blog -->
                        <div id="blog" class="single-post">
                            <!-- Post single item-->
                            <div class="post-item">
                                <div class="post-item-wrap">
                                    <div class="post-image">
                                        <a href="#">
                                            <img alt="Mr. Kamal Jain receiving the Govindarajan Air Cargo Impact Award at ACE South East Air Cargo Awards 2026" src="images/blog-images/kamal-jain-govindarajan-air-cargo-impact-award-ace-2026.jpg">
                                        </a>
                                    </div>
                                    <div class="post-item-description">
                                        <h2 style="text-align:left;">Mr. Kamal Jain Honoured with the Govindarajan Air Cargo Impact Award at ACE – South East Air Cargo Awards 2026</h2>
                                        <div class="post-meta">
                                            <span class="post-meta-date"><i class="fa fa-calendar-o"></i>Dec 12, 2026</span>
                                            <span class="post-meta-category"><a href="blog.php"><i class="fa fa-tag"></i>Awards</a></span>
                                            <div class="post-meta-share">
                                                <a class="btn btn-xs btn-slide btn-facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $currentURL; ?>" target="_blank" data-width="160">
                                                    <i class="fab fa-facebook-f"></i>
                                                    <span>Share on Facebook</span>
                                                </a>
                                                <a class="btn btn-xs btn-slide btn-twitter" href="https://twitter.com/intent/tweet?url=<?php echo $currentURL; ?>&text=Congratulations%20to%20Mr.%20Kamal%20Jain%20on%20receiving%20the%20Govindarajan%20Air%20Cargo%20Impact%20Award%20at%20ACE%20%E2%80%93%20South%20East%20Air%20Cargo%20Awards%202026!" target="_blank" data-width="120">
                                                    <i class="fab fa-x-twitter"></i>
                                                    <span>Share with X</span>
                                                </a>
                                                <a class="btn btn-xs btn-slide btn-info" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $currentURL; ?>" target="_blank" data-width="150">
                                                    <i class="fab fa-linkedin-in"></i>
                                                    <span>Share on LinkedIn</span>
                                                </a>
                                                <a class="btn btn-xs btn-slide btn-googleplus" href="mailto:?subject=Govindarajan%20Air%20Cargo%20Impact%20Award%202026%20-%20Mr.%20Kamal%20Jain&body=Read%20this%20post:%20<?php echo $currentURL; ?>" data-width="130">
                                                    <i class="icon-mail"></i>
                                                    <span>Share via Email</span>
                                                </a>
                                            </div>
                                        </div>

                                        <div class="row award-story-layout align-items-start">
                                            <div class="col-md-8">
                                                <p><strong>Congratulations to Mr. Kamal Jain!</strong></p>
                                                <p>We are proud to confer the Govindarajan Air Cargo Impact Award upon Mr. Kamal Jain of Cargomen Logistics (India) Pvt. Ltd. at the ACE – South East Air Cargo Awards 2026.</p>
                                                <p>Some contributions go beyond day-to-day operations to influence the direction and progress of an industry. This recognition celebrates Mr. Jain's contribution to the air cargo sector and the mark he has made through his work.</p>
                                                <p>A well-deserved honour. Congratulations once again!</p>
                                            </div>
                                            <div class="col-md-4">
                                                <figure class="event-photo-side">
                                                    <img alt="Mr. Kamal Jain at the 7th ACE South East Air Cargo Conclave and Awards 2026" src="images/blog-images/kamal-jain-ace-south-east-2026-event.jpg">
                                                    <figcaption>Moments from the 7th ACE – South East Air Cargo Conclave &amp; Awards 2026, Chennai.</figcaption>
                                                </figure>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="post-tags">
                                        <a href="blog.php">#ACESouthEast2026</a>
                                        <a href="blog.php">#AirCargoImpactAward</a>
                                        <a href="blog.php">#GovindarajanAward</a>
                                        <a href="blog.php">#RecognizingExcellence</a>
                                        <a href="blog.php">#IndustryLeaders</a>
                                    </div>
                                </div>
                            </div>
                            <!-- end: Post single item-->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: Page Content -->
        <!-- end: FULL WIDTH PAGE -->
    </div>
    <!-- end: Body Inner -->
    <?php include ('../include/footer.php'); ?>
    <!-- Scroll top -->
    <a id="scrollTop"><i class="icon-chevron-up"></i><i class="icon-chevron-up"></i></a>
    <!--Plugins-->
    <script src="js/jquery.js"></script>
    <script src="js/plugins.js"></script>
    <!--Template functions-->
    <script src="js/functions.js"></script>
</body>

</html>
