<?php include('../include/header.php'); ?>
<?php
$issueDate = "19 November 2026";
?>
<style>
    /* Newsletter Container Styling inside Website Page */
    .newsletter-wrapper {
        width: 100%;
        background-color: #f4f6f8;
        padding: 30px 0;
    }
    .newsletter-container {
        max-width: 600px;
        margin: 0 auto;
        background-color: #ffffff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }
    .newsletter-header {
        background: linear-gradient(135deg, #001f3f 0%, #003366 100%);
        padding: 30px 25px 25px 25px;
        text-align: center;
        color: #ffffff;
        border-bottom: 4px solid #0066cc;
    }
    .newsletter-header-badge {
        display: inline-block;
        background-color: rgba(255, 255, 255, 0.15);
        color: #79c0ff;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        padding: 4px 12px;
        border-radius: 20px;
        margin-bottom: 12px;
    }
    .newsletter-header h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: 0.5px;
        color: #ffffff;
        text-transform: uppercase;
    }
    .newsletter-header p.subtitle {
        margin: 8px 0 0 0;
        font-size: 13px;
        color: #b3d4fc;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 500;
    }
    .newsletter-header-meta {
        margin-top: 15px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        font-size: 12px;
        color: #d0e1fd;
    }
    .newsletter-content-block {
        padding: 25px;
        color: #2d3748;
        line-height: 1.65;
    }
    .newsletter-section-header {
        margin-top: 25px;
        margin-bottom: 15px;
        padding-left: 12px;
        border-left: 4px solid #0055a5;
    }
    .newsletter-section-title {
        color: #002244;
        font-size: 17px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
    }
    .newsletter-article-card {
        background-color: #fafbfc;
        border: 1px solid #e1e8ed;
        border-radius: 6px;
        padding: 16px;
        margin-bottom: 18px;
        transition: all 0.2s ease;
    }
    .newsletter-article-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 8px;
        line-height: 1.4;
    }
    .newsletter-article-title a {
        text-decoration: none;
        color: #0055a5;
    }
    .newsletter-article-title a:hover {
        color: #003366;
        text-decoration: underline;
    }
    .newsletter-tag-container {
        margin-bottom: 10px;
    }
    .newsletter-tag {
        display: inline-block;
        background-color: #eaf2f8;
        color: #004085;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 4px;
        margin-right: 6px;
        margin-bottom: 4px;
    }
    .newsletter-article-text {
        margin: 0;
        font-size: 14px;
        color: #4a5568;
    }
    .newsletter-article-text strong {
        color: #1a202c;
    }
    .newsletter-article-footer {
        margin-top: 14px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        font-size: 13px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .newsletter-read-more {
        color: #0055a5;
        font-weight: 600;
        text-decoration: none;
    }
    .newsletter-read-more:hover {
        color: #003366;
        text-decoration: underline;
    }
    .newsletter-source-btn {
        color: #64748b;
        font-size: 12px;
        text-decoration: none;
        font-weight: 500;
    }
    .newsletter-source-btn:hover {
        color: #0055a5;
        text-decoration: underline;
    }
    .newsletter-feedback-section {
        background: linear-gradient(180deg, #f0f4f8 0%, #e6eef5 100%);
        border: 1px solid #d0dbe5;
        border-radius: 8px;
        padding: 22px;
        margin: 30px 0 20px 0;
        text-align: center;
    }
    .newsletter-feedback-title {
        font-size: 16px;
        font-weight: 700;
        color: #002244;
        margin: 0 0 6px 0;
    }
    .newsletter-feedback-subtitle {
        font-size: 13px;
        color: #4a5568;
        margin: 0 0 16px 0;
    }
    .newsletter-feedback-btn {
        display: inline-block;
        padding: 10px 14px;
        margin: 4px;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 24px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease;
    }
    .newsletter-feedback-btn:hover {
        background-color: #0055a5;
        color: #ffffff !important;
        border-color: #0055a5;
    }
    .newsletter-connect-section {
        background-color: #ffffff;
        border-top: 1px solid #edf2f7;
        padding: 25px 20px;
        text-align: center;
    }
    .newsletter-connect-title {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #4a5568;
        margin-bottom: 15px;
    }
    .newsletter-social-icon-table {
        margin: 0 auto;
    }
    .newsletter-social-icon-btn {
        display: inline-block;
        width: 40px;
        height: 40px;
        line-height: 40px;
        border-radius: 50%;
        text-align: center;
        text-decoration: none;
        margin: 0 5px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }
    .newsletter-social-icon-btn img {
        vertical-align: middle;
        width: 20px;
        height: 20px;
    }
    .social-linkedin { background-color: #0077b5; }
    .social-x { background-color: #000000; }
    .social-facebook { background-color: #1877f2; }
    .social-instagram { background-color: #e4405f; }
    .social-youtube { background-color: #ff0000; }
    .social-website { background-color: #003366; }
    .newsletter-share-container {
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px dashed #e2e8f0;
        font-size: 12px;
        color: #718096;
    }
    .newsletter-share-link {
        color: #0055a5;
        text-decoration: none;
        font-weight: 600;
        margin: 0 8px;
    }
    .newsletter-footer {
        background-color: #1a202c;
        padding: 25px 20px;
        text-align: center;
        font-size: 12px;
        color: #a0aec0;
        line-height: 1.6;
    }
    .newsletter-footer a {
        color: #63b3ed;
        text-decoration: none;
    }
    .newsletter-footer-divider {
        margin: 12px auto;
        width: 50px;
        border-top: 1px solid #4a5568;
    }
    @media screen and (max-width: 600px) {
        .newsletter-container { width: 100% !important; border-radius: 0 !important; }
        .newsletter-content-block { padding: 18px 15px !important; }
        .newsletter-feedback-btn { display: block !important; margin: 6px 0 !important; width: 100% !important; box-sizing: border-box; }
    }
</style>

<body>
    <div class="body-inner">
        <?php include('../include/menu.php'); ?>
        <section id="page-title" data-bg-parallax="images/pages/contact.webp">
            <div class="bg-overlay" data-style="13"></div>
            <div class="container">
                <div class="page-title">
                    <h1>Tirwin Pulse</h1>
                    <span><?php echo $issueDate; ?></span>
                </div>
                <div class="breadcrumb">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="pulse.php">Pulse</a></li>
                        <li class="active"><a href="pulse/tirwin-pulse-latest.php">Tirwin Pulse</a></li>
                    </ul>
                </div>
            </div>
        </section>

        <section id="page-content" class="p-b-50">
            <div class="container">
                <div class="newsletter-wrapper">
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                        <tr>
                            <td align="center">
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" class="newsletter-container">
                                    
                                    <!-- HEADER -->
                                    <tr>
                                        <td class="newsletter-header">
                                            <span class="newsletter-header-badge">Tirwin Intelligence Brief</span>
                                            <h1>TIRWIN PULSE</h1>
                                            <p class="subtitle">Trade • Policy • Tech • Talent</p>
                                            <div class="newsletter-header-meta">
                                                <strong>Date:</strong> <?php echo $issueDate; ?>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- MAIN CONTENT -->
                                    <tr>
                                        <td class="newsletter-content-block">

                                            <!-- SECTION 1 -->
                                            <div class="newsletter-section-header">
                                                <h2 class="newsletter-section-title">1. Global Macro-Radar</h2>
                                            </div>

                                            <div class="newsletter-article-card">
                                                <div class="newsletter-article-title">
                                                    <a href="pulse/1795103120/global-macro-radar.php">More Shipper Pain on the Way as Ocean Carriers Levy Aggressive Peak Season Surcharges (PSS) Amid Lingering Cape Route Diversions & Spot Rate Volatility</a>
                                                </div>
                                                <div class="newsletter-tag-container">
                                                    <span class="newsletter-tag">Global Trade Winds</span>
                                                    <span class="newsletter-tag">Ocean Freight Rates</span>
                                                    <span class="newsletter-tag">Peak Season Surcharge</span>
                                                </div>
                                                <p class="newsletter-article-text">
                                                    <strong>Global Pulse:</strong> As post-peak spot freight rates soften, top ocean carriers are pushing unexpected late-November Peak Season Surcharges (PSS) of $1,000–$1,600/FEU. With Cape of Good Hope detours burning hundreds of additional fuel tonnes per round trip, carriers are unbundling base rates to defend operating margins, exacerbating container deficits and cost inflation for Indian exporters at JNPT and Mundra.
                                                </p>
                                                <div class="newsletter-article-footer">
                                                    <a href="pulse/1795103120/global-macro-radar.php" class="newsletter-read-more">Read Full Analysis &rarr;</a>
                                                    <a href="https://theloadstar.com/more-shipper-pain-on-the-way-as-carriers-levy-new-peak-season-surcharges/" target="_blank" class="newsletter-source-btn"><i class="fa fa-external-link"></i> View Original Source</a>
                                                </div>
                                            </div>

                                            <!-- SECTION 2 -->
                                            <div class="newsletter-section-header">
                                                <h2 class="newsletter-section-title">2. The Tech Lab</h2>
                                            </div>

                                            <div class="newsletter-article-card">
                                                <div class="newsletter-article-title">
                                                    <a href="pulse/1795103120/tech-lab.php">Blanked Sailings on the Rise & Spot Rates Under Pressure: How AI-Driven Dynamic Network Visibility & Real-Time Booking Engines Protect Freight Forwarders</a>
                                                </div>
                                                <div class="newsletter-tag-container">
                                                    <span class="newsletter-tag">Logistics Tech</span>
                                                    <span class="newsletter-tag">AI in Logistics</span>
                                                    <span class="newsletter-tag">Dynamic Visibility</span>
                                                </div>
                                                <p class="newsletter-article-text">
                                                    <strong>Automation Expansion:</strong> With carrier alliances withdrawing up to 22% of weekly vessel capacity through rolling blank sailings, forwarders are deploying Agentic AI and predictive visibility platforms. By tracking real-time vessel delays, port bottlenecks, and automated API re-booking options, these systems resolve booking exceptions in seconds and insulate shippers from rollover penalties.
                                                </p>
                                                <div class="newsletter-article-footer">
                                                    <a href="pulse/1795103120/tech-lab.php" class="newsletter-read-more">Read Full Analysis &rarr;</a>
                                                    <a href="https://theloadstar.com/blanked-sailings-on-the-rise-with-container-spot-rates-on-a-gentle-decline/" target="_blank" class="newsletter-source-btn"><i class="fa fa-external-link"></i> View Original Source</a>
                                                </div>
                                            </div>

                                            <!-- SECTION 3 -->
                                            <div class="newsletter-section-header">
                                                <h2 class="newsletter-section-title">3. Government & Policy</h2>
                                            </div>

                                            <div class="newsletter-article-card">
                                                <div class="newsletter-article-title">
                                                    <a href="pulse/1795103120/government-policy.php">Sagarmanthan "The Great Oceans Dialogue" Concludes in New Delhi: Setting India's Strategic Blueprint for Maritime Amrit Kaal Vision 2047, Green Ports, and Global Transshipment Hubs</a>
                                                </div>
                                                <div class="newsletter-tag-container">
                                                    <span class="newsletter-tag">Sagarmanthan</span>
                                                    <span class="newsletter-tag">Maritime Amrit Kaal</span>
                                                    <span class="newsletter-tag">Port Reforms</span>
                                                </div>
                                                <p class="newsletter-article-text">
                                                    <strong>India Focus:</strong> The Ministry of Ports, Shipping and Waterways concluded the maiden Sagarmanthan dialogue, outlining actionable milestones under Maritime Amrit Kaal Vision 2047. Backed by PM Modi's vision of a rules-based maritime order, India is fast-tracking deep-water transshipment mega-ports at Vadhavan and Galathea Bay, powered by the Sagarmala Finance Corporation and green hydrogen hubs.
                                                </p>
                                                <div class="newsletter-article-footer">
                                                    <a href="pulse/1795103120/government-policy.php" class="newsletter-read-more">Read Full Analysis &rarr;</a>
                                                    <a href="https://pib.gov.in/PressReleasePage.aspx?PRID=2074771" target="_blank" class="newsletter-source-btn"><i class="fa fa-external-link"></i> View Original Source</a>
                                                </div>
                                            </div>

                                            <!-- SECTION 4 -->
                                            <div class="newsletter-section-header">
                                                <h2 class="newsletter-section-title">4. Global Best Practices</h2>
                                            </div>

                                            <div class="newsletter-article-card">
                                                <div class="newsletter-article-title">
                                                    <a href="pulse/1795103120/global-best-practices.php">Navigating the Container Freight Rate Slide on Larger Indian Trades: How Agile Forwarders and NVOCCs Deploy Index-Linked Hedging and Sea-Air Multimodal Routing</a>
                                                </div>
                                                <div class="newsletter-tag-container">
                                                    <span class="newsletter-tag">Freight Forwarding</span>
                                                    <span class="newsletter-tag">Rate Hedging</span>
                                                    <span class="newsletter-tag">Multimodal Routing</span>
                                                </div>
                                                <p class="newsletter-article-text">
                                                    <strong>Operational Strategy:</strong> Facing downward spot rate corrections on outbound trades to Europe and the US East Coast coupled with carrier capacity manipulation, Tier-1 forwarders are abandoning fixed-rate traps. By structuring 60-day index-linked contracts and routing high-value cargo through sea-air multimodal bridges via Dubai and Muscat, forwarders cut transit times by 65% while capping freight risk.
                                                </p>
                                                <div class="newsletter-article-footer">
                                                    <a href="pulse/1795103120/global-best-practices.php" class="newsletter-read-more">Read Full Analysis &rarr;</a>
                                                    <a href="https://www.maritimegateway.com/container-freight-rate-slide-on-larger-indian-trades/" target="_blank" class="newsletter-source-btn"><i class="fa fa-external-link"></i> View Original Source</a>
                                                </div>
                                            </div>

                                            <!-- SECTION 5 -->
                                            <div class="newsletter-section-header">
                                                <h2 class="newsletter-section-title">5. The Talent Bench</h2>
                                            </div>

                                            <div class="newsletter-article-card">
                                                <div class="newsletter-article-title">
                                                    <a href="pulse/1795103120/talent-bench.php">Logistics Skill Council Recognises FFFAI as Strategic Training Partner: Closing the Port-to-Hinterland Skills Mismatch by Certifying the Next-Gen Digital Logistics Workforce</a>
                                                </div>
                                                <div class="newsletter-tag-container">
                                                    <span class="newsletter-tag">Logistics Talent</span>
                                                    <span class="newsletter-tag">FFFAI & LSSC</span>
                                                    <span class="newsletter-tag">Hybrid Operator</span>
                                                </div>
                                                <p class="newsletter-article-text">
                                                    <strong>Workforce Trend:</strong> The Logistics Sector Skill Council has officially partnered with FFFAI to institutionalize formal NSQF-aligned certifications for Customs House Agents and freight forwarders. Addressing critical skills mismatches around ULIP 2.0, e-DO, and faceless customs, the initiative trains "Hybrid Logistics Technicians" to power India's burgeoning multimodal corridors.
                                                </p>
                                                <div class="newsletter-article-footer">
                                                    <a href="pulse/1795103120/talent-bench.php" class="newsletter-read-more">Read Full Analysis &rarr;</a>
                                                    <a href="https://www.maritimegateway.com/logistics-skill-council-recognises-fffai-as-training-partner/" target="_blank" class="newsletter-source-btn"><i class="fa fa-external-link"></i> View Original Source</a>
                                                </div>
                                            </div>

                                            <!-- FEEDBACK SECTION -->
                                            <div class="newsletter-feedback-section">
                                                <h3 class="newsletter-feedback-title">Was this edition useful to you?</h3>
                                                <p class="newsletter-feedback-subtitle">Your feedback helps us tailor future logistics intelligence brief issues.</p>
                                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-top: 12px;">
                                                    <tr>
                                                        <td align="center">
                                                            <!-- Feedback Reaction Buttons -->
                                                            <a href="contact.php?feedback=insightful&issue=49" class="newsletter-feedback-btn" target="_blank">
                                                                🤩 Insightful
                                                            </a>
                                                            <a href="contact.php?feedback=good&issue=49" class="newsletter-feedback-btn" target="_blank">
                                                                👍 Good
                                                            </a>
                                                            <a href="contact.php?feedback=okay&issue=49" class="newsletter-feedback-btn" target="_blank">
                                                                😐 Average
                                                            </a>
                                                            <a href="contact.php?feedback=needs-work&issue=49" class="newsletter-feedback-btn" target="_blank">
                                                                👎 Needs Work
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <p style="margin-top: 14px; margin-bottom: 0; font-size: 12px; color: #718096;">
                                                    Have additional comments? <a href="mailto:tirwin.communications@tirwin.in?subject=Logistics%20Pulse%20Feedback" style="color: #0055a5; text-decoration: underline;">Send feedback directly to our editors</a>.
                                                </p>
                                            </div>

                                        </td>
                                    </tr>

                                    <!-- SOCIAL & CONNECT SECTION -->
                                    <tr>
                                        <td class="newsletter-connect-section">
                                            <div class="newsletter-connect-title">Connect With Us</div>
                                            
                                            <!-- Social Icons Row -->
                                            <table border="0" cellpadding="0" cellspacing="0" class="newsletter-social-icon-table">
                                                <tr>
                                                    <td align="center">
                                                        <!-- LinkedIn -->
                                                        <a href="https://www.linkedin.com/company/tirwin-management-services" target="_blank" class="newsletter-social-icon-btn social-linkedin" title="LinkedIn">
                                                            <img src="https://img.icons8.com/ios-filled/48/ffffff/linkedin.png" alt="LinkedIn" width="20" height="20" style="vertical-align: middle; width: 20px; height: 20px;">
                                                        </a>
                                                        
                                                        <!-- X / Twitter -->
                                                        <a href="https://x.com/tirwinmgmt" target="_blank" class="newsletter-social-icon-btn social-x" title="X (Twitter)">
                                                            <img src="https://img.icons8.com/ios-filled/48/ffffff/twitterx.png" alt="X" width="20" height="20" style="vertical-align: middle; width: 20px; height: 20px;">
                                                        </a>
                                                        
                                                        <!-- Facebook -->
                                                        <a href="https://www.facebook.com/tirwinmanagementservices" target="_blank" class="newsletter-social-icon-btn social-facebook" title="Facebook">
                                                            <img src="https://img.icons8.com/ios-filled/48/ffffff/facebook-new.png" alt="Facebook" width="20" height="20" style="vertical-align: middle; width: 20px; height: 20px;">
                                                        </a>
                                                        
                                                        <!-- Instagram -->
                                                        <a href="https://www.instagram.com/tirwin_in/" target="_blank" class="newsletter-social-icon-btn social-instagram" title="Instagram">
                                                            <img src="https://img.icons8.com/ios-filled/48/ffffff/instagram-new.png" alt="Instagram" width="20" height="20" style="vertical-align: middle; width: 20px; height: 20px;">
                                                        </a>
                                                        
                                                        <!-- YouTube -->
                                                        <a href="https://www.youtube.com/@tirwin" target="_blank" class="newsletter-social-icon-btn social-youtube" title="YouTube">
                                                            <img src="https://img.icons8.com/ios-filled/48/ffffff/youtube-play.png" alt="YouTube" width="20" height="20" style="vertical-align: middle; width: 20px; height: 20px;">
                                                        </a>

                                                        <!-- Website -->
                                                        <a href="index.php" target="_blank" class="newsletter-social-icon-btn social-website" title="Tirwin Website">
                                                            <img src="https://img.icons8.com/ios-filled/48/ffffff/domain.png" alt="Website" width="20" height="20" style="vertical-align: middle; width: 20px; height: 20px;">
                                                        </a>
                                                    </td>
                                                </tr>
                                            </table>

                                            <!-- Share Newsletter Options -->
                                            <div class="newsletter-share-container">
                                                <span>Share this edition:</span>
                                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=https%3A%2F%2Ftirwin.in%2Fpulse%2Ftirwin-pulse-latest.php" target="_blank" class="newsletter-share-link">LinkedIn</a> &bull;
                                                <a href="https://api.whatsapp.com/send?text=Check%20out%20the%20Logistics%20Intelligence%20Brief%20by%20Tirwin:%20https%3A%2F%2Ftirwin.in%2Fpulse%2Ftirwin-pulse-latest.php" target="_blank" class="newsletter-share-link">WhatsApp</a> &bull;
                                                <a href="mailto:?subject=Logistics%20Intelligence%20Brief%20by%20Tirwin&body=Thought%20you%20might%20find%20this%20interesting:%20https%3A%2F%2Ftirwin.in%2Fpulse%2Ftirwin-pulse-latest.php" class="newsletter-share-link">Forward Email</a>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- FOOTER -->
                                    <tr>
                                        <td class="newsletter-footer">
                                            <p style="margin: 0 0 8px 0; font-weight: 600; color: #e2e8f0;">Tirwin Management Services (P) Ltd.</p>
                                            <p style="margin: 0 0 12px 0;">Logistics & Supply Chain Intelligence Advisory</p>
                                            <div class="newsletter-footer-divider"></div>
                                            <p style="margin: 8px 0;">
                                                &copy; 2026 Tirwin Management Services (P) Ltd. All rights reserved.
                                            </p>
                                            <p style="margin: 8px 0;">
                                                <a href="index.php" target="_blank">www.tirwin.in</a> &nbsp;|&nbsp;
                                                <a href="contact.php" target="_blank">Contact Us</a> &nbsp;|&nbsp;
                                                <a href="privacy.php" target="_blank">Privacy Policy</a>
                                            </p>
                                            <p style="margin: 12px 0 0 0; font-size: 11px; color: #718096;">
                                                You received this email because you subscribed to the Tirwin Logistics Intelligence Brief.<br>
                                                <a href="unsubscribe.php" style="color: #a0aec0; text-decoration: underline;">Unsubscribe from this list</a>
                                            </p>
                                        </td>
                                    </tr>

                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <?php include('../include/footer.php'); ?>
    <a id="scrollTop"><i class="icon-chevron-up"></i><i class="icon-chevron-up"></i></a>
    <script src="js/jquery.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/functions.js"></script>
</body>
</html>
