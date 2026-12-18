<div class="col-12 mb-4">
    <div class="ncf-container">
        @php
            $locationName = isset($contentMain->name) ? $contentMain->name : 'Your Selected Location';
        @endphp

        <!-- Top Header & Beacon -->
        <div class="ncf-header text-center">
            <div class="ncf-beacon">
                <div class="ncf-beacon-pulse"></div>
                <div class="ncf-beacon-icon">
                    <i class="fas fa-map-marker-alt"></i>
                    <span class="ncf-beacon-cross"><i class="fas fa-times"></i></span>
                </div>
            </div>

            <div class="ncf-location-pill">
                <span class="ncf-pill-dot"></span>
                <span>No Physical Training Centre in <strong>{{ $locationName }}</strong></span>
            </div>

            <h3 class="ncf-title">
                Don't Let Location Limit Your Career — <span class="ncf-gradient-text">Learn Online with ICA!</span>
            </h3>

            <p class="ncf-subtitle">
                While we do not have an offline campus in <strong>{{ $locationName }}</strong> at the moment, you don't have to miss out on India's #1 practical finance & taxation training. Get job-ready from home with <strong>100% Placement Assistance</strong>.
            </p>
        </div>

        <!-- 4 Key Advantages -->
        <div class="ncf-benefits-grid">
            <div class="ncf-benefit-card">
                <div class="ncf-benefit-icon">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <div class="ncf-benefit-text">
                    <h4>100% Practical Training</h4>
                    <p>Hands-on practice on real GST portal, TallyPrime & SAP ERP live projects.</p>
                </div>
            </div>

            <div class="ncf-benefit-card">
                <div class="ncf-benefit-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="ncf-benefit-text">
                    <h4>Live CA & Industry Mentors</h4>
                    <p>Interactive sessions, real-time doubt clearing & flexible weekend batches.</p>
                </div>
            </div>

            <div class="ncf-benefit-card">
                <div class="ncf-benefit-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="ncf-benefit-text">
                    <h4>Guaranteed Placement Support</h4>
                    <p>Dedicated career cell connecting you to 70,000+ verified hiring partners.</p>
                </div>
            </div>

            <div class="ncf-benefit-card">
                <div class="ncf-benefit-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="ncf-benefit-text">
                    <h4>Recognized Certifications</h4>
                    <p>NSDC & ICA accredited credentials with nationwide and global validity.</p>
                </div>
            </div>
        </div>

        <!-- High-Converting CTA Banner Box -->
        <div class="ncf-banner-box">
            <div class="ncf-banner-content">
                <div class="ncf-banner-tag">
                    <i class="fas fa-bolt"></i> ADMISSIONS OPEN • LEARN FROM ANYWHERE IN INDIA
                </div>
                <h4 class="ncf-banner-heading">Explore India's Top Job-Oriented Online Courses</h4>
                <p class="ncf-banner-desc">
                    Master Accounts, GST, Taxation, TallyPrime, and SAP directly through live interactive classes & self-paced modules on our official online learning platform.
                </p>
            </div>
            <div class="ncf-banner-actions">
                <a href="https://www.icacourse.in" target="_blank" rel="noopener noreferrer" class="ncf-btn-primary">
                    <span class="ncf-btn-label">
                        <span class="ncf-btn-headline">Checkout Online Courses</span>
                        <span class="ncf-btn-sub">Visit www.icacourse.in <i class="fas fa-external-link-alt"></i></span>
                    </span>
                    <span class="ncf-btn-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </a>
                <a href="javascript:void(0)" onclick="lead_capture_form_btn('','')" class="ncf-btn-secondary">
                    <i class="fas fa-headset"></i> Request Free Career Counseling
                </a>
            </div>
        </div>

        <!-- Popular Online Courses Preview -->
        <div class="ncf-courses-preview">
            <div class="ncf-courses-header">
                <div>
                    <h5 class="ncf-courses-title">Popular Programs on <a href="https://www.icacourse.in" target="_blank" rel="noopener noreferrer">www.icacourse.in</a></h5>
                    <p class="ncf-courses-subtitle">Industry-vetted curriculums tailored for fast-track career launch</p>
                </div>
                <a href="https://www.icacourse.in/courses" target="_blank" rel="noopener noreferrer" class="ncf-view-all">
                    View All Online Courses <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="row">
                <!-- Course 1 -->
                <div class="col-lg-4 col-md-6 col-12 mb-3">
                    <div class="ncf-course-card">
                        <div class="ncf-card-header">
                            <span class="ncf-card-tag flagship">Flagship • Job Guarantee</span>
                        </div>
                        <h6 class="ncf-card-title">Certified Industrial Accountant (CIA)</h6>
                        <p class="ncf-card-desc">Comprehensive mastery of Financial Accounting, GST, TDS, TallyPrime, ROC & Advanced Excel with 100% Placement Guarantee.</p>
                        <div class="ncf-card-meta">
                            <span><i class="fas fa-video"></i> Live Interactive</span>
                            <span><i class="fas fa-award"></i> Double Certification</span>
                        </div>
                        <div class="ncf-card-footer">
                            <a href="https://www.icacourse.in" target="_blank" rel="noopener noreferrer" class="ncf-card-link">
                                Explore Program <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course 2 -->
                <div class="col-lg-4 col-md-6 col-12 mb-3">
                    <div class="ncf-course-card">
                        <div class="ncf-card-header">
                            <span class="ncf-card-tag demand">High In Demand</span>
                        </div>
                        <h6 class="ncf-card-title">Certified GST Practitioner Course</h6>
                        <p class="ncf-card-desc">End-to-end practical GST training, live return filing (GSTR-1, 3B, 9), E-Way billing & input tax credit computations.</p>
                        <div class="ncf-card-meta">
                            <span><i class="fas fa-desktop"></i> Hands-on Portal</span>
                            <span><i class="fas fa-clock"></i> Weekend Batches</span>
                        </div>
                        <div class="ncf-card-footer">
                            <a href="https://www.icacourse.in" target="_blank" rel="noopener noreferrer" class="ncf-card-link">
                                Explore Program <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course 3 -->
                <div class="col-lg-4 col-md-6 col-12 mb-3">
                    <div class="ncf-course-card">
                        <div class="ncf-card-header">
                            <span class="ncf-card-tag corporate">High Salary Potential</span>
                        </div>
                        <h6 class="ncf-card-title">SAP FICO Power User Course</h6>
                        <p class="ncf-card-desc">Master SAP Financial Accounting & Controlling with real ERP server access, business processes, and corporate case studies.</p>
                        <div class="ncf-card-meta">
                            <span><i class="fas fa-server"></i> Live Server Access</span>
                            <span><i class="fas fa-user-tie"></i> Industry Experts</span>
                        </div>
                        <div class="ncf-card-footer">
                            <a href="https://www.icacourse.in" target="_blank" rel="noopener noreferrer" class="ncf-card-link">
                                Explore Program <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Classroom Fallback / Major Hubs Links -->
        <div class="ncf-hubs-bar">
            <div class="ncf-hubs-label">
                <i class="fas fa-building"></i>
                <span>Prefer classroom training? Check centers in our key state hubs:</span>
            </div>
            <div class="ncf-hubs-list">
                <a href="{{ url('/state/west-bengal') }}" class="ncf-hub-link">West Bengal</a>
                <a href="{{ url('/state/delhi') }}" class="ncf-hub-link">Delhi NCR</a>
                <a href="{{ url('/state/maharashtra') }}" class="ncf-hub-link">Maharashtra</a>
                <a href="{{ url('/state/karnataka') }}" class="ncf-hub-link">Karnataka</a>
                <a href="{{ url('/state/uttar-pradesh') }}" class="ncf-hub-link">Uttar Pradesh</a>
                <a href="/centers/" class="ncf-hub-link ncf-hub-all">View All Centers <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<style>
/* ============================================================
   NO CENTER FOUND SECTION STYLING
   ============================================================ */
.ncf-container {
    background: linear-gradient(180deg, #f8faff 0%, #ffffff 35%, #f4f8fe 100%);
    border: 1.5px solid #dce7f6;
    border-radius: 24px;
    padding: 42px 36px;
    box-shadow: 0 12px 35px -8px rgba(8, 38, 111, 0.08);
    position: relative;
    overflow: hidden;
    margin-top: 10px;
}

.ncf-container::before {
    content: '';
    position: absolute;
    top: -90px;
    right: -90px;
    width: 260px;
    height: 260px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(125, 101, 217, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
    pointer-events: none;
}

.ncf-container::after {
    content: '';
    position: absolute;
    bottom: -80px;
    left: -80px;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(8, 38, 111, 0.08) 0%, rgba(255, 255, 255, 0) 70%);
    pointer-events: none;
}

/* Beacon Visual */
.ncf-beacon {
    position: relative;
    width: 68px;
    height: 68px;
    margin: 0 auto 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.ncf-beacon-pulse {
    position: absolute;
    inset: -6px;
    border-radius: 50%;
    background: rgba(239, 68, 68, 0.18);
    animation: ncfPulse 2s infinite ease-out;
}

@keyframes ncfPulse {
    0% { transform: scale(0.85); opacity: 0.9; }
    70% { transform: scale(1.45); opacity: 0; }
    100% { transform: scale(1.45); opacity: 0; }
}

.ncf-beacon-icon {
    position: relative;
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: linear-gradient(135deg, #08266f 0%, #201b57 100%);
    color: #ffffff;
    font-size: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 18px rgba(8, 38, 111, 0.28);
}

.ncf-beacon-cross {
    position: absolute;
    bottom: -2px;
    right: -2px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #ef4444;
    color: #ffffff;
    font-size: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #ffffff;
}

/* Location Pill */
.ncf-location-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    border-radius: 30px;
    background: #fff1f2;
    border: 1px solid #fecdd3;
    color: #be123c;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 14px;
}

.ncf-pill-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #ef4444;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
}

/* Header Text */
.ncf-title {
    font-size: clamp(22px, 2.6vw, 32px);
    font-weight: 800;
    color: #08266f;
    margin-bottom: 12px;
    line-height: 1.3;
}

.ncf-gradient-text {
    background: linear-gradient(135deg, #08266f 0%, #4f46e5 50%, #2563eb 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
}

.ncf-subtitle {
    max-width: 760px;
    margin: 0 auto 32px;
    color: #4b5563;
    font-size: clamp(14px, 1.4vw, 16px);
    line-height: 1.65;
}

/* 4-Item Benefits Grid */
.ncf-benefits-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 34px;
}

.ncf-benefit-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 16px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
}

.ncf-benefit-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(8, 38, 111, 0.08);
    border-color: #c7d2fe;
}

.ncf-benefit-icon {
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #eef2ff;
    color: #08266f;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.ncf-benefit-text h4 {
    font-size: 14.5px;
    font-weight: 700;
    color: #111827;
    margin: 0 0 4px;
    line-height: 1.3;
}

.ncf-benefit-text p {
    font-size: 12.5px;
    color: #64748b;
    margin: 0;
    line-height: 1.45;
}

/* Banner Box */
.ncf-banner-box {
    background: linear-gradient(135deg, #08266f 0%, #1e1b4b 60%, #0f172a 100%);
    border-radius: 18px;
    padding: 30px 34px;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    box-shadow: 0 14px 35px -5px rgba(8, 38, 111, 0.35);
    margin-bottom: 34px;
    position: relative;
    overflow: hidden;
}

.ncf-banner-box::before {
    content: '';
    position: absolute;
    top: -50px;
    right: 20%;
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.05);
    pointer-events: none;
}

.ncf-banner-content {
    flex: 1 1 auto;
    max-width: 620px;
}

.ncf-banner-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 183, 3, 0.2);
    border: 1px solid rgba(255, 183, 3, 0.5);
    color: #ffc926;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 10px;
}

.ncf-banner-heading {
    font-size: clamp(19px, 2.2vw, 25px);
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 8px;
    line-height: 1.3;
}

.ncf-banner-desc {
    font-size: 14px;
    color: #cbd5e1;
    margin: 0;
    line-height: 1.55;
}

.ncf-banner-actions {
    flex: 0 0 auto;
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-width: 270px;
}

.ncf-btn-primary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 13px 20px;
    background: linear-gradient(135deg, #ffb703 0%, #fb8500 100%);
    border-radius: 12px;
    color: #000829 !important;
    text-decoration: none !important;
    font-weight: 700;
    box-shadow: 0 6px 20px rgba(251, 133, 0, 0.35);
    transition: transform 0.25s ease, box-shadow 0.25s ease, filter 0.25s ease;
}

.ncf-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(251, 133, 0, 0.5);
    filter: brightness(1.04);
    color: #000829 !important;
}

.ncf-btn-label {
    display: flex;
    flex-direction: column;
    text-align: left;
}

.ncf-btn-headline {
    font-size: 15.5px;
    font-weight: 800;
    letter-spacing: -0.2px;
}

.ncf-btn-sub {
    font-size: 11.5px;
    font-weight: 600;
    color: #3b2a00;
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 2px;
}

.ncf-btn-arrow {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: transform 0.25s ease;
}

.ncf-btn-primary:hover .ncf-btn-arrow {
    transform: translateX(4px);
}

.ncf-btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px 16px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 10px;
    color: #ffffff !important;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none !important;
    backdrop-filter: blur(4px);
    transition: background 0.25s ease, border-color 0.25s ease;
}

.ncf-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: #ffffff;
    color: #ffffff !important;
}

/* Popular Courses Grid */
.ncf-courses-preview {
    margin-bottom: 28px;
}

.ncf-courses-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 16px;
    gap: 16px;
    flex-wrap: wrap;
}

.ncf-courses-title {
    font-size: 18px;
    font-weight: 800;
    color: #08266f;
    margin: 0 0 3px;
}

.ncf-courses-title a {
    color: #2563eb;
    text-decoration: underline;
}

.ncf-courses-subtitle {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

.ncf-view-all {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 700;
    color: #08266f;
    text-decoration: none;
    transition: gap 0.2s ease, color 0.2s ease;
}

.ncf-view-all:hover {
    color: #2563eb;
    gap: 9px;
    text-decoration: underline;
}

.ncf-course-card {
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}

.ncf-course-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 24px rgba(8, 38, 111, 0.09);
    border-color: #08266f;
}

.ncf-card-header {
    margin-bottom: 10px;
}

.ncf-card-tag {
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    display: inline-block;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.ncf-card-tag.flagship {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}

.ncf-card-tag.demand {
    background: #f0fdf4;
    color: #15803d;
    border: 1px solid #bbf7d0;
}

.ncf-card-tag.corporate {
    background: #faf5ff;
    color: #7e22ce;
    border: 1px solid #e9d5ff;
}

.ncf-card-title {
    font-size: 16px;
    font-weight: 700;
    color: #08266f;
    margin-bottom: 8px;
    line-height: 1.35;
}

.ncf-card-desc {
    font-size: 12.5px;
    color: #64748b;
    line-height: 1.55;
    margin-bottom: 14px;
    flex-grow: 1;
}

.ncf-card-meta {
    display: flex;
    gap: 12px;
    padding: 10px 0;
    border-top: 1px dashed #e2e8f0;
    border-bottom: 1px dashed #e2e8f0;
    margin-bottom: 14px;
    font-size: 11.5px;
    color: #475569;
    font-weight: 600;
}

.ncf-card-meta span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.ncf-card-meta i {
    color: #08266f;
}

.ncf-card-footer {
    margin-top: auto;
}

.ncf-card-link {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 9px 14px;
    border-radius: 8px;
    background: #f1f5f9;
    color: #08266f;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none !important;
    transition: background 0.25s ease, color 0.25s ease;
}

.ncf-course-card:hover .ncf-card-link {
    background: #08266f;
    color: #ffffff;
}

/* Hubs Bar */
.ncf-hubs-bar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.ncf-hubs-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #334155;
    font-size: 13.5px;
    font-weight: 600;
}

.ncf-hubs-label i {
    color: #08266f;
    font-size: 15px;
}

.ncf-hubs-list {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.ncf-hub-link {
    padding: 5px 12px;
    border-radius: 20px;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none !important;
    transition: all 0.2s ease;
}

.ncf-hub-link:hover {
    background: #08266f;
    border-color: #08266f;
    color: #ffffff;
}

.ncf-hub-link.ncf-hub-all {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: #08266f;
    font-weight: 700;
}

.ncf-hub-link.ncf-hub-all:hover {
    background: #08266f;
    color: #ffffff;
}

/* Responsive Breakpoints */
@media (max-width: 991px) {
    .ncf-benefits-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .ncf-banner-box {
        flex-direction: column;
        align-items: flex-start;
        padding: 24px 20px;
    }

    .ncf-banner-actions {
        width: 100%;
        min-width: 0;
    }

    .ncf-btn-primary {
        width: 100%;
    }
}

@media (max-width: 640px) {
    .ncf-container {
        padding: 28px 16px;
        border-radius: 18px;
    }

    .ncf-benefits-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .ncf-hubs-bar {
        flex-direction: column;
        align-items: flex-start;
    }

    .ncf-hubs-list {
        width: 100%;
    }
}
</style>
