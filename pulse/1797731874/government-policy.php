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
                                        <h2>Union Cabinet Launches ₹8,872.85 Crore Sagarmala 2.0 (FY 2026–36) to Add 160 MTPA Port Capacity, 18 Island Projects, and Maritime Research Hub at Lothal</h2>
                                        <p>In a landmark long-term commitment to India’s blue economy, the Government of India unveiled Sagarmala 2.0 in December 2026—a 10-year central sector scheme spanning FY 2026–27 through FY 2035–36 with a total budgetary outlay of ₹8,872.85 crore. Building directly on the foundational momentum of Sagarmala 1.0 (launched in March 2015), which helped nearly double India’s total port capacity from 1,400 million metric tonnes per annum (MMTPA) in 2014 to 2,762 MMTPA by 2025 across 845 identified projects worth ₹6.06 lakh crore (with 315 projects valued at ₹1.57 lakh crore already completed by March 2026), the upgraded scheme accelerates port-led industrialization along India’s 11,099 km coastline and 14,000 km of navigable inland waterways.</p>

                                        <h4>Five Redesigned Pillars, Island Connectivity &amp; 20% Reallocation Agility</h4>
                                        <p>Sagarmala 2.0 streamlines central co-funding to State Governments, Union Territories, Major Ports, and maritime agencies across five sharpened pillars: Port Modernization, Port Connectivity, Port-Led Industrialization, an integrated Coastal Community Development &amp; Coastal Shipping pillar, and a brand-new dedicated Island Development pillar targeting the Andaman &amp; Nicobar Islands and Lakshadweep. Designed for rapid execution, the policy permits up to 20% cross-pillar outlay reallocation to meet emergent bottlenecks, while allowing enhanced central funding share for strategic island infrastructure. By 2036, the programme targets roughly 160 MTPA of new cargo-handling capacity via 8 new port and expansion projects, 18 dedicated island development projects, and a Maritime Research Institute anchored at the National Maritime Heritage Complex (NMHC) in Lothal, Gujarat.</p>

                                        <h4>Catalyzing Multimodal Evacuation &amp; Export Competitiveness Under PM GatiShakti</h4>
                                        <p>With maritime corridors moving nearly 95% of India’s EXIM trade by volume and 70% by value across 12 Major Ports and 217+ non-major ports, Sagarmala 2.0 works hand-in-glove with PM GatiShakti, Dedicated Freight Corridors (DFCs), and the National Logistics Policy to drive down logistics costs toward global single-digit benchmarks. For coastal shipping operators, port-based industrial parks, freight forwarders, and 3PL investors, expanded coastal berths and integrated rail-road-waterway evacuation create powerful incentives to shift bulk and containerized domestic freight off congested highways onto greener, lower-cost coastal and inland water corridors.</p>

                                        <div class="text-left">
                                            <a href="https://www.pib.gov.in/PressReleasePage.aspx?PRID=2347867"
                                                target="_blank" class="btn-source"><i class="fa fa-external-link"></i>
                                                View Original Source</a>
                                        </div>
                                    </div>
                                    <div class="post-tags">
                                        <a href="#" target="_new">#Sagarmala2</a>
                                        <a href="#" target="_new">#PMGatiShakti</a>
                                        <a href="#" target="_new">#NationalLogisticsPolicy</a>
                                        <a href="#" target="_new">#IndianPorts</a>
                                        <a href="#" target="_new">#CoastalShipping</a>
                                        <a href="#" target="_new">#MaritimeIndia</a>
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
