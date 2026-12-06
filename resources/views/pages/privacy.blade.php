@extends('layouts.master')

@section('title', 'Privacy Policy | How Move Smoth Protects Your Data')
@section('meta_description', 'Read how Move Smoth collects, uses, and protects your personal data when you request quotes, compare movers, or contact support.')
@section('og_description', 'How Move Smoth handles personal data for quote requests, reviews, and support.')
@section('og_title', 'Privacy Policy | Move Smoth')

@section('custom_styles')
<style>
    html {
        scroll-behavior: smooth;
    }
    .legal-page {
        padding: 80px 0;
        background: #f8fafc;
    }
    .legal-card {
        background: white;
        border-radius: 24px;
        padding: 50px;
        box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        line-height: 1.8;
    }
    .legal-card h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: #0f172a;
    }
    .legal-card h2 {
        font-size: 1.5rem;
        margin-top: 40px;
        margin-bottom: 20px;
        color: #0f172a;
        font-weight: 700;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 10px;
    }
    .legal-card h3 {
        font-size: 1.2rem;
        margin-top: 30px;
        margin-bottom: 15px;
        color: #1e293b;
        font-weight: 700;
    }
    .legal-card p, .legal-card li {
        color: #475569;
        font-size: 1rem;
    }
    .legal-card ul, .legal-card ol {
        margin-bottom: 20px;
        padding-left: 20px;
    }
    .legal-card li {
        margin-bottom: 8px;
    }
    .legal-sidebar {
        position: -webkit-sticky;
        position: sticky;
        top: 100px;
        align-self: start;
        z-index: 10;
    }
    .toc-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }
    .toc-link {
        display: block;
        padding: 8px 12px;
        color: #64748b;
        text-decoration: none;
        border-left: 2px solid transparent;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        font-weight: 500;
    }
    .toc-link:hover, .toc-link.active {
        color: #2563eb;
        border-left-color: #2563eb;
        background: #f8fafc;
        border-radius: 0 8px 8px 0;
    }

    @media (max-width: 991.98px) {
        .legal-page {
            padding: 20px 0 48px;
        }

        .legal-page .row {
            --bs-gutter-y: 1rem;
        }

        .legal-sidebar,
        .legal-card,
        .legal-page .col-lg-9 {
            min-width: 0;
            max-width: 100%;
        }

        .legal-sidebar {
            position: static;
            margin-bottom: 4px;
        }

        .toc-card {
            padding: 14px 14px 12px;
        }

        .legal-toc-title {
            margin-bottom: 10px !important;
            font-size: 0.78rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .toc-card nav {
            flex-direction: row !important;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 8px !important;
            margin: 0 -2px;
            padding-bottom: 4px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .toc-card nav::-webkit-scrollbar {
            display: none;
        }

        .toc-link {
            flex: none;
            white-space: nowrap;
            border: 1px solid #e2e8f0;
            border-left-color: #e2e8f0;
            border-radius: 999px;
            padding: 8px 12px;
            background: #fff;
        }

        .legal-card {
            padding: 22px 16px;
            border-radius: 16px;
            overflow-wrap: break-word;
        }

        .legal-card h1 {
            font-size: 1.85rem;
            line-height: 1.15;
        }

        .legal-card h2 {
            font-size: 1.25rem;
            margin-top: 28px;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .legal-card h3 {
            font-size: 1.05rem;
            margin-top: 22px;
        }

        .legal-card .lead {
            font-size: 1.02rem;
        }

        .legal-card hr {
            margin-bottom: 1.25rem !important;
        }
    }
</style>
@endsection

@section('content')
<div class="legal-page">
    <div class="container">
        <div class="row g-5">
            <!-- Sidebar TOC -->
            <div class="col-lg-3 legal-sidebar">
                <div class="toc-card">
                    <p class="fw-bold text-dark mb-3 legal-toc-title">Table of Contents</p>
                    <nav class="d-flex flex-column gap-1">
                        <a href="#section-1" class="toc-link">1. Introduction & Scope</a>
                        <a href="#section-2" class="toc-link">2. Definitions & Interpretations</a>
                        <a href="#section-3" class="toc-link">3. Information We Collect</a>
                        <a href="#section-4" class="toc-link">4. Legal Bases for Processing</a>
                        <a href="#section-5" class="toc-link">5. How We Use Data</a>
                        <a href="#section-6" class="toc-link">6. Sharing & Disclosing Info</a>
                        <a href="#section-7" class="toc-link">7. Cookies & Analytics</a>
                        <a href="#section-8" class="toc-link">8. Cross-Border Transfers</a>
                        <a href="#section-9" class="toc-link">9. Data Security Measures</a>
                        <a href="#section-10" class="toc-link">10. Data Retention Policies</a>
                        <a href="#section-11" class="toc-link">11. Your Legal Privacy Rights</a>
                        <a href="#section-12" class="toc-link">12. Children's Privacy Rights</a>
                        <a href="#section-13" class="toc-link">13. Third-Party Websites</a>
                        <a href="#section-14" class="toc-link">14. Revisions & Amendments</a>
                        <a href="#section-15" class="toc-link">15. Contacting Our DPO</a>
                    </nav>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-lg-9">
                <div class="legal-card">
                    <h1 class="mb-2">Privacy Policy</h1>
                    <p class="text-muted mb-4">Effective Date: June 04, 2026 | Last Updated: June 04, 2026</p>
                    <hr class="mb-5">

                    <p class="lead text-dark">Welcome to MoveSmoth. We care about your privacy. This Privacy Policy explains how we collect, use, protect, and share your personal information when you use our website, calculators, quote tools, and support channels.</p>

                    <p>By using MoveSmoth.com, requesting quotes, comparing movers, writing reviews, or contacting us, you agree to this Privacy Policy. If you do not agree, please stop using our site and services.</p>

                    <!-- Section 1 -->
                    <h2 id="section-1">1. Introduction and Scope of Policy</h2>
                    <p>MoveSmoth ("MoveSmoth," "we," "our," or "us") runs a moving directory and quote tools. We help people ("users," "you," or "your") find licensed independent movers ("Movers," "Moving Companies," or "Service Providers").</p>
                    <p>This Policy covers data we collect on MoveSmoth.com, our forms, emails, and phone support. It does <strong>not</strong> cover how independent Movers handle your data. After we send your details for a quote, that Mover follows its own privacy rules. Please read their policy before you hire them.</p>

                    <!-- Section 2 -->
                    <h2 id="section-2">2. Definitions and Key Interpretations</h2>
                    <p>These terms help you read this Policy. They follow rules such as the GDPR and California’s CCPA/CPRA:</p>
                    <ul>
                        <li><strong>Personal Data / Personal Information:</strong> Details that can identify you. Examples: name, email, phone, IP address, postal address, and move details.</li>
                        <li><strong>Processing:</strong> Any use of Personal Data. Examples: collect, store, share, or delete.</li>
                        <li><strong>Data Controller:</strong> Who decides why and how data is used. MoveSmoth is the controller for data you submit on our platform.</li>
                        <li><strong>Data Processor:</strong> A vendor that handles data for us. Examples: cloud hosts, email tools, and analytics tools.</li>
                        <li><strong>Mover Leads / Direct Requests:</strong> Move details you send to get quotes. Examples: ZIP codes, home size, move date, and contact info.</li>
                    </ul>

                    <!-- Section 3 -->
                    <h2 id="section-3">3. Detailed Breakdown of Information We Collect</h2>
                    <p>We collect information in three ways, based on how you use the site:</p>
                    
                    <h3>3.1 Information You Provide to Us Voluntarily</h3>
                    <p>You may share data when you use calculators, list a company, write a review, or contact support. This can include:</p>
                    <ul>
                        <li><strong>Contact Details:</strong> Name, phone, and email so we can send quote updates.</li>
                        <li><strong>Relocation Coordinates:</strong> Origin and destination ZIP, city, and state.</li>
                        <li><strong>Move Parameters:</strong> Home size, rooms, weight estimates, move date, packing needs, and storage needs.</li>
                        <li><strong>Custom Messages:</strong> Notes about fragile items or delivery needs.</li>
                        <li><strong>User Reviews:</strong> Ratings and comments about Movers.</li>
                    </ul>

                    <h3>3.2 Information Collected Automatically Through Technology</h3>
                    <p>When you browse, our systems may collect:</p>
                    <ul>
                        <li><strong>Device and Connection Metrics:</strong> IP address, browser, language, and device type.</li>
                        <li><strong>Usage Telemetry:</strong> Pages viewed, time on page, clicks, search terms, and timestamps.</li>
                        <li><strong>Geolocation Data:</strong> Approximate location from your IP to suggest nearby cities.</li>
                    </ul>

                    <h3>3.3 Information Acquired from External Third Parties</h3>
                    <p>We check mover records from sources such as FMCSA, USDOT databases, business registries, and public review sites.</p>

                    <!-- Section 4 -->
                    <h2 id="section-4">4. Legitimate Legal Bases for Processing Data</h2>
                    <p>If you live in the EEA, UK, or a place with similar laws, we process Personal Data only when we have a valid reason. Under GDPR Article 6, those reasons include:</p>
                    <ol>
                        <li><strong>Performance of a Contract:</strong> We need the data to provide the service you asked for, such as sending your move details for quotes.</li>
                        <li><strong>Consent:</strong> You clearly agree to a use, such as newsletters or optional cookies. You can withdraw consent at any time.</li>
                        <li><strong>Legitimate Interests:</strong> We need the data to run and improve the site, fix errors, stop fraud, and keep the platform secure—as long as this does not override your rights.</li>
                        <li><strong>Legal Obligations:</strong> We must follow the law, such as tax rules or court orders.</li>
                    </ol>

                    <!-- Section 5 -->
                    <h2 id="section-5">5. Detailed Explanation of How We Use Your Data</h2>
                    <p>We use your data to help you plan a move and keep the site working. We use it to:</p>
                    <ul>
                        <li><strong>Quote Facilitation & Connection:</strong> Send your move details and contact info to Movers you choose so they can reply with estimates.</li>
                        <li><strong>Platform Maintenance & Enhancement:</strong> Run the site, improve search and comparison tools, and build useful features.</li>
                        <li><strong>Customer Support:</strong> Answer questions, fix form issues, check reviews, and help with logins.</li>
                        <li><strong>User Communications:</strong> Send quote confirmations, important notices, and (when allowed) offers related to your move.</li>
                        <li><strong>Fraud Mitigation & Compliance:</strong> Spot bots, stop fake reviews, check USDOT records, and protect the site.</li>
                    </ul>

                    <!-- Section 6 -->
                    <h2 id="section-6">6. Sharing and Disclosure of Information</h2>
                    <p>We do not sell, rent, or lease your contact info to marketing companies. We share data only in these cases:</p>

                    <h3>6.1 Authorized Moving Service Providers</h3>
                    <p>When you click “Get Quote,” you allow us to send your name, phone, email, route, and move size to those Movers. They may contact you about quotes and scheduling only. They may not use your details for other purposes.</p>

                    <h3>6.2 External Third-Party Vendors and Subcontractors</h3>
                    <p>We use trusted vendors under data-protection agreements. They may not use your data for their own marketing. Examples: hosting, email delivery, map/ZIP tools, and analytics.</p>

                    <h3>6.3 Legal Compliance, Enforcement, and Emergency Scenarios</h3>
                    <p>We may share data if the law requires it, or if we believe we must do so to protect users, stop fraud, or defend MoveSmoth’s rights.</p>

                    <h3>6.4 Corporate Reorganization and Business Transitions</h3>
                    <p>If MoveSmoth is sold, merged, or reorganized, your data may transfer with the business. We will notify you by email or a clear notice on the site.</p>

                    <!-- Section 7 -->
                    <h2 id="section-7">7. Comprehensive Cookie and Tracking Technologies</h2>
                    <p>We use cookies and similar tools to keep the site working, remember your searches, and see which pages help users most.</p>
                    <p>For full cookie details and opt-out steps, read our <a href="{{ route('front.cookies') }}">Cookie Policy</a>.</p>

                    <!-- Section 8 -->
                    <h2 id="section-8">8. International Cross-Border Data Transfers</h2>
                    <p>MoveSmoth is hosted in the United States. If you visit from another country, your data may be processed in the U.S. Privacy rules there may differ from your home country. By using the site, you agree to this transfer. Where needed, we use European Commission Standard Contractual Clauses (SCCs).</p>

                    <!-- Section 9 -->
                    <h2 id="section-9">9. Strategic Data Security Safeguards</h2>
                    <p>We take steps to protect your data from unauthorized access, loss, or misuse. These steps include:</p>
                    <ul>
                        <li>TLS/SSL encryption on pages and forms.</li>
                        <li>Secure cloud storage with firewalls.</li>
                        <li>Access limited to staff who need the data to do their job.</li>
                        <li>Regular checks of code, access controls, and hosting setup.</li>
                    </ul>
                    <p>No online system is fully risk-free. We use strong industry practices, but we cannot promise perfect security.</p>

                    <!-- Section 10 -->
                    <h2 id="section-10">10. Data Retention Policies and Archiving</h2>
                    <p>We keep Personal Data only as long as needed for the reasons in this Policy, or as the law requires:</p>
                    <ul>
                        <li><strong>Mover Leads / Quote Details:</strong> Kept for about 24 months for support and trend checks. Contact details are then anonymized.</li>
                        <li><strong>Platform Analytics:</strong> Aggregated stats may be kept longer. Individual IP session data is deleted or anonymized within 90 days.</li>
                        <li><strong>User Reviews:</strong> Kept while the directory is live, unless you ask us to delete them.</li>
                    </ul>

                    <!-- Section 11 -->
                    <h2 id="section-11">11. Your Comprehensive Legal Privacy Rights</h2>
                    <p>Your rights depend on where you live. We aim to honor these rights for all users:</p>

                    <h3>11.1 Rights Under the General Data Protection Regulation (GDPR)</h3>
                    <p>If you live in the EU or UK, you may:</p>
                    <ul>
                        <li><strong>Right of Access:</strong> Ask for a copy of your data.</li>
                        <li><strong>Right to Rectification:</strong> Ask us to fix wrong or incomplete data.</li>
                        <li><strong>Right to Erasure ("Right to be Forgotten"):</strong> Ask us to delete your data when the law allows.</li>
                        <li><strong>Right to Restriction:</strong> Ask us to pause processing while we review a dispute.</li>
                        <li><strong>Right to Data Portability:</strong> Ask for your data in a common file format.</li>
                        <li><strong>Right to Object:</strong> Object to certain processing, including marketing.</li>
                    </ul>

                    <h3>11.2 Rights Under the California Consumer Privacy Act (CCPA/CPRA)</h3>
                    <p>If you live in California, you may:</p>
                    <ul>
                        <li><strong>Right to Know:</strong> Ask what personal data we collected, shared, or disclosed in the past 12 months.</li>
                        <li><strong>Right to Delete:</strong> Ask us to delete personal information we collected from you.</li>
                        <li><strong>Right to Correct:</strong> Ask us to fix inaccurate personal data.</li>
                        <li><strong>Right to Opt-Out of Sale or Sharing:</strong> We do not sell your data for money. You can contact us to opt out of sharing used for ads.</li>
                        <li><strong>Right to Non-Discrimination:</strong> We will not deny service or charge different prices because you used your privacy rights.</li>
                    </ul>

                    <h3>11.3 Rights for Residents of Other US States</h3>
                    <p>Residents of Virginia, Colorado, Connecticut, Utah, and Texas have similar rights to access, correct, delete, export, and opt out of targeted ads. Use the contact details below to make a request.</p>

                    <!-- Section 12 -->
                    <h2 id="section-12">12. Children's Privacy Rights and Age Restrictions</h2>
                    <p>MoveSmoth is for adults planning a move. We do not knowingly collect data from children under 16. If we learn we collected a child’s data without parental consent, we will delete it. Contact us if you think a child shared personal information with us.</p>

                    <!-- Section 13 -->
                    <h2 id="section-13">13. Hyperlinks to External Third-Party Web Portals</h2>
                    <p>Our site may link to other websites, including Mover sites. We do not control those sites or their privacy practices. Clicking an external link is at your own risk. Please read their privacy policies.</p>

                    <!-- Section 14 -->
                    <h2 id="section-14">14. Amendments and Revisions to This Policy</h2>
                    <p>We may update this Privacy Policy when our tools, services, or the law change. We will change the “Last Updated” date at the top. For major changes, we may post a notice on the homepage or email registered users. Please check this page from time to time.</p>

                    <!-- Section 15 -->
                    <h2 id="section-15">15. Contacting Our Data Protection Officer</h2>
                    <p>Questions about this Privacy Policy? Want to access or delete your data? Contact our Data Protection Officer (DPO):</p>
                    
                    <div class="card p-4 bg-light border-0 mt-4" style="border-radius: 12px;">
                        <h6 class="fw-bold text-dark mb-2">MoveSmoth Privacy Operations</h6>
                        <ul class="list-unstyled mb-0 small">
                            <li><i class="fas fa-envelope text-primary me-2"></i> Email: <strong>contact@movesmoth.com</strong></li>
                            <li><i class="fas fa-map-marker-alt text-primary me-2"></i> Address: <strong>5900 Balcones Drive STE 100, Austin, TX 78731</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom_scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sections = document.querySelectorAll('.legal-card h2');
        const tocLinks = document.querySelectorAll('.toc-link');

        function changeActiveTocLink() {
            let index = sections.length;

            while(--index && window.scrollY + 150 < sections[index].offsetTop) {}
            
            tocLinks.forEach((link) => link.classList.remove('active'));
            if (index >= 0 && index < tocLinks.length) {
                tocLinks[index].classList.add('active');
            }
        }

        changeActiveTocLink();
        window.addEventListener('scroll', changeActiveTocLink);
    });
</script>
@endsection
