@include('website::partials.header')


<!-- BREADCRUMB
============================================= -->
<div id="breadcrumb" class="division">
	<div class="container">
		<div class="row">
			<div class="col">
				<div class=" breadcrumb-holder">

					<!-- Breadcrumb Nav -->
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="{{ route('website.home') }}">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
						</ol>
					</nav>

					<!-- Title -->
					<h4 class="h4-sm steelblue-color">Privacy Policy</h4>

				</div>
			</div>
		</div> <!-- End row -->
	</div> <!-- End container -->
</div> <!-- END BREADCRUMB -->


<!-- PRIVACY POLICY PAGE
============================================= -->
<section id="privacy-policy-page" class="wide-80 privacy-section division">
	<div class="container">
		<div class="row">
			<div class="col-lg-10 offset-lg-1">
				<div class="txt-block">

					<!-- Intro -->
					<p class="p-lg">At {{ config('website.name') }}, your privacy is important to us. This Privacy
						Policy explains what information we collect through our website and mobile application, how we
						use it, and the choices you have. By using our services, you agree to the practices described
						below.</p>

					<p class="p-sm grey-color">Last updated: {{ date('F Y') }}</p>

					<!-- 1. Information We Collect -->
					<h4 class="h4-sm steelblue-color mt-35">1. Information We Collect</h4>
					<p>We collect only the information needed to provide our healthcare services. Depending on how you
						use our app and website, this may include:</p>
					<ul class="simple-list">
						<li class="list-item">
							<p><strong>Account &amp; Login Information:</strong> When you create an account or log in, we
								collect your name, email address, phone number and a securely hashed password to
								authenticate you and protect your account.</p>
						</li>
						<li class="list-item">
							<p><strong>Patient Registration Details:</strong> Information you provide when registering as
								a patient, such as your name, contact number, email, gender, date of birth, address and
								any details you choose to share for your care.</p>
						</li>
						<li class="list-item">
							<p><strong>Appointment Booking Information:</strong> The department, doctor, date and time
								slot you select, along with your name, email, phone number and any message or reason for
								visit you provide while booking.</p>
						</li>
						<li class="list-item">
							<p><strong>Contact &amp; Enquiry Information:</strong> Details you submit through contact
								forms or when you reach us via WhatsApp, including your name, phone number, email and the
								content of your message.</p>
						</li>
					</ul>

					<!-- 2. Information You View -->
					<h4 class="h4-sm steelblue-color mt-35">2. Information We Display</h4>
					<p>Our app and website also show publicly available information that does not identify you,
						including:</p>
					<ul class="simple-list">
						<li class="list-item">
							<p><strong>Doctor List:</strong> Names, specializations, qualifications and availability of
								our doctors, so you can choose the right specialist.</p>
						</li>
						<li class="list-item">
							<p><strong>Hospital Information:</strong> Departments, services, working hours, location,
								gallery images and general contact details of {{ config('website.name') }}.</p>
						</li>
					</ul>

					<!-- 3. How We Use Your Information -->
					<h4 class="h4-sm steelblue-color mt-35">3. How We Use Your Information</h4>
					<p>We use the information we collect to:</p>
					<ul class="simple-list">
						<li class="list-item">
							<p>Create and secure your account and let you <strong>log in</strong> safely.</p>
						</li>
						<li class="list-item">
							<p>Register you as a patient and maintain your records for treatment and follow-up.</p>
						</li>
						<li class="list-item">
							<p>Process and confirm your <strong>appointment bookings</strong> with the selected doctor.</p>
						</li>
						<li class="list-item">
							<p>Respond to your enquiries, including messages sent through <strong>WhatsApp</strong>.</p>
						</li>
						<li class="list-item">
							<p>Improve our services and ensure the security and reliability of our systems.</p>
						</li>
					</ul>

					<!-- 4. WhatsApp Contact -->
					<h4 class="h4-sm steelblue-color mt-35">4. WhatsApp Contact</h4>
					<p>When you contact us through the WhatsApp button, you are redirected to the WhatsApp application
						and your message is shared with us through WhatsApp. Such communication is also governed by
						WhatsApp's own privacy policy. We use the details you share only to respond to your request.</p>

					<!-- 5. API Communication & Data Security -->
					<h4 class="h4-sm steelblue-color mt-35">5. API Communication &amp; Data Security</h4>
					<p>Our mobile application communicates with our own secure server through an API to send and receive
						information such as your login, registration, appointments and the doctor and hospital details
						listed above. We do not sell your personal data. Reasonable technical and organizational
						measures &mdash; including password hashing and access controls &mdash; are used to protect your
						information against unauthorized access, loss or misuse.</p>

					<!-- 6. Data Sharing -->
					<h4 class="h4-sm steelblue-color mt-35">6. Data Sharing</h4>
					<p>We do not share your personal information with third parties for marketing. Information is shared
						only with the hospital staff and doctors involved in your care, or where required by law.</p>

					<!-- 7. Data Retention -->
					<h4 class="h4-sm steelblue-color mt-35">7. Data Retention</h4>
					<p>We retain your information for as long as your account is active or as needed to provide our
						services and to comply with legal and medical record-keeping obligations. You may request
						deletion of your account information, subject to such obligations.</p>

					<!-- 8. Your Rights -->
					<h4 class="h4-sm steelblue-color mt-35">8. Your Rights</h4>
					<p>You may request to access, correct or delete your personal information, or withdraw consent, by
						contacting us using the details below. We will respond to your request in accordance with
						applicable law.</p>

					<!-- 9. Children's Privacy -->
					<h4 class="h4-sm steelblue-color mt-35">9. Children's Privacy</h4>
					<p>Our services are intended to be used by adults or by guardians on behalf of minors. We do not
						knowingly collect information directly from children without the involvement of a parent or
						guardian.</p>

					<!-- 10. Changes to This Policy -->
					<h4 class="h4-sm steelblue-color mt-35">10. Changes to This Policy</h4>
					<p>We may update this Privacy Policy from time to time. Any changes will be posted on this page with
						a revised "Last updated" date.</p>

					<!-- 11. Contact Us -->
					<h4 class="h4-sm steelblue-color mt-35">11. Contact Us</h4>
					<p>If you have any questions about this Privacy Policy or how your data is handled, please contact
						us:</p>
					<ul class="simple-list">
						<li class="list-item">
							<p><strong>{{ config('website.name') }}</strong></p>
						</li>
						<li class="list-item">
							<p>{{ config('website.address_1') }}, {{ config('website.address_2') }}</p>
						</li>
						<li class="list-item">
							<p>Email: <a href="mailto:{{ config('website.email') }}">{{ config('website.email') }}</a></p>
						</li>
						<li class="list-item">
							<p>Phone: <a href="tel:{{ config('website.phone_link') }}">{{ config('website.phone') }}</a></p>
						</li>
					</ul>

				</div>
			</div>
		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- END PRIVACY POLICY PAGE -->


@include('website::partials.footer')
