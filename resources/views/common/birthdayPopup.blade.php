<!-- ========================================================
     ICA 28TH BIRTHDAY CELEBRATION MODAL (3D STYLE)
     Appears once on first website load (via localStorage)
     Container: #lead-generation-form
     ======================================================== -->

<div class="modal fade" id="lead-generation-form" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content bday-3d-modal-content">
            <!-- Confetti Canvas -->
            <canvas id="bday-confetti-canvas"></canvas>

            <!-- Close Button -->
            <button type="button" class="bday-close-btn" data-dismiss="modal" aria-label="Close" title="Close Celebration">
                <span>&times;</span>
            </button>

            <!-- 2-Column Celebration Card -->
            <div class="bday-modal-layout">
                
                <!-- LEFT COLUMN: 3D Celebration Visual & Milestones -->
                <div class="bday-visual-panel">
                    <!-- Background ambient glow lights -->
                    <div class="bday-glow-circle bday-glow-1"></div>
                    <div class="bday-glow-circle bday-glow-2"></div>
                    <div class="bday-sparkles-layer">
                        <span class="sparkle s1">✦</span>
                        <span class="sparkle s2">★</span>
                        <span class="sparkle s3">✦</span>
                        <span class="sparkle s4">★</span>
                        <span class="sparkle s5">✨</span>
                    </div>

                    <!-- Top Branding & Anniversary Pill -->
                    <div class="bday-brand-row">
                        <img src="{{ url('assets/images/logo.png') }}" onerror="this.onerror=null;this.src='{{ url('assets/img/logo/p-logo.jpg') }}'" alt="ICA Edu Skills" class="bday-logo">
                        <div class="bday-crown-pill">
                            <span class="crown-icon">👑</span> IT'S OUR BIRTHDAY!
                        </div>
                    </div>

                    <!-- 3D Centerpiece Showcase -->
                    <div class="bday-3d-scene">
                        <!-- Floating 3D Balloon Left (Gold) -->
                        <div class="bday-balloon balloon-gold">
                            <div class="balloon-sphere">
                                <div class="balloon-highlight"></div>
                            </div>
                            <div class="balloon-knot"></div>
                            <div class="balloon-string"></div>
                        </div>

                        <!-- 3D Big "28" Numerals with Golden Metallic Depth -->
                        <div class="bday-3d-number-wrapper">
                            <div class="bday-3d-number">
                                <span class="num-char">28</span>
                            </div>
                            <div class="bday-number-ribbon">
                                <span>YEARS OF BUILDING CAREERS</span>
                            </div>
                        </div>

                        <!-- Floating 3D Balloon Right (Celebration Blue) -->
                        <div class="bday-balloon balloon-blue">
                            <div class="balloon-sphere">
                                <div class="balloon-highlight"></div>
                            </div>
                            <div class="balloon-knot"></div>
                            <div class="balloon-string"></div>
                        </div>
                    </div>

                    <!-- 3D Floating Gift Box & Cake Iconography -->
                    <div class="bday-gift-section">
                        <div class="bday-3d-gift-box">
                            <div class="gift-lid">
                                <div class="gift-bow"></div>
                            </div>
                            <div class="gift-body">
                                <div class="gift-ribbon-v"></div>
                                <div class="gift-ribbon-h"></div>
                            </div>
                        </div>
                        <div class="bday-anniversary-title">
                            <h3>Happy 28<sup>th</sup> Birthday, ICA!</h3>
                            <p>28 years of trust from students, parents and employers.</p>
                        </div>
                    </div>

                    <!-- 3D Trust Badges Grid -->
                    <div class="bday-trust-grid">
                        <div class="bday-trust-pill">
                            <i class="fas fa-graduation-cap"></i>
                            <div>
                                <strong>600K+</strong>
                                <span>Satisfied Students</span>
                            </div>
                        </div>
                        <div class="bday-trust-pill">
                            <i class="fas fa-briefcase"></i>
                            <div>
                                <strong>100%</strong>
                                <span>Job Guarantee <sup><a href="https://www.icajobguarantee.com/job-guarantee-courses" target="_blank">(T&C)</a></sup></span>
                            </div>
                        </div>
                        <div class="bday-trust-pill">
                            <i class="fas fa-building"></i>
                            <div>
                                <strong>70K+</strong>
                                <span>Registered Employers</span>
                            </div>
                        </div>
                        <div class="bday-trust-pill">
                            <i class="fas fa-star"></i>
                            <div>
                                <strong>NSDC Partner</strong>
                                <span>Govt. Of India Certified</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Celebration Offer & Lead Form -->
                <div class="bday-form-panel">
                    <div class="bday-offer-header">
                        <div class="bday-special-tag">
                            FOUNDATION DAY SPECIAL · ENDS 30<sup>th</sup> NOV
                        </div>
                        <h2><span class="highlight-gold">Our Birthday. Your Gift.</span></h2>
                        <p class="bday-tagline">Get up to 28% Birthday Scholarship on our Job Guarantee courses: CIA, CIA+ and CIA Express. Book a free career counselling session and claim it before 30<sup>th</sup> November, 2026.</p>
                    </div>

                    <!-- Offer Highlights Pill -->
                    <div class="bday-perks-strip">
                        <div class="bday-perk-chip">
                            <i class="fas fa-gift"></i> Upto 28% Off
                        </div>
                        <div class="bday-perk-chip">
                            <i class="fas fa-certificate"></i> 4 Certifications
                        </div>
                        <div class="bday-perk-chip">
                            <i class="fas fa-user-circle"></i> Free Career Counselling
                        </div>
                    </div>

                    <!-- Lead Capture Form -->
                    <div class="bday-form-container">
                        <form id="classroom_popup_lead_capture_form" class="contact_form lead_form" action="{{ url('capture-lead') }}" method="POST">
                            <div class="form_process">
                                <div class="lead_steps step1 active"> 
                                    @include('common.leadCaptureFormField')
                                    <div class="form-group disclaimer text-left">
                                        <p style="margin:0">
                                            <input style="margin-left: 0;width: auto;vertical-align: middle;height: auto;" type="checkbox" class="" checked=""> 
                                            <span>I consent to receive communications from ICA via <i class="fab fa-whatsapp" style="color: #25D366; font-size: 13px;"></i> WhatsApp, RCS, Email, and SMS.</span>
                                        </p>
                                        <p>
                                            <input style="margin-left: 0;width: auto;vertical-align: middle;height: auto;" type="checkbox" class="" checked=""> 
                                            <span>I agree to <a href="/privacy-policy" target="_blank">Privacy Policy</a> &amp; overriding DNC/NDNC request for Call/SMS.</span>
                                        </p>
                                    </div>
                                </div>
                                @include('common.leadCaptureFormOtpField')                           
                            </div>
                            <div class="form_success" style="display:none">
                                <div class="form-success-content">
                                    <span class="success-icon"><i class="fas fa-check"></i></span>
                                    <h4>Thank You! Application Submitted</h4>
                                    <p>Our senior career expert will call you shortly to assist you.</p>
                                </div>
                            </div>
                            <div class="lead-trust-footer">
                                <div class="trust-item"><i class="fas fa-shield-alt"></i> 100% Privacy Protected</div>
                                <div class="trust-item"><i class="fas fa-bolt"></i> Instant Callback</div>
                                <div class="trust-item"><i class="fas fa-award"></i> ISO 9001:2015</div>
                            </div>
                        </form>  

                        <!-- Success Celebratory State -->
                        <div class="bday-success-view" id="bday-success-view" style="display:none;">
                            <div class="success-3d-trophy">🏆</div>
                            <h3>🎉 Happy 28th Birthday Celebration!</h3>
                            <h4>Your Scholarship Voucher Has Been Reserved!</h4>
                            <p>Our senior career counselor will call you within 15 minutes with your exclusive 28th Birthday scholarship certificate.</p>
                            <div class="bday-voucher-card">
                                <span class="voucher-tag">PROMO CODE</span>
                                <div class="voucher-code">ICA28YEARS</div>
                                <span class="voucher-sub">Up to 28% Fee Waiver Applied</span>
                            </div>
                            <button type="button" class="bday-continue-btn" data-dismiss="modal">
                                Continue Exploring ICA Courses <i class="fas fa-check"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Footer trust & instant chat -->
                    <div class="bday-form-footer">
                        <div class="bday-safety-notice">
                            <span><i class="fas fa-lock"></i> 100% Privacy</span>
                            <span>•</span>
                            <span><i class="fas fa-bolt"></i> Instant Counseling</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
/* ========================================================
   ICA 28TH BIRTHDAY MODAL - 3D CELEBRATION STYLES
   Scoped specifically to #lead-generation-form
   ======================================================== */

#lead-generation-form {
    background-color: rgba(4, 10, 24, 0.85) !important;
    backdrop-filter: blur(10px) !important;
    -webkit-backdrop-filter: blur(10px) !important;
    z-index: 99999 !important;
    padding: 10px !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
}

#lead-generation-form * {
    box-sizing: border-box !important;
}

/* Fix FontAwesome icons inside birthday popup */
#lead-generation-form i.fa,
#lead-generation-form i.fas,
#lead-generation-form i.far {
    font-family: 'Font Awesome 5 Free' !important;
    font-weight: 900 !important;
    font-style: normal !important;
    display: inline-block !important;
    line-height: 1 !important;
}

#lead-generation-form i.fab {
    font-family: 'Font Awesome 5 Brands' !important;
    font-weight: 400 !important;
    font-style: normal !important;
    display: inline-block !important;
    line-height: 1 !important;
}

#lead-generation-form .modal-dialog {
    max-width: 960px !important;
    width: 96% !important;
    margin: 1.5rem auto !important;
    perspective: 1200px !important;
}

#lead-generation-form .modal-content.bday-3d-modal-content {
    position: relative !important;
    border: 1px solid rgba(255, 215, 0, 0.35) !important;
    border-radius: 26px !important;
    background: #ffffff !important;
    box-shadow: 
        0 25px 60px -10px rgba(0, 0, 0, 0.7),
        0 0 50px rgba(255, 193, 7, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.3) !important;
    overflow: hidden !important;
    transform-style: preserve-3d !important;
    animation: bdayModal3DIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards !important;
}

@keyframes bdayModal3DIn {
    0% {
        opacity: 0;
        transform: rotateX(12deg) translateY(40px) scale(0.92);
    }
    100% {
        opacity: 1;
        transform: rotateX(0deg) translateY(0) scale(1);
    }
}

/* Confetti Canvas */
#bday-confetti-canvas {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    pointer-events: none !important;
    z-index: 10 !important;
}

/* 3D Circular Close Button */
#lead-generation-form .bday-close-btn {
    position: absolute !important;
    top: 14px !important;
    right: 14px !important;
    width: 38px !important;
    height: 38px !important;
    background: #ffffff !important;
    color: #0c2340 !important;
    border: 1px solid rgba(0, 0, 0, 0.1) !important;
    border-radius: 50% !important;
    font-size: 24px !important;
    line-height: 1 !important;
    cursor: pointer !important;
    z-index: 20 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2) !important;
    transition: all 0.25s ease !important;
    padding: 0 !important;
}

#lead-generation-form .bday-close-btn:hover {
    background: #ff3366 !important;
    color: #ffffff !important;
    transform: rotate(90deg) scale(1.1) !important;
    box-shadow: 0 6px 18px rgba(255, 51, 102, 0.4) !important;
}

/* 2-Column Layout */
.bday-modal-layout {
    display: flex !important;
    flex-direction: row !important;
    min-height: 580px !important;
    width: 100% !important;
}

/* ========================================================
   LEFT COLUMN - 3D CELEBRATION SHOWCASE
   ======================================================== */
.bday-visual-panel {
    flex: 0 0 46% !important;
    max-width: 46% !important;
    background: radial-gradient(circle at 50% 15%, #183d7a 0%, #0c224a 45%, #051024 100%) !important;
    padding: 30px 24px 26px !important;
    color: #ffffff !important;
    position: relative !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    overflow: hidden !important;
    border-right: 1px solid rgba(255, 215, 0, 0.2) !important;
}

/* Ambient glow lights */
.bday-glow-circle {
    position: absolute !important;
    border-radius: 50% !important;
    filter: blur(50px) !important;
    pointer-events: none !important;
    opacity: 0.6 !important;
}

.bday-glow-1 {
    width: 180px !important;
    height: 180px !important;
    background: rgba(255, 193, 7, 0.35) !important;
    top: 20% !important;
    left: 10% !important;
    animation: bdayGlowPulse 4s infinite alternate ease-in-out !important;
}

.bday-glow-2 {
    width: 160px !important;
    height: 160px !important;
    background: rgba(0, 168, 255, 0.3) !important;
    bottom: 10% !important;
    right: 5% !important;
    animation: bdayGlowPulse 5s infinite alternate-reverse ease-in-out !important;
}

@keyframes bdayGlowPulse {
    0% { transform: scale(0.9); opacity: 0.4; }
    100% { transform: scale(1.2); opacity: 0.75; }
}

/* Twinkling sparkles */
.bday-sparkles-layer {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    pointer-events: none !important;
}

.bday-sparkles-layer .sparkle {
    position: absolute !important;
    color: #ffd700 !important;
    animation: bdayTwinkle 2.5s infinite ease-in-out !important;
    text-shadow: 0 0 8px #ffd700 !important;
}

.sparkle.s1 { top: 12%; left: 82%; font-size: 18px !important; animation-delay: 0.2s !important; }
.sparkle.s2 { top: 40%; left: 8%; font-size: 14px !important; animation-delay: 0.7s !important; }
.sparkle.s3 { top: 72%; left: 86%; font-size: 16px !important; animation-delay: 1.2s !important; }
.sparkle.s4 { top: 22%; left: 16%; font-size: 12px !important; animation-delay: 1.8s !important; }
.sparkle.s5 { top: 60%; left: 22%; font-size: 20px !important; animation-delay: 0.5s !important; }

@keyframes bdayTwinkle {
    0%, 100% { opacity: 0.2; transform: scale(0.7) rotate(0deg); }
    50% { opacity: 1; transform: scale(1.3) rotate(45deg); }
}

/* Brand Row */
.bday-brand-row {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    position: relative !important;
    z-index: 2 !important;
}

.bday-logo {
    height: 46px !important;
    max-width: 143px !important;
    object-fit: contain !important;
    background-color: #fff;
    border-radius: 5px;
    padding: 5px;
}

.bday-crown-pill {
    background: linear-gradient(135deg, rgba(255, 215, 0, 0.25), rgba(255, 140, 0, 0.2)) !important;
    border: 1px solid rgba(255, 215, 0, 0.6) !important;
    color: #ffd700 !important;
    padding: 4px 12px !important;
    border-radius: 20px !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    box-shadow: 0 0 12px rgba(255, 215, 0, 0.2) !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
}

/* 3D Centerpiece Scene */
.bday-3d-scene {
    position: relative !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 18px 0 10px !important;
    z-index: 2 !important;
}

/* 3D Big "28" Typography */
.bday-3d-number-wrapper {
    position: relative !important;
    text-align: center !important;
    transform: perspective(600px) rotateY(-3deg) rotateX(4deg) !important;
    animation: bday3DFloat 3.6s infinite ease-in-out !important;
}

@keyframes bday3DFloat {
    0%, 100% {
        transform: perspective(600px) translateY(0) rotateY(-3deg) rotateX(4deg);
    }
    50% {
        transform: perspective(600px) translateY(-10px) rotateY(3deg) rotateX(-2deg);
    }
}

.bday-3d-number {
    font-size: 92px !important;
    font-weight: 900 !important;
    line-height: 0.9 !important;
    letter-spacing: -2px !important;
    display: inline-flex !important;
    justify-content: center !important;
    background: linear-gradient(135deg, #ffffff 0%, #fff2a3 25%, #ffd700 50%, #ff9900 80%, #d47b00 100%) !important;
    -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
    filter: drop-shadow(0 4px 0 #b36b00) 
            drop-shadow(0 8px 0 #8c4a00) 
            drop-shadow(0 14px 20px rgba(0, 0, 0, 0.6)) !important;
    position: relative !important;
}

.bday-number-ribbon {
    background: linear-gradient(90deg, #ff416c, #ff4b2b) !important;
    color: #ffffff !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    letter-spacing: 1.2px !important;
    padding: 4px 16px !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 12px rgba(255, 65, 108, 0.5), 0 2px 0 #b31238 !important;
    display: inline-block !important;
    margin-top: 6px !important;
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
}

/* 3D Shiny Sphere Balloons */
.bday-balloon {
    position: absolute !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    z-index: 1 !important;
}

.balloon-sphere {
    width: 44px !important;
    height: 52px !important;
    border-radius: 50% 50% 50% 50% / 40% 40% 60% 60% !important;
    position: relative !important;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.35) !important;
}

.balloon-highlight {
    position: absolute !important;
    top: 8px !important;
    left: 9px !important;
    width: 10px !important;
    height: 14px !important;
    border-radius: 50% !important;
    background: rgba(255, 255, 255, 0.75) !important;
    transform: rotate(-25deg) !important;
    filter: blur(0.5px) !important;
}

.balloon-knot {
    width: 0 !important;
    height: 0 !important;
    border-left: 4px solid transparent !important;
    border-right: 4px solid transparent !important;
    margin-top: -1px !important;
}

.balloon-string {
    width: 1px !important;
    height: 38px !important;
    background: rgba(255, 255, 255, 0.4) !important;
    border-radius: 1px !important;
    transform-origin: top center !important;
    animation: balloonSway 3s infinite ease-in-out !important;
}

/* Gold Balloon (Left) */
.balloon-gold {
    left: 2px !important;
    top: 8px !important;
    animation: balloonFloatLeft 4s infinite ease-in-out !important;
}

.balloon-gold .balloon-sphere {
    background: radial-gradient(circle at 35% 30%, #fff7b2 0%, #ffd700 35%, #e6a100 70%, #8c5200 100%) !important;
}

.balloon-gold .balloon-knot {
    border-bottom: 6px solid #b36b00 !important;
}

/* Blue Balloon (Right) */
.balloon-blue {
    right: 2px !important;
    top: 14px !important;
    animation: balloonFloatRight 4.5s infinite ease-in-out 0.5s !important;
}

.balloon-blue .balloon-sphere {
    background: radial-gradient(circle at 35% 30%, #b3e5fc 0%, #00b0ff 35%, #0077c2 70%, #002f6c 100%) !important;
}

.balloon-blue .balloon-knot {
    border-bottom: 6px solid #004ba0 !important;
}

@keyframes balloonFloatLeft {
    0%, 100% { transform: translateY(0) rotate(-4deg); }
    50% { transform: translateY(-12px) rotate(2deg); }
}

@keyframes balloonFloatRight {
    0%, 100% { transform: translateY(0) rotate(4deg); }
    50% { transform: translateY(-14px) rotate(-3deg); }
}

@keyframes balloonSway {
    0%, 100% { transform: rotate(-3deg); }
    50% { transform: rotate(3deg); }
}

/* 3D Gift Box Section */
.bday-gift-section {
    display: flex !important;
    align-items: center !important;
    gap: 14px !important;
    background: rgba(255, 255, 255, 0.08) !important;
    backdrop-filter: blur(8px) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    border-radius: 16px !important;
    padding: 12px 16px !important;
    position: relative !important;
    z-index: 2 !important;
    margin: 4px 0 14px !important;
}

.bday-3d-gift-box {
    width: 44px !important;
    height: 44px !important;
    flex-shrink: 0 !important;
    position: relative !important;
}

.gift-lid {
    width: 44px !important;
    height: 12px !important;
    background: linear-gradient(135deg, #ff3366, #ff0033) !important;
    border-radius: 4px !important;
    position: relative !important;
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.3) !important;
}

.gift-bow {
    position: absolute !important;
    top: -9px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    width: 16px !important;
    height: 10px !important;
    border: 3px solid #ffd700 !important;
    border-radius: 50% 50% 0 0 !important;
    box-shadow: 0 0 8px rgba(255, 215, 0, 0.6) !important;
}

.gift-body {
    width: 38px !important;
    height: 30px !important;
    background: linear-gradient(135deg, #cc0033, #8a0022) !important;
    margin: 0 auto !important;
    border-radius: 0 0 4px 4px !important;
    position: relative !important;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4) !important;
}

.gift-ribbon-v {
    position: absolute !important;
    top: 0 !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    width: 7px !important;
    height: 100% !important;
    background: linear-gradient(to right, #ffd700, #ffb300) !important;
}

.gift-ribbon-h {
    position: absolute !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    width: 100% !important;
    height: 6px !important;
    background: linear-gradient(to bottom, #ffd700, #ffb300) !important;
}

.bday-anniversary-title h3 {
    margin: 0 0 2px !important;
    font-size: 15px !important;
    font-weight: 800 !important;
    color: #ffffff !important;
    line-height: 1.2 !important;
}

.bday-anniversary-title p {
    margin: 0 !important;
    font-size: 11px !important;
    color: rgba(255, 255, 255, 0.8) !important;
    line-height: 1.3 !important;
}

/* Trust Badges Grid */
.bday-trust-grid {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 8px !important;
    position: relative !important;
    z-index: 2 !important;
}

.bday-trust-pill {
    background: rgba(255, 255, 255, 0.07) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    border-radius: 10px !important;
    padding: 8px 10px !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.bday-trust-pill i {
    font-size: 15px !important;
    color: #ffd700 !important;
    width: 18px !important;
    text-align: center !important;
}

.bday-trust-pill strong {
    display: block !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #ffffff !important;
    line-height: 1.1 !important;
}

.bday-trust-pill span {
    font-size: 10px !important;
    color: rgba(255, 255, 255, 0.7) !important;
}


/* ========================================================
   RIGHT COLUMN - OFFER & CLAIM FORM
   ======================================================== */
.bday-form-panel {
    flex: 0 0 54% !important;
    max-width: 54% !important;
    background: #ffffff !important;
    padding: 30px 28px 24px !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    position: relative !important;
}

.bday-special-tag {
    display: inline-block;
    align-items: center !important;
    gap: 6px !important;
    background: #fff8e1 !important;
    border: 1px solid #ffe082 !important;
    color: #f57c00 !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    letter-spacing: 0.8px !important;
    padding: 3px 10px !important;
    border-radius: 20px !important;
    margin-bottom: 6px !important;
}

.bday-offer-header h2 {
    font-size: 22px !important;
    font-weight: 900 !important;
    color: #0c2340 !important;
    margin: 0 0 6px !important;
    line-height: 1.25 !important;
}

.bday-offer-header h2 .highlight-gold {
    color: #ff6f00 !important;
    background: linear-gradient(135deg, #ff8f00, #ff5722) !important;
    -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
}

.bday-tagline {
    font-size: 12px !important;
    color: #556270 !important;
    margin: 0 0 10px !important;
    line-height: 1.4 !important;
}

/* Perks Strip */
.bday-perks-strip {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 6px !important;
    margin-bottom: 14px !important;
}

.bday-perk-chip {
    background: #f0f7ff !important;
    border: 1px solid #d0e4ff !important;
    color: #0d47a1 !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    padding: 4px 9px !important;
    border-radius: 8px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
}

.bday-perk-chip i {
    color: #1976d2 !important;
}

/* Form Styles */
.bday-form-container {
    flex-grow: 1 !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: center !important;
}

.bday-form-group {
    margin-bottom: 10px !important;
}

.bday-form-group label {
    display: block !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    color: #2c3e50 !important;
    margin-bottom: 3px !important;
}

.bday-form-group label i {
    color: #ff6f00 !important;
    margin-right: 3px !important;
}

.bday-input-wrap {
    position: relative !important;
}

.bday-input {
    width: 100% !important;
    height: 40px !important;
    background: #f8fafc !important;
    border: 1.5px solid #dce2e8 !important;
    border-radius: 8px !important;
    padding: 8px 12px !important;
    font-size: 13px !important;
    color: #1a2530 !important;
    outline: none !important;
    transition: all 0.2s ease !important;
}

.bday-input:focus {
    background: #ffffff !important;
    border-color: #ff9800 !important;
    box-shadow: 0 0 0 3px rgba(255, 152, 0, 0.15) !important;
}

.phone-wrap {
    display: flex !important;
}

.country-badge {
    background: #e9ecef !important;
    border: 1.5px solid #dce2e8 !important;
    border-right: none !important;
    border-radius: 8px 0 0 8px !important;
    padding: 0 10px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #495057 !important;
    display: flex !important;
    align-items: center !important;
}

.phone-wrap .bday-input {
    border-radius: 0 8px 8px 0 !important;
}

.bday-form-row {
    display: flex !important;
    gap: 8px !important;
}

.flex-1 {
    flex: 1 !important;
}

/* Custom Consent Checkbox */
.bday-consent-line {
    margin: 4px 0 12px !important;
}

.custom-checkbox-label {
    display: flex !important;
    align-items: flex-start !important;
    cursor: pointer !important;
    user-select: none !important;
    margin: 0 !important;
}

.custom-checkbox-label input {
    margin: 2px 6px 0 0 !important;
    cursor: pointer !important;
}

.consent-text {
    font-size: 10px !important;
    color: #64748b !important;
    line-height: 1.3 !important;
}

/* 3D Celebration Submit Button */
.bday-submit-wrap {
    margin-top: 4px !important;
}

.bday-3d-btn {
    width: 100% !important;
    height: 48px !important;
    border: none !important;
    border-radius: 12px !important;
    background: linear-gradient(135deg, #ffb300 0%, #ff8f00 45%, #ff5722 100%) !important;
    color: #ffffff !important;
    font-size: 14px !important;
    font-weight: 800 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    cursor: pointer !important;
    position: relative !important;
    overflow: hidden !important;
    box-shadow: 
        0 5px 0 #b35900,
        0 10px 20px rgba(255, 111, 0, 0.4) !important;
    transition: all 0.15s ease !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.bday-3d-btn:hover {
    transform: translateY(2px) !important;
    box-shadow: 
        0 3px 0 #b35900,
        0 6px 14px rgba(255, 111, 0, 0.45) !important;
}

.bday-3d-btn:active {
    transform: translateY(5px) !important;
    box-shadow: 
        0 0 0 #b35900,
        0 3px 6px rgba(255, 111, 0, 0.3) !important;
}

.btn-shine {
    position: absolute !important;
    top: 0 !important;
    left: -100% !important;
    width: 60% !important;
    height: 100% !important;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent) !important;
    transform: skewX(-25deg) !important;
    animation: bdayBtnShine 3.5s infinite !important;
}

@keyframes bdayBtnShine {
    0% { left: -100%; }
    30%, 100% { left: 140%; }
}

.bday-3d-btn i {
    margin-left: 6px !important;
    transition: transform 0.2s ease !important;
}

.bday-3d-btn:hover i {
    transform: translateX(4px) !important;
}

.bday-error-msg {
    color: #d32f2f !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    margin-top: 6px !important;
    text-align: center !important;
}

/* Success Celebratory View */
.bday-success-view {
    text-align: center !important;
    padding: 16px 8px !important;
    animation: bdayFadeIn 0.4s ease !important;
}

.success-3d-trophy {
    font-size: 54px !important;
    margin-bottom: 8px !important;
    filter: drop-shadow(0 8px 16px rgba(255, 193, 7, 0.5)) !important;
    animation: bdayBounce 1s infinite alternate ease-in-out !important;
}

@keyframes bdayBounce {
    0% { transform: translateY(0); }
    100% { transform: translateY(-8px); }
}

.bday-success-view h3 {
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #0c2340 !important;
    margin: 0 0 4px !important;
}

.bday-success-view h4 {
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #2e7d32 !important;
    margin: 0 0 8px !important;
}

.bday-success-view p {
    font-size: 12px !important;
    color: #556270 !important;
    line-height: 1.4 !important;
    margin-bottom: 12px !important;
}

.bday-voucher-card {
    background: #fff8e1 !important;
    border: 2px dashed #ffb300 !important;
    border-radius: 12px !important;
    padding: 10px !important;
    margin: 0 auto 14px !important;
    max-width: 260px !important;
}

.voucher-tag {
    font-size: 9px !important;
    font-weight: 800 !important;
    color: #f57c00 !important;
    letter-spacing: 1px !important;
    display: block !important;
}

.voucher-code {
    font-size: 20px !important;
    font-weight: 900 !important;
    color: #d84315 !important;
    letter-spacing: 2px !important;
    margin: 2px 0 !important;
}

.voucher-sub {
    font-size: 10px !important;
    color: #795548 !important;
    font-weight: 600 !important;
}

.bday-continue-btn {
    background: #0c2340 !important;
    color: #ffffff !important;
    border: none !important;
    padding: 10px 20px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    border-radius: 8px !important;
    cursor: pointer !important;
    transition: background 0.2s ease !important;
}

.bday-continue-btn:hover {
    background: #1976d2 !important;
}

/* Footer Safety & WhatsApp */
.bday-form-footer {
    border-top: 1px solid #edf2f7 !important;
    padding-top: 10px !important;
    margin-top: 10px !important;
}

.bday-safety-notice {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    font-size: 10px !important;
    color: #8c9ba5 !important;
    font-weight: 600 !important;
    margin-bottom: 6px !important;
}

.bday-safety-notice i {
    color: #4caf50 !important;
}

.bday-wa-action {
    text-align: center !important;
}

.bday-wa-link {
    font-size: 11px !important;
    color: #25d366 !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 4px !important;
    transition: opacity 0.2s ease !important;
}

.bday-wa-link:hover {
    opacity: 0.8 !important;
    text-decoration: underline !important;
}

/* ========================================================
   RESPONSIVE DESIGN (TABLETS & MOBILE)
   ======================================================== */
@media (max-width: 820px) {
    .bday-modal-layout {
        flex-direction: column !important;
    }

    .bday-visual-panel {
        flex: 0 0 auto !important;
        max-width: 100% !important;
        padding: 24px 20px 18px !important;
        border-right: none !important;
        border-bottom: 1px solid rgba(255, 215, 0, 0.25) !important;
    }

    .bday-3d-number {
        font-size: 64px !important;
    }

    .bday-form-panel {
        flex: 0 0 auto !important;
        max-width: 100% !important;
        padding: 20px 18px !important;
    }

    .bday-trust-grid {
        display: none !important;
    }
}
</style>

<script>
(function() {
    // ========================================================
    // POPUP PAUSE SWITCH:
    // Set to true to pause popup (will not show automatically).
    // Set to false to unpause when ready to go live.
    // ========================================================
    var IS_POPUP_PAUSED = false;

    // Unique key so it only shows ONCE on first website load
    var STORAGE_KEY = 'ica_28th_birthday_popup_seen_v1';

    // Confetti Engine
    function launchBdayConfetti() {
        var canvas = document.getElementById('bday-confetti-canvas');
        if (!canvas) return;
        var ctx = canvas.getContext('2d');
        var parent = canvas.parentElement;
        canvas.width = parent.clientWidth || 900;
        canvas.height = parent.clientHeight || 600;

        var colors = ['#FFD700', '#FFA000', '#FF3366', '#00E5FF', '#76FF03', '#FFFFFF', '#FF6D00'];
        var particles = [];
        var count = 65;

        for (var i = 0; i < count; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * (canvas.height * 0.3) - 10,
                w: Math.random() * 8 + 4,
                h: Math.random() * 10 + 6,
                color: colors[Math.floor(Math.random() * colors.length)],
                vx: (Math.random() - 0.5) * 3,
                vy: Math.random() * 2.5 + 1.8,
                rot: Math.random() * 360,
                vrot: (Math.random() - 0.5) * 8,
                opacity: 1
            });
        }

        var animId;
        var startTime = Date.now();

        function render() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            var elapsed = Date.now() - startTime;
            var isDone = elapsed > 5500;

            for (var j = 0; j < particles.length; j++) {
                var p = particles[j];
                p.x += p.vx;
                p.y += p.vy;
                p.rot += p.vrot;
                if (elapsed > 4000) {
                    p.opacity = Math.max(0, p.opacity - 0.015);
                }

                ctx.save();
                ctx.translate(p.x, p.y);
                ctx.rotate((p.rot * Math.PI) / 180);
                ctx.globalAlpha = p.opacity;
                ctx.fillStyle = p.color;
                ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
                ctx.restore();
            }

            if (!isDone) {
                animId = requestAnimationFrame(render);
            } else {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                cancelAnimationFrame(animId);
            }
        }
        render();
    }

    // Helper to safely display modal
    function triggerBirthdayModal() {
        if (window.jQuery && jQuery.fn && jQuery.fn.modal) {
            var $modal = jQuery('#lead-generation-form');
            if ($modal.length && !$modal.hasClass('show')) {
                $modal.modal({
                    backdrop: 'static',
                    keyboard: true,
                    show: true
                });
                setTimeout(launchBdayConfetti, 400);
            }
        }
    }

    // Manual test trigger (still allows manual inspection if needed)
    window.showBirthdayPopup = function(force) {
        if (force) {
            try { localStorage.removeItem(STORAGE_KEY); } catch(e) {}
        }
        triggerBirthdayModal();
    };

    // First Website Load Detection
    function checkAndShowOnFirstLoad() {
        // PAUSED: Skip auto-showing on page load
        if (IS_POPUP_PAUSED) {
            return;
        }

        var urlParams = new URLSearchParams(window.location.search);
        var forceByUrl = urlParams.get('birthday') === '1' || window.location.hash === '#birthday-popup';

        var alreadySeen = false;
        try {
            alreadySeen = localStorage.getItem(STORAGE_KEY);
        } catch(e) {
            alreadySeen = false;
        }

        // Show only one time on first load, or if force query flag is present
        if (!alreadySeen || forceByUrl) {
            try {
                localStorage.setItem(STORAGE_KEY, 'true');
            } catch(e) {}

            setTimeout(function() {
                triggerBirthdayModal();
            }, 1200);
        }
    }

    // Bootstrap modal dismiss handlers
    if (window.jQuery) {
        jQuery(document).on('click', '#lead-generation-form .bday-close-btn, #lead-generation-form [data-dismiss="modal"]', function(e) {
            e.preventDefault();
            jQuery('#lead-generation-form').modal('hide');
        });
    }

    // Wait until DOM and jQuery are fully initialized
    if (!IS_POPUP_PAUSED) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                var timer = setInterval(function() {
                    if (window.jQuery && jQuery.fn && jQuery.fn.modal) {
                        clearInterval(timer);
                        checkAndShowOnFirstLoad();
                    }
                }, 200);
            });
        } else {
            var timer = setInterval(function() {
                if (window.jQuery && jQuery.fn && jQuery.fn.modal) {
                    clearInterval(timer);
                    checkAndShowOnFirstLoad();
                }
            }, 200);
        }
    }

    // Form Submission Handler
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('birthday_lead_capture_form');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            var nameInput = form.querySelector('input[name="name"]');
            var mobileInput = form.querySelector('input[name="mobile"]');
            var emailInput = form.querySelector('input[name="email"]');
            var errorBox = document.getElementById('bday-form-error');
            var submitBtn = document.getElementById('bday-submit-btn');

            if (errorBox) {
                errorBox.style.display = 'none';
                errorBox.textContent = '';
            }

            var name = nameInput ? nameInput.value.trim() : '';
            var mobile = mobileInput ? mobileInput.value.trim() : '';
            var email = emailInput ? emailInput.value.trim() : '';

            // Validation
            if (!name) {
                showError('Please enter your full name');
                return;
            }
            if (!mobile || !/^[6-9]\d{9}$/.test(mobile)) {
                showError('Please enter a valid 10-digit mobile number');
                return;
            }
            if (!email || !/\S+@\S+\.\S+/.test(email)) {
                showError('Please enter a valid email address');
                return;
            }

            function showError(msg) {
                if (errorBox) {
                    errorBox.textContent = msg;
                    errorBox.style.display = 'block';
                } else {
                    alert(msg);
                }
            }

            // UI state
            if (submitBtn) {
                submitBtn.disabled = true;
                var txt = submitBtn.querySelector('.btn-text');
                var ldr = submitBtn.querySelector('.btn-loader');
                if (txt) txt.style.display = 'none';
                if (ldr) ldr.style.display = 'inline-block';
            }

            // Push to dataLayer for analytics tracking
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({
                event: 'lead_form_submit',
                form_name: '28th_birthday_popup',
                name: name,
                phone_number: mobile,
                email: email
            });

            // Send AJAX lead capture request
            if (window.jQuery) {
                jQuery.ajax({
                    url: form.getAttribute('action') || '/capture-lead',
                    type: 'POST',
                    data: jQuery(form).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        displaySuccess();
                    },
                    error: function() {
                        displaySuccess();
                    }
                });
            } else {
                displaySuccess();
            }

            function displaySuccess() {
                form.style.display = 'none';
                var successView = document.getElementById('bday-success-view');
                if (successView) {
                    successView.style.display = 'block';
                    launchBdayConfetti();
                }
            }
        });
    });
})();
</script>