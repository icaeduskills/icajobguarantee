<!-- Start of footer section -->

<!-- <nav class="new-mobile-menu">
    <ul>
        <li>
            <a href="#" class="active">
                <i class="fas fa-house"></i>
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-book-open"></i>
            </a>
        </li>
        <li class="whatsapp">
            <a href="https://wa.me/919999999999">
                <i class="fab fa-whatsapp"></i>
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fas fa-building-columns"></i>
            </a>
        </li>
        <li>
            <a href="#" id="menu-toggle">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>
</nav> -->


<footer>
    <section id="footer-area" class="footer-area-section">
        <div class="container">
            <div class="footer-content pb10">
                <div class="row">
                    <div class="col-md-3">
                        <div class="footer-widget">
                            <div class="footer-logo mb35">
                                <img src="{{url('assets/images/logo.png')}}" alt="">
                            </div>
                            <div class="footer-about-text">
                                {!! get_theme_setting('footer_description') !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="footer-widget">
                            <div class="footer-menu ul-li-block">
                                <h2 class="widget-title">Important Links</h2>
                                 {!! menu('important_links') !!}

                            </div>

                        </div>

                        <div class="footer-menu ul-li-block">
                            <h2 class="widget-title">Company Info</h2>
                            <ul>
                                @foreach ($footerMenu as $key => $menuItem)
                                    <li><a target="_blank" href="{{ url($key) }}"><i
                                                class="fas fa-caret-right"></i>{{ $menuItem }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="footer-social ul-li">
                            <h2 class="widget-title">Social Network</h2>
                            <ul>
                                <li><a href="{{ get_theme_setting('facebook') }}"><i class="fab fa-facebook-f"></i></a>
                                </li>
                                <li><a href="{{ get_theme_setting('instagram') }}"><i class="fab fa-instagram"></i></a>
                                </li>
                                <li><a href="{{ get_theme_setting('twitter') }}"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="{{ get_theme_setting('linkedin') }}"><i class="fab fa-linkedin"></i></a>
                                </li>
                                <li><a href="{{ get_theme_setting('youtube') }}"><i class="fab fa-youtube"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- /footer-widget-content -->
            <div class="copy-right-menu">
                <div class="row">
                    <div class="col-md-6">
                        <div class="copy-right-text">
                            <p>{{ get_theme_setting('footer_about') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="copy-right-menu-item float-right ul-li">
                            <ul>
                                <li><a href="{{ url('privacy-policy') }}">Privacy & Policy</a></li>
                                <li><a href="{{ url('terms-conditions') }}">Term Of Service</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</footer>

<!-- End of footer section

    ============================================= -->

<div id="feedback">
    <a href="javascript:void(0)" onclick="lead_capture_form_btn(1,'')">Enquire Now</a>
</div>


<!-- <div class="sticky-chat" style="position: fixed;right: 50px;bottom: 30px;z-index: 9;">
        <a href="https://api.whatsapp.com/send?phone=9831318675" ><img src="{{ url('/assets/images/whatsapp.svg') }}" ></img>
    </div> -->

<div id="modelShare" class="white-popup mfp-hide">
    <h4> Share this page </h4>
    <p> Share this page’s details with your family and friends. </p>
    <div class="input-share-content">
        <div class="input-share">
            <input id="shareTextInput" type="text" value="{{url()->current()}}">
        </div>
        <div class="copy-link-btn">
            <a href="javascript:void(0)"> <i class="fa fa-copy"></i> Copy Link </a>
        </div>
    </div>
    <div class="social-share-content">
        <p class="social-icon">
            <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{url()->current()}}"> <i
                    class="fab fa-facebook-f" style="color:#316FF6"></i> </a>
        </p>
        <p class="social-icon">
            <a target="_blank"
                href="https://www.linkedin.com/shareArticle?url={{url()->current()}}&title=Explore ICA Edu Skills"> <i
                    class="fab fa-linkedin" style="color:#0A66C2"></i> </a>
        </p>
        <p class="social-icon">
            <a href="whatsapp://send?text=Explore ICA Edu Skills! {{url()->current()}}"
                data-action="share/whatsapp/share"> <i class="fab fa-whatsapp"></i> </a>
        </p>
    </div>
</div>


@if(!check_device('desktop'))
    <!-- <div class="sticky-footer">
                    <div class="container">
                        <div class="row text-center">
                            <div class="col-6">
                                <a class="sticky-btn" href="tel:{{get_theme_setting('mobile')}}"><i class="fas fa-phone"></i> Call Now</a>
                            </div>
                            <div class="col-6">
                            </div>
                        </div> 
                    </div>
                </div> -->
@endif

<!-- 28th Birthday Celebration Modal -->
@include('common.birthdayPopup')
