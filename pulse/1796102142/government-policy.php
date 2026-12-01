<?php include('../../include/header.php'); ?>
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

    .btn-source {
        display: inline-block;
        background-color: #003366;
        color: #ffffff;
        padding: 10px 20px;
        font-weight: bold;
        border-radius: 4px;
        text-decoration: none;
        margin-top: 20px;
    }

    .btn-source:hover {
        background-color: #002244;
        color: #ffffff;
    }
</style>

<body>
    <div class="body-inner">
        <?php include('../../include/menu.php'); ?>
        <section id="page-title" data-bg-parallax="../../images/pages/contact.webp">
            <div class="bg-overlay" data-style="13"></div>
            <div class="container">
                <div class="page-title">
                    <h1>Government &amp; Policy</h1>
                    <span>Regulatory Updates and National Initiatives</span>
                </div>
                <div class="breadcrumb">
                    <ul>
                        <li><a href="../../index.php">Home</a></li>
                        <li><a href="../../blog.php">Blog</a></li>
                        <li class="active"><a href="#">Government &amp; Policy</a></li>
                    </ul>
                </div>
            </div>
        </section>
        <section id="page-content" class="sidebar-right">
            <div class="container">
                <div class="row">
                    <div class="content col-lg-12">
                        <div id="blog" class="single-post">
                            <div class="post-item">
                                <div class="post-item-wrap">
                                    <div class="post-image">
                                        <a href="#">
                                            <img alt="Government &amp; Policy"
                                                src="../../images/blog-images/government-policy.png">
                                        </a>
                                    </div>
                                    <div class="post-item-description">
                                        <h2>Government Approves ₹4,288 Crore Second Container Terminal at Kamarajar Port (Ennore), Adding 2 Million TEUs Under Maritime India Vision 2030</h2>
                                        <p>In a landmark capacity boost for southern India’s maritime corridor, the Government of India approved on 25 November 2026 the development of a second container terminal at Tamil Nadu’s Kamarajar Port Limited (KPL), located 24 km north of Chennai. Set to add 2 million TEUs of annual container handling capacity upon completion, the project directly addresses surging national box volumes: India’s port container traffic expanded at a 6.9% CAGR between FY 2019–20 and FY 2025–26 to reach 25.7 million TEUs, and is projected to climb to roughly 40 million TEUs by FY 2030. With maritime routes carrying nearly 95% of India’s EXIM trade by volume and 70% by value, the approval builds on a decade-long expansion that nearly doubled India’s major port cargo-handling capacity from 873 MTPA in FY 2014–15 to 1,728 MTPA in FY 2025–26.</p>

                                        <h4>PPP DBFOT Structure, ₹450 Crore Dredging &amp; Phased Commissioning</h4>
                                        <p>Structured under the Public-Private Partnership (PPP) framework on a Design, Build, Finance, Operate, and Transfer (DBFOT) basis over a 40-year concession period, the terminal carries an estimated PPP investment of ₹4,288.26 crore (including GST), complemented by ₹450 crore funded separately by Kamarajar Port Limited for capital dredging. Construction will proceed over 48 months in two phases: Phase I is scheduled for completion within 24 months of concession signing (launching commercial operations in the 25th month), while Phase II will bring full terminal capacity online by the 49th month. The expansion is timely—KPL’s existing first container terminal (0.8 million TEU capacity) operated at approximately 88% utilization in FY 2025–26, handling 0.7 million TEUs amid a 9.9% five-year container CAGR and generating ₹1,280 crore in revenue and ₹924 crore in profit before tax.</p>

                                        <h4>Decongesting the Chennai–Ennore Industrial Cluster &amp; Aligning with PM GatiShakti</h4>
                                        <p>Aligned squarely with Maritime India Vision 2030, Sagarmala, and the multimodal connectivity principles of PM GatiShakti, the new terminal is projected to create roughly 750 direct and indirect jobs during construction and around 800 permanent roles during operations. For automotive, electronics, engineering, and pharmaceutical shippers anchored across the Chennai–Sriperumbudur–Hosur–Oragadam manufacturing belt, an additional 2 million TEUs of modern deep-draft container capacity north of Chennai promises faster vessel turnaround, lower gate congestion, and reduced reliance on overseas transshipment hubs. Freight forwarders, ICD operators, and 3PLs serving South India should proactively integrate Ennore’s expanding rail-road evacuation infrastructure into medium-term gateway diversification plans.</p>

                                        <div class="text-left">
                                            <a href="https://indiashippingnews.com/ports/kamarajar-port-expansion-strengthening-indias-container-infrastructure/"
                                                target="_blank" class="btn-source"><i class="fa fa-external-link"></i>
                                                View Original Source</a>
                                        </div>
                                    </div>
                                    <div class="post-tags">
                                        <a href="#" target="_new">#KamarajarPort</a>
                                        <a href="#" target="_new">#MaritimeIndiaVision2030</a>
                                        <a href="#" target="_new">#PMGatiShakti</a>
                                        <a href="#" target="_new">#Sagarmala</a>
                                        <a href="#" target="_new">#PortInfrastructure</a>
                                        <a href="#" target="_new">#IndianPorts</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php include('../../include/footer.php'); ?>
    <a id="scrollTop"><i class="icon-chevron-up"></i><i class="icon-chevron-up"></i></a>
    <script src="../../js/jquery.js"></script>
    <script src="../../js/plugins.js"></script>
    <script src="../../js/functions.js"></script>
</body>

</html>
