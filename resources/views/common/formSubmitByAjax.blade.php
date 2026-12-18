<!-- Classroom Lead Generation Modal (Landscape 2-Column) -->
<div class="modal fade" id="lead-generation-form" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Left Side: Branded Content Panel -->
            <div class="modal-header backgroud-style">
                <div class="gradient-bg"></div>
                <!-- Close Button (Maintains 5-parent DOM hierarchy for script.js) -->
                <div class="popup-close" data-dismiss="modal" aria-label="Close" title="Close">
                    <span>&times;</span>
                </div>
                <div class="popup-logo">
                    <img src="{{ url('assets/images/logo.png') }}" onerror="this.onerror=null;this.src='{{ url('assets/img/logo/p-logo.jpg') }}'" alt="ICA Edu Skills">
                </div>
                <div class="popup-text">
                    <div class="lead-badge-pill">
                        <i class="fas fa-graduation-cap"></i> 100% Job Guarantee
                    </div>
                    <h2><span>Launch Your Career</span> in Accounts, Finance &amp; Tax</h2>
                    <p class="lead-subhead">Join India's #1 training institute and get guaranteed direct placement assistance with top recruiters.</p>
                    
                    <div class="lead-perks-list">
                        <div class="perk-item">
                            <div class="perk-icon"><i class="fas fa-briefcase"></i></div>
                            <div class="perk-text">
                                <strong>100% Placement Guarantee</strong>
                                <span>Unlimited interview calls until you get hired</span>
                            </div>
                        </div>
                        <div class="perk-item">
                            <div class="perk-icon"><i class="fas fa-certificate"></i></div>
                            <div class="perk-text">
                                <strong>Triple Certification</strong>
                                <span>Certified in SAP, TallyPrime, GST &amp; Excel</span>
                            </div>
                        </div>
                        <div class="perk-item">
                            <div class="perk-icon"><i class="fas fa-laptop-code"></i></div>
                            <div class="perk-text">
                                <strong>Live Practical Training</strong>
                                <span>Learn on real-time company account books</span>
                            </div>
                        </div>
                    </div>

                    <div class="lead-left-trust-card">
                        <div class="trust-stat">
                            <strong>30+ Lakh</strong>
                            <span>Alumni Trained</span>
                        </div>
                        <div class="trust-divider"></div>
                        <div class="trust-stat">
                            <strong>70,000+</strong>
                            <span>Placement Partners</span>
                        </div>
                        <div class="trust-divider"></div>
                        <div class="trust-stat">
                            <strong>4.8 ★</strong>
                            <span>50K+ Reviews</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Application Form Panel -->
            <div class="modal-body">    
                <div class="lead-form-header">
                    <h3>Get In Touch</h3>
                    <p>Enter your details to start your application</p>
                </div>
                <div class="popup_banner_form_wrapeer"> 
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
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Franchise Modal (Landscape 2-Column) -->
<div class="modal fade" id="franchise-lead-generation-form" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Left Side: Content Panel -->
            <div class="modal-header backgroud-style">
                <div class="gradient-bg"></div>
                <div class="popup-close" data-dismiss="modal" aria-label="Close" title="Close">
                    <span>&times;</span>
                </div>
                <div class="popup-logo">
                    <img src="{{ url('assets/images/logo.png') }}" onerror="this.onerror=null;this.src='{{ url('assets/img/logo/p-logo.jpg') }}'" alt="ICA Edu Skills">
                </div>
                <div class="popup-text">
                    <div class="lead-badge-pill">
                        <i class="fas fa-handshake"></i> Franchise Opportunity
                    </div>
                    <h2><span>Partner</span> With India's #1 Ed-Tech Brand</h2>
                    <p class="lead-subhead">Start your own high-return training center with complete academic and marketing support.</p>

                    <div class="lead-perks-list">
                        <div class="perk-item">
                            <div class="perk-icon"><i class="fas fa-chart-line"></i></div>
                            <div class="perk-text">
                                <strong>High ROI Business Model</strong>
                                <span>Proven profitability track record across India</span>
                            </div>
                        </div>
                        <div class="perk-item">
                            <div class="perk-icon"><i class="fas fa-bullhorn"></i></div>
                            <div class="perk-text">
                                <strong>360° Marketing &amp; Leads</strong>
                                <span>Central marketing, local branding &amp; admission support</span>
                            </div>
                        </div>
                        <div class="perk-item">
                            <div class="perk-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                            <div class="perk-text">
                                <strong>Certified Faculty Support</strong>
                                <span>Curriculum, courseware &amp; faculty certification</span>
                            </div>
                        </div>
                    </div>

                    <div class="lead-left-trust-card">
                        <div class="trust-stat">
                            <strong>100+</strong>
                            <span>Active Centers</span>
                        </div>
                        <div class="trust-divider"></div>
                        <div class="trust-stat">
                            <strong>25+ Years</strong>
                            <span>Market Leadership</span>
                        </div>
                        <div class="trust-divider"></div>
                        <div class="trust-stat">
                            <strong>₹1 Cr+</strong>
                            <span>Annual Potential</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Application Form Panel -->
            <div class="modal-body">   
                <div class="lead-form-header">
                    <h3>Franchise Enquiry</h3>
                    <p>Enter your details to receive our franchise disclosure document</p>
                </div>
                <div class="popup_banner_form_wrapeer"> 
                    <form id="franchise_lead_capture_form" class="lead_capture_form contact_form" action="{{ url('franchise-capture-lead') }}" method="POST">
                        <div class="form_process">
                            <div class="lead_steps step1 active"> 
                                @include('common.franchiseLeadCaptureFormField')
                            </div>
                            @include('common.leadCaptureFormOtpField')
                        </div>
                        <div class="form_success" style="display:none">
                            <div class="form-success-content">
                                <span class="success-icon"><i class="fas fa-check"></i></span>
                                <h4>Thank You! Application Submitted</h4>
                                <p>Our franchise development manager will connect with you within 24 hours.</p>
                            </div>
                        </div>
                        <div class="lead-trust-footer">
                            <div class="trust-item"><i class="fas fa-shield-alt"></i> Verified Franchise Partner</div>
                            <div class="trust-item"><i class="fas fa-bolt"></i> High ROI Model</div>
                            <div class="trust-item"><i class="fas fa-award"></i> Pan-India Presence</div>
                        </div>
                    </form>  
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Job Application Modal (Landscape 2-Column) -->
<div class="modal fade" id="job-application-form" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Left Side: Content Panel -->
            <div class="modal-header backgroud-style">
                <div class="gradient-bg"></div>
                <div class="popup-close" data-dismiss="modal" aria-label="Close" title="Close">
                    <span>&times;</span>
                </div>
                <div class="popup-logo">
                    <img src="{{ url('assets/images/logo.png') }}" onerror="this.onerror=null;this.src='{{ url('assets/img/logo/p-logo.jpg') }}'" alt="ICA Edu Skills">
                </div>
                <div class="popup-text">
                    <div class="lead-badge-pill">
                        <i class="fas fa-briefcase"></i> Careers at ICA
                    </div>
                    <h2><span>Build Your Career</span> With India's Leading Institute</h2>
                    <p class="lead-subhead">Join a team of 3,000+ professionals shaping the future of education &amp; career development.</p>

                    <div class="lead-perks-list">
                        <div class="perk-item">
                            <div class="perk-icon"><i class="fas fa-rocket"></i></div>
                            <div class="perk-text">
                                <strong>Fast-Track Career Growth</strong>
                                <span>Clear career progression pathways &amp; leadership roles</span>
                            </div>
                        </div>
                        <div class="perk-item">
                            <div class="perk-icon"><i class="fas fa-building"></i></div>
                            <div class="perk-text">
                                <strong>Pan-India Presence</strong>
                                <span>Over 100+ training centers across 23+ Indian states</span>
                            </div>
                        </div>
                        <div class="perk-item">
                            <div class="perk-icon"><i class="fas fa-heart"></i></div>
                            <div class="perk-text">
                                <strong>Great Culture &amp; Benefits</strong>
                                <span>Performance rewards, health benefits &amp; ongoing learning</span>
                            </div>
                        </div>
                    </div>

                    <div class="lead-left-trust-card">
                        <div class="trust-stat">
                            <strong>25+ Years</strong>
                            <span>Of Excellence</span>
                        </div>
                        <div class="trust-divider"></div>
                        <div class="trust-stat">
                            <strong>3,000+</strong>
                            <span>Team Members</span>
                        </div>
                        <div class="trust-divider"></div>
                        <div class="trust-stat">
                            <strong>100+</strong>
                            <span>Centers</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Job Application Form Panel -->
            <div class="modal-body">   
                <div class="lead-form-header">
                    <h3>Submit Application</h3>
                    <p>Enter your details and upload your latest resume</p>
                </div>
                <div class="popup_banner_form_wrapeer"> 
                    <form id="apply_job_application_form" class="lead_capture_form contact_form" action="{{ url('job-application-form') }}" method="POST" enctype="multipart/form-data">
                        <div class="form_process">
                            <div class="lead_steps step1 active"> 
                                @include('common.applyJobFormField')
                            </div>
                            <div class="nws-button text-center white text-capitalize">
                                <button class="" type="submit">Apply Now <i class="fas fa-arrow-right"> </i> </button> 
                                <img src="https://www.icacourse.in/wp-content/themes/scriptcrown/images/loader.gif" style="width: 42px; display:none;" class="checkout_loader">
                            </div>
                        </div>
                        <div class="form_success" style="display:none">
                            <div class="form-success-content">
                                <span class="success-icon"><i class="fas fa-check"></i></span>
                                <h4>Thank You! Application Submitted</h4>
                                <p>Our HR talent acquisition team will review your profile and reach out shortly.</p>
                            </div>
                        </div>
                    </form>  
                </div> 
            </div>
        </div>
    </div>
</div>

<script>
    if (typeof jQuery !== 'undefined') {
        jQuery(document).on('click', '#lead-generation-form .popup-close, #job-application-form .popup-close, #franchise-lead-generation-form .popup-close', function (e) {
            e.preventDefault();
            jQuery(this).closest('.modal').modal('hide');
        });
    }
</script>