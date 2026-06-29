<!-- FOOTER-1
            ============================================= -->
<footer id="footer-1" class="bg-image wide-40 footer division">
    <div class="container">
        <!-- FOOTER CONTENT -->
        <div class="row">
            <!-- FOOTER INFO -->
            <div class="col-md-6 col-lg-3">
                <div class="footer-info mb-40">
                    <!-- Footer Logo -->
                    <img src="{{ asset('website/assets/images/logo.jpg') }}" alt="{{ config('website.name') }}" height="40">
                    <!-- Text -->
                    <p class="p-sm mt-20">We provide world-class medical treatment for your family, combining innovative
                        approaches with highest quality care.</p>
                    <!-- Social Icons -->
                    <div class="footer-socials-links mt-20">
                        <ul class="foo-socials text-center clearfix">
                            @if(config('website.facebook') && config('website.facebook') !== '#')
                            <li><a href="{{ config('website.facebook') }}" target="_blank" class="ico-facebook"><i class="fab fa-facebook-f"></i></a></li>
                            @endif
                            @if(config('website.twitter') && config('website.twitter') !== '#')
                            <li><a href="{{ config('website.twitter') }}" target="_blank" class="ico-twitter"><i class="fab fa-twitter"></i></a></li>
                            @endif
                            @if(config('website.instagram') && config('website.instagram') !== '#')
                            <li><a href="{{ config('website.instagram') }}" target="_blank" class="ico-instagram"><i class="fab fa-instagram"></i></a></li>
                            @endif
                            @if(config('website.linkedin') && config('website.linkedin') !== '#')
                            <li><a href="{{ config('website.linkedin') }}" target="_blank" class="ico-linkedin"><i class="fab fa-linkedin-in"></i></a></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            <!-- QUICK LINKS -->
            <div class="col-md-6 col-lg-2">
                <div class="footer-links mb-40">
                    <h5 class="h5-xs">Quick Links</h5>
                    <ul class="foo-links clearlist">
                        <li><a href="{{ route('website.about') }}">About Us</a></li>
                        <li><a href="{{ route('website.services') }}">Services</a></li>
                        <li><a href="{{ route('website.doctors') }}">Our Doctors</a></li>
                        <li><a href="{{ route('website.faq') }}">FAQs</a></li>
                        <li><a href="{{ route('website.contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('website.privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('website.delete-account') }}">Delete Account</a></li>
                    </ul>
                </div>
            </div>

            <!-- FOOTER CONTACTS -->
            <div class="col-md-6 col-lg-3">
                <div class="footer-box mb-40">
                    <!-- Title -->
                    <h5 class="h5-xs">Our Location</h5>
                    <!-- Address -->
                    <p>{{ config('website.address_1') }}</p>
                    <p>{{ config('website.address_2') }}</p>
                    <!-- Email -->
                    <p class="foo-email mt-20">E: <a
                            href="mailto:{{ config('website.email') }}">{{ config('website.email') }}</a></p>
                    <!-- Phone -->
                    <p>P: {{ config('website.phone') }}</p>
                </div>
            </div>

            <!-- FOOTER WORKING HOURS -->
            <div class="col-md-6 col-lg-2">
                <div class="footer-box mb-40">
                    <!-- Title -->
                    <h5 class="h5-xs">Working Time</h5>
                    <!-- Working Hours -->
                    <p class="p-sm">Mon - Sat - <span>{{ config('website.hours_mon_wed') }}</span></p>
                    <p class="p-sm">Lunch Break - <span>{{ config('website.hours_lunch') }}</span></p>
                    <!-- <p class="p-sm">Sunday - <span>{{ config('website.hours_sat_sun') }}</span></p> -->
                </div>
            </div>

            <!-- FOOTER PHONE NUMBER -->
            <div class="col-md-6 col-lg-2">
                <div class="footer-box mb-40">
                    <!-- Title -->
                    <h5 class="h5-xs">Emergency Cases</h5>
                    <!-- Footer List -->
                    <h5 class="h5-xl blue-color">{{ config('website.emergency_phone') }}</h5>
                    <!-- Text -->
                    <p class="p-sm mt-15">We are available 24/7 for emergency medical needs. Our specialized team is
                        always ready to assist you.</p>
                </div>
            </div>
        </div> <!-- END FOOTER CONTENT -->

        <!-- FOOTER COPYRIGHT -->
        <div class="bottom-footer">
            <div class="row">
                <div class="col-md-12">
                    <p class="footer-copyright">&copy;
                        {{ config('website.name') }}
                        </span>. All Rights Reserved
                    </p>
                </div>
            </div>
        </div>
    </div> <!-- End container -->
</footer> <!-- END FOOTER-1 -->

</div> <!-- END PAGE CONTENT -->

<!-- EXTERNAL SCRIPTS
        ============================================= -->
<script src="{{ asset('website/assets/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('website/assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('website/assets/js/modernizr.custom.js') }}"></script>
<script src="{{ asset('website/assets/js/jquery.easing.js') }}"></script>
<script src="{{ asset('website/assets/js/jquery.appear.js') }}"></script>
<script src="{{ asset('website/assets/js/jquery.stellar.min.js') }}"></script>
<script src="{{ asset('website/assets/js/menu.js') }}"></script>
<script src="{{ asset('website/assets/js/sticky.js') }}"></script>
<script src="{{ asset('website/assets/js/jquery.scrollto.js') }}"></script>
<script src="{{ asset('website/assets/js/materialize.js') }}"></script>
<script src="{{ asset('website/assets/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('website/assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('website/assets/js/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('website/assets/js/isotope.pkgd.min.js') }}"></script>
{{-- <script src="{{ asset('website/assets/js/hero-form.js') }}"></script> --}}
{{-- <script src="{{ asset('website/assets/js/contact-form.js') }}"></script> --}}
{{-- <script src="{{ asset('website/assets/js/comment-form.js') }}"></script> --}}
{{-- <script src="{{ asset('website/assets/js/appointment-form.js') }}"></script> --}}
<script src="{{ asset('website/assets/js/jquery.datetimepicker.full.js') }}"></script>
<script src="{{ asset('website/assets/js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('website/assets/js/jquery.ajaxchimp.min.js') }}"></script>
<script src="{{ asset('website/assets/js/wow.js') }}"></script>

<!-- Custom Script -->
<script src="{{ asset('website/assets/js/custom.js') }}"></script>


<script>
    new WOW().init();
</script>

<!-- Sticky Appointment Button -->
<style>
    .sticky-appointment-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
        background-color: #00a3c8;
        color: #ffffff;
        padding: 12px 25px;
        border-radius: 50px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        text-decoration: none;
        font-weight: 600;
        font-size: 16px;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .sticky-appointment-btn i {
        margin-right: 8px;
        font-size: 18px;
    }

    .sticky-appointment-btn:hover {
        background-color: #0081a1;
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
    }

    /* Floating WhatsApp Button (stacked above the appointment button) */
    .sticky-whatsapp-btn {
        position: fixed;
        bottom: 95px;
        right: 30px;
        z-index: 9999;
        width: 56px;
        height: 56px;
        background-color: #25d366;
        color: #ffffff;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .sticky-whatsapp-btn i {
        font-size: 30px;
        line-height: 1;
    }

    .sticky-whatsapp-btn:hover {
        background-color: #1da851;
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
    }

    @media (max-width: 575px) {
        .sticky-whatsapp-btn {
            bottom: 85px;
            right: 20px;
            width: 50px;
            height: 50px;
        }

        .sticky-whatsapp-btn i {
            font-size: 26px;
        }
    }
</style>
<a href="{{ route('website.appointment') }}" class="sticky-appointment-btn">
    <i class="far fa-calendar-plus"></i> Book Appointment
</a>

@if(config('website.whatsapp'))
<a href="https://wa.me/{{ config('website.whatsapp') }}?text={{ rawurlencode(config('website.whatsapp_message')) }}"
    class="sticky-whatsapp-btn" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>
@endif

</body>

</html>