<!-- Classroom Lead Generation Modal (Landscape 2-Column) -->
<div class="modal fade" id="lead-generation-form-01" tabindex="-1" role="dialog" aria-hidden="true">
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

<script>
    if (typeof jQuery !== 'undefined') {
        jQuery(document).on('click', '#lead-generation-form .popup-close, #job-application-form .popup-close', function (e) {
            e.preventDefault();
            jQuery(this).closest('.modal').modal('hide');
        });
    }
</script>