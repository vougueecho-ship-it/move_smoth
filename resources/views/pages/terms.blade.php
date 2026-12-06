@extends('layouts.master')

@section('title', 'Terms of Service | Move Smoth Directory Rules')
@section('meta_description', 'Review the Move Smoth Terms of Service for using our mover directory, calculators, reviews, and quote tools.')
@section('og_description', 'Rules for using Move Smoth’s mover directory, quotes, and review tools.')
@section('og_title', 'Terms of Service | Move Smoth')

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
                        <a href="#section-1" class="toc-link">1. Acceptance of Terms</a>
                        <a href="#section-2" class="toc-link">2. Definitions of Key Terms</a>
                        <a href="#section-3" class="toc-link">3. Eligibility & Registrations</a>
                        <a href="#section-4" class="toc-link">4. Platform Rules & Use</a>
                        <a href="#section-5" class="toc-link">5. Quote Request Process</a>
                        <a href="#section-6" class="toc-link">6. Independent Mover Status</a>
                        <a href="#section-7" class="toc-link">7. User Content & Reviews</a>
                        <a href="#section-8" class="toc-link">8. Intellectual Property</a>
                        <a href="#section-9" class="toc-link">9. Disclaimer of Warranties</a>
                        <a href="#section-10" class="toc-link">10. Limitation of Liability</a>
                        <a href="#section-11" class="toc-link">11. Indemnification</a>
                        <a href="#section-12" class="toc-link">12. Dispute Resolution</a>
                        <a href="#section-13" class="toc-link">13. Severability & Waiver</a>
                        <a href="#section-14" class="toc-link">14. Service Termination</a>
                        <a href="#section-15" class="toc-link">15. Terms Modifications</a>
                    </nav>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-lg-9">
                <div class="legal-card">
                    <h1 class="mb-2">Terms of Service</h1>
                    <p class="text-muted mb-4">Effective Date: June 04, 2026 | Last Updated: June 04, 2026</p>
                    <hr class="mb-5">

                    <p class="lead text-dark">Welcome to MoveSmoth. Please read these Terms of Service (“Terms,” “Agreement,” or “Terms of Service”) before you use our website, calculators, quote forms, directories, reviews, or support tools. These Terms are a binding agreement between you and MoveSmoth.</p>

                    <p>By using MoveSmoth.com or submitting a quote form, you agree to these Terms, our Privacy Policy, and our Cookie Policy. If you do not agree, do not use the platform.</p>

                    <!-- Section 1 -->
                    <h2 id="section-1">1. Acceptance of Terms and Scope of Agreement</h2>
                    <p>MoveSmoth (“MoveSmoth,” “we,” “our,” or “us”) helps people find independent licensed movers (“Movers,” “Moving Companies,” or “Service Providers”). These Terms apply to visitors, registered users, and company listing owners.</p>
                    <p>MoveSmoth is not a licensed mover, broker, or freight forwarder. We do not haul goods, hire drivers, run trucks, pack boxes, or broker moving contracts. We are a directory and matching platform. Any deal you make with a Mover is only between you and that Mover. MoveSmoth is not a party to that deal and is not legally or financially responsible for it.</p>

                    <!-- Section 2 -->
                    <h2 id="section-2">2. Definitions of Key Terms</h2>
                    <p>In these Terms, capitalized words mean:</p>
                    <ul>
                        <li><strong>Platform:</strong> MoveSmoth.com and related tools, forms, and databases.</li>
                        <li><strong>User:</strong> Anyone who visits, uses calculators, compares Movers, or requests a quote.</li>
                        <li><strong>Mover Profile:</strong> A company listing with ratings, reviews, location, services, and USDOT details.</li>
                        <li><strong>Lead Submission:</strong> Move details and contact info you send to get price estimates.</li>
                        <li><strong>Content:</strong> Text, reviews, code, design, images, and tools on the Platform.</li>
                    </ul>

                    <!-- Section 3 -->
                    <h2 id="section-3">3. Eligibility and User Account Registrations</h2>
                    <p>By using or registering on the Platform, you confirm you are at least 18 and can enter a contract. If you act for a company, you confirm you can bind that company to these Terms.</p>
                    <p>You can search and use the calculator without an account. Some features need a profile, such as reviews or listing a moving company. Give accurate details and keep them updated. Keep your login private. You are responsible for activity under your account. Tell us right away if you see unauthorized use.</p>

                    <!-- Section 4 -->
                    <h2 id="section-4">4. Platform Rules and Permitted Use</h2>
                    <p>We give you a limited, revocable license to use the Platform for personal use (or for your Mover listing if you are registered). Follow all applicable laws.</p>
                    <p>You agree you will <strong>not</strong>:</p>
                    <ul>
                        <li>Use the Platform for fraud, including fake quote requests or false inventories.</li>
                        <li>Scrape or harvest mover data, reviews, or database content with bots without our written permission.</li>
                        <li>Post fake, harmful, or duplicate reviews. Reviews must be real first-hand experiences.</li>
                        <li>Bypass or attack our security systems.</li>
                        <li>Send malware, spam, or unsolicited marketing through the Platform.</li>
                    </ul>

                    <!-- Section 5 -->
                    <h2 id="section-5">5. The Quote Request and Matchmaking Process</h2>
                    <p>When you submit a quote form and click “Get Quote” or “Submit Request,” you allow MoveSmoth to send your name, phone, email, route, and inventory details to the Movers you chose so they can contact you with estimates.</p>
                    <p>Calculator prices are planning estimates only. They are not binding contracts. Only a Mover can issue a final estimate after a survey. We do not guarantee that calculator prices are exact, or that any Mover will reply.</p>

                    <!-- Section 6 -->
                    <h2 id="section-6">6. Independent Mover Status and Licensing Disclaimers</h2>
                    <p>We show licensing details (such as USDOT and MC numbers) and ratings. We check FMCSA records from time to time, but we do not promise that every detail is always current or complete. You must verify a Mover’s license, insurance, and safety record before you hire them.</p>
                    <p>We do not endorse or guarantee any Mover’s quality or safety. Movers are independent. We do not inspect their trucks, staff, or operations. Hiring a Mover is at your own risk.</p>

                    <!-- Section 7 -->
                    <h2 id="section-7">7. User Generated Content and Review Guidelines</h2>
                    <p>Users may post reviews and comments (“User Generated Content”). By posting, you confirm that:</p>
                    <ul>
                        <li>You own the rights to that content.</li>
                        <li>It is honest and based on a real experience with the Mover.</li>
                        <li>It is not defamatory, harassing, or offensive.</li>
                        <li>You were not paid or rewarded for a positive review, and you are not an employee or direct competitor of the Mover.</li>
                    </ul>
                    <p>By posting, you give MoveSmoth a worldwide, royalty-free license to host, display, edit, and share that content. We may remove content that breaks these Terms, without notice. We are not required to monitor every post.</p>

                    <!-- Section 8 -->
                    <h2 id="section-8">8. Intellectual Property Rights</h2>
                    <p>Platform Content—including text, code, design, logos, calculators, and databases—belongs to MoveSmoth or its licensors. It is protected by U.S. and international IP laws.</p>
                    <p>Do not copy, republish, sell, or reuse Content without our written consent. Unauthorized use may lead to account termination and legal action.</p>

                    <!-- Section 9 -->
                    <h2 id="section-9">9. Disclaimer of Warranties</h2>
                    <p>THE PLATFORM AND ALL CONTENT, SERVICES, CALCULATORS, LISTINGS, AND RATINGS ARE PROVIDED “AS IS” AND “AS AVAILABLE,” WITHOUT WARRANTIES OF ANY KIND, EXPRESS OR IMPLIED. MoveSmoth DISCLAIMS WARRANTIES INCLUDING MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE, TITLE, NON-INFRINGEMENT, AND ACCURACY.</p>
                    <p>MoveSmoth DOES NOT PROMISE THE PLATFORM WILL BE ERROR-FREE, VIRUS-FREE, OR ALWAYS UP TO DATE. CALCULATOR PRICES ARE FOR COMPARISON ONLY. YOU USE THEM AT YOUR OWN RISK.</p>

                    <!-- Section 10 -->
                    <h2 id="section-10">10. Comprehensive Limitation of Liability</h2>
                    <p>TO THE FULLEST EXTENT ALLOWED BY LAW, MoveSmoth AND ITS OFFICERS, EMPLOYEES, AND PROVIDERS ARE NOT LIABLE FOR INDIRECT, INCIDENTAL, SPECIAL, PUNITIVE, OR CONSEQUENTIAL DAMAGES. THIS INCLUDES LOST PROFITS, LOST DATA, OR BUSINESS LOSS, UNDER ANY LEGAL THEORY.</p>
                    <p>MoveSmoth IS NOT LIABLE FOR DISPUTES, DAMAGE, LOSS, EXTRA FEES, DELAYS, OR INJURY RELATED TO THIRD-PARTY MOVERS. IF A MOVER DAMAGES ITEMS, ADDS FEES, OR FAILS TO SHOW UP, YOUR CLAIM IS AGAINST THAT MOVER—NOT MoveSmoth. OUR TOTAL LIABILITY UNDER THESE TERMS WILL NOT EXCEED ONE HUNDRED U.S. DOLLARS ($100.00).</p>

                    <!-- Section 11 -->
                    <h2 id="section-11">11. Indemnification</h2>
                    <p>You agree to defend and hold harmless MoveSmoth and its affiliates, officers, employees, and licensors from claims, losses, and costs (including reasonable attorney fees) that arise from:</p>
                    <ul>
                        <li>Your breach of these Terms.</li>
                        <li>Your use of the Platform or reliance on calculators and comparisons.</li>
                        <li>Content or reviews you post.</li>
                        <li>Your violation of someone else’s rights.</li>
                        <li>Your deals or disputes with any Mover.</li>
                    </ul>

                    <!-- Section 12 -->
                    <h2 id="section-12">12. Dispute Resolution and Governing Law</h2>
                    <p>These Terms are governed by the laws of the State of Texas. Any legal case must be filed in state or federal courts in Travis County, Austin, Texas. You agree to that venue.</p>
                    <p>TO THE FULLEST EXTENT ALLOWED BY LAW, YOU AND MoveSmoth AGREE TO RESOLVE DISPUTES ONLY ON AN INDIVIDUAL BASIS—NOT AS A CLASS OR GROUP ACTION. YOU WAIVE CLASS ACTION PARTICIPATION.</p>

                    <!-- Section 13 -->
                    <h2 id="section-13">13. Severability, Entire Agreement, and Waiver</h2>
                    <p>These Terms, plus the Privacy Policy, Cookie Policy, and any Mover commercial agreements, are the full agreement between you and MoveSmoth about the Platform. They replace earlier agreements.</p>
                    <p>If a court finds one part invalid, the rest still applies. If we do not enforce a rule once, that does not mean we waive it later.</p>

                    <!-- Section 14 -->
                    <h2 id="section-14">14. Service Termination and Access Restrictions</h2>
                    <p>We may suspend or end your access, listing, or account at any time if you break these Terms, submit fraud, create a security risk, or if law enforcement asks us to. When access ends, your license under these Terms ends right away.</p>

                    <!-- Section 15 -->
                    <h2 id="section-15">15. Terms Modifications and Contact Details</h2>
                    <p>We may update these Terms at any time. We will change the “Last Updated” date. For major changes, we may post a homepage notice or email registered users. If you keep using the Platform after changes, you accept them.</p>
                    <p>Questions about these Terms? Contact Legal Operations:</p>

                    <div class="card p-4 bg-light border-0 mt-4" style="border-radius: 12px;">
                        <h6 class="fw-bold text-dark mb-2">MoveSmoth Legal Operations</h6>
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
