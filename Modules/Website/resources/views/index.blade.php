@include('website::partials.header')





<!-- HERO-4
			============================================= -->
<section id="hero-4" class="bg-fixed hero-section division">
	<div class="container">
		<div class="row d-flex align-items-center">


			<!-- HERO TEXT -->
			<div class="col-lg-7 col-xl-7">
				<div class="hero-txt mb-40">

					<!-- Title -->
					<h5 class="blue-color">Welcome to Saraswati Hospital</h5>
					<h2 class="steelblue-color">World class medical treatment for your family</h2>

					<!-- CONTENT BOX #1 -->
					<div class="box-list">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

					<!-- CONTENT BOX #2 -->
					<div class="box-list">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

					<!-- CONTENT BOX #3 -->
					<div class="box-list">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

				</div>
			</div> <!-- END HERO TEXT -->


			<!-- HERO APPOINTMENT FORM -->
			<div class="col-lg-5 col-xl-5">
				<div id="hero-section-form" class="text-center mb-40">
					@if(session('success'))
					<div class="alert alert-success">{{ session('success') }}</div>
					@endif
					@if($errors->any())
					<div class="alert alert-danger">
						<ul class="mb-0 text-left">
							@foreach($errors->all() as $error)
							<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
					@endif
					<form name="heroForm" class="row hero-form bg-blue" action="{{ route('website.appointment.store') }}" method="POST" style="background-color: #004a6f91;">
						@csrf

						<!-- Form Text -->
						<div class="col-md-12 white-color">
							<h4 class="h4-xs">Get an Appointment</h4>
						</div>

						<!-- Form Select -->
						<div class="col-md-12">
							<select name="department_id" class="custom-select department form-control" required="">
								<option value="">Select Department</option>
								@foreach($departments as $department)
								<option value="{{ $department->id }}">{{ $department->name }}</option>
								@endforeach
							</select>
						</div>

						<!-- Form Select -->
						<div id="input-doctor" class="col-md-12 input-doctor">
							<select id="inlineFormCustomSelect2" name="doctor_id" class="custom-select doctor" required="">
								<option value="">Select Doctor</option>
								@foreach($doctors as $doctor)
								<option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->specialization ?? $doctor->department->name ?? '' }})</option>
								@endforeach
							</select>
						</div>

						<div id="input-date" class="col-lg-12">
							<input id="datetimepicker" type="text" name="appointment_date" class="form-control date"
								placeholder="Appointment Date" required="">
						</div>

						<div id="input-time" class="col-lg-12">
							<select name="appointment_time" class="form-control time custom-select" required="">
								<option value="">Select Time Slot</option>
							</select>
						</div>

						<!-- Contact Form Input -->
						<div id="input-name" class="col-lg-12">
							<input type="text" name="name" class="form-control name" placeholder="Enter Your Name*" required="">
						</div>

						<div id="input-email" class="col-lg-12">
							<input type="text" name="email" class="form-control email" placeholder="Enter Your Email*" required="">
						</div>

						<div id="input-phone" class="col-lg-12">
							<input type="tel" name="phone" class="form-control phone" placeholder="Enter Your Phone Number*" required="">
						</div>

						<div id="input-message" class="col-lg-12 input-message">
							<textarea class="form-control message" name="message" rows="3" placeholder="Your Message ..."></textarea>
						</div>

						<!-- Contact Form Button -->
						<div class="col-lg-12 form-btn">
							<button type="submit" class="btn btn-orange tra-white-hover submit">Send Your
								Message</button>
						</div>

						<!-- Contact Form Message -->
						<div class="col-lg-12 hero-form-msg text-center">
							<div class="sending-msg"><span class="loading"></span></div>
						</div>

					</form>
				</div>
			</div> <!-- END HERO APPOINTMENT FORM -->


		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- END HERO-4 -->


<!-- LAB & PHARMACY SECTIONS -->
<section id="service-highlights" class="wide-100 service-section division pt-60 pb-60">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 mb-30">
				<div class="featured-box text-center p-4 border rounded h-100">
					<span class="section-id blue-color">Lab Services</span>
					<h4 class="h4-md steelblue-color mt-3">Advanced Lab Diagnostics</h4>
					<p class="mb-4">Fast and accurate lab testing for blood, urine, imaging and more with certified reporting and secure delivery.</p>
					<a href="{{ route('website.lab') }}" class="btn btn-blue btn-sm">View Lab</a>
					<a href="{{ route('website.lab') }}" class="btn btn-orange btn-sm ml-2">Book Lab Test</a>
				</div>
			</div>
			<div class="col-lg-6 mb-30">
				<div class="featured-box text-center p-4 border rounded h-100">
					<span class="section-id blue-color">Pharmacy</span>
					<h4 class="h4-md steelblue-color mt-3">Pharmacy & Medicine Delivery</h4>
					<p class="mb-4">Complete pharmacy service with prescription fulfilment, over-the-counter medications and delivery support.</p>
					<a href="{{ route('website.pharmacy') }}" class="btn btn-blue btn-sm">View Pharmacy</a>
					<a href="{{ route('website.pharmacy') }}" class="btn btn-orange btn-sm ml-2">Request Medicines</a>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- INFO-4
			============================================= -->
<section id="info-4" class="wide-100 info-section division">
	<div class="container">


		<!-- TOP ROW -->
		<div class="top-row mb-80">
			<div class="row d-flex align-items-center">


				<!-- INFO IMAGE -->
				<div class="col-lg-6">
					<div class="info-4-img text-center wow fadeInUp" data-wow-delay="0.6s">
						<img class="img-fluid" src="{{ asset('website/assets/images/chief_doctor_700x800.jpg') }}" alt="info-image">
					</div>
				</div>


				<!-- INFO TEXT -->
				<div class="col-lg-6">
					<div class="txt-block pc-30 wow fadeInUp" data-wow-delay="0.4s">

						<!-- Section ID -->
						<span class="section-id blue-color">Welcome to Saraswati Hospital</span>

						<!-- Title -->
						<h3 class="h3-md steelblue-color">Saraswati Hospital with Innovative Approach to Treatment</h3>

						<!-- Text -->
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>

						<!-- Text -->
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>

						<!-- Singnature -->
						<div class="singnature mt-35">

							<!-- Text -->
							<p class="p-small mb-15">
								<strong>DR. ABHINAV CHAUHAN</strong><br>
								M.D. (Consultant Physician)<br>
								FICC (Cardiology)<br>
								PGDDM (Diabetologist)<br>
								Ex. NRCH, New Delhi<br>
								AIIMS, New Delhi
							</p>


						</div>

					</div>
				</div> <!-- END TEXT BLOCK -->


			</div> <!-- End row -->
		</div> <!-- END TOP ROW -->


		<!-- BOTTOM ROW -->
		<div class="bottom-row">
			<div class="row d-flex align-items-center">


				<!-- INFO TEXT -->
				<div class="col-lg-6">
					<div class="txt-block pc-30 wow fadeInUp" data-wow-delay="0.4s">

						<!-- Section ID -->
						<span class="section-id blue-color">Highest Quality Care</span>

						<!-- Title -->
						<h3 class="h3-md steelblue-color">Complete Medical Solutions in One Place</h3>

						<!-- Text -->
						<p class="mb-30">We provide comprehensive healthcare solutions tailored to your needs. Our
							dedicated team of medical professionals uses state-of-the-art technology to ensure the best
							possible outcomes for our patients.</p>

						<!-- Options List -->
						<div class="row">

							<div class="col-xl-6">

								<!-- Option #1 -->
								<div class="box-list">
									<div class="box-list-icon blue-color"><i class="fas fa-angle-double-right"></i>
									</div>
									<p class="p-sm">We provide comprehensive healthcare solutions tailored to your
										needs. Our dedicated team of medical professionals uses state-of-the-art
										technology to ensure the best possible outcomes for our patients.</p>
								</div>

								<!-- Option #2 -->
								<div class="box-list">
									<div class="box-list-icon blue-color"><i class="fas fa-angle-double-right"></i>
									</div>
									<p class="p-sm">Dedicated to Your Health</p>
								</div>

								<!-- Option #3 -->
								<div class="box-list">
									<div class="box-list-icon blue-color"><i class="fas fa-angle-double-right"></i>
									</div>
									<p class="p-sm">Dedicated to Your Health</p>
								</div>

							</div>

							<div class="col-xl-6">

								<!-- Option #4 -->
								<div class="box-list">
									<div class="box-list-icon blue-color"><i class="fas fa-angle-double-right"></i>
									</div>
									<p class="p-sm">We provide comprehensive healthcare solutions tailored to your
										needs. Our dedicated team of medical professionals uses state-of-the-art
										technology to ensure the best possible outcomes for our patients.</p>
								</div>

								<!-- Option #5 -->
								<div class="box-list">
									<div class="box-list-icon blue-color"><i class="fas fa-angle-double-right"></i>
									</div>
									<p class="p-sm">Dedicated to Your Health</p>
								</div>

								<!-- Option #6 -->
								<div class="box-list">
									<div class="box-list-icon blue-color"><i class="fas fa-angle-double-right"></i>
									</div>
									<p class="p-sm">Dedicated to Your Health</p>
								</div>

							</div>

						</div> <!-- End Options List -->

					</div>
				</div> <!-- END INFO TEXT -->


				<!-- INFO IMAGE -->
				<div class="col-lg-6">
					<div class="info-4-img text-center wow fadeInUp" data-wow-delay="0.6s">
						<img class="img-fluid" src="{{ asset('website/assets/images/emergency_help_700x800.jpg') }}" alt="info-image">
					</div>
				</div>


			</div> <!-- End row -->
		</div> <!-- END BOTTOM ROW -->


	</div> <!-- End container -->
</section> <!-- END INFO-4 -->




<!-- SERVICES-7
			============================================= -->
<section id="services-7" class="bg-lightgrey wide-70 servicess-section division">
	<div class="container">


		<!-- SECTION TITLE -->
		<div class="row">
			<div class="col-lg-10 offset-lg-1 section-title">

				<!-- Title 	-->
				<h3 class="h3-md steelblue-color">Total Health Care Solutions</h3>

				<!-- Text -->
				<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical
					professionals uses state-of-the-art technology to ensure the best possible outcomes for our
					patients.</p>

			</div>
		</div>


		<div class="row">


			<!-- SERVICE BOXES -->
			<div class="col-lg-8">
				<div class="row">


					<!-- SERVICE BOX #1 -->
					<div class="col-md-6">
						<div class="sbox-7 icon-xs wow fadeInUp" data-wow-delay="0.4s">
							<a href="#">

								<!-- Icon -->
								<span class="flaticon-137-doctor blue-color"></span>

								<!-- Text -->
								<div class="sbox-7-txt">

									<!-- Title -->
									<h5 class="h5-sm steelblue-color">Top Level Doctors</h5>

									<!-- Text -->
									<p class="p-sm">We provide comprehensive healthcare solutions tailored to your
										needs. Our dedicated team of medical professionals uses state-of-the-art
										technology to ensure the best possible outcomes for our patients.</p>

								</div>

							</a>
						</div>
					</div> <!-- END SERVICE BOX #1 -->


					<!-- SERVICE BOX #2 -->
					<div class="col-md-6">
						<div class="sbox-7 icon-xs wow fadeInUp" data-wow-delay="0.6s">
							<a href="#">

								<!-- Icon -->
								<span class="flaticon-076-microscope blue-color"></span>

								<!-- Text -->
								<div class="sbox-7-txt">

									<!-- Title -->
									<h5 class="h5-sm steelblue-color">Modern Equipment</h5>

									<!-- Text -->
									<p class="p-sm">We provide comprehensive healthcare solutions tailored to your
										needs. Our dedicated team of medical professionals uses state-of-the-art
										technology to ensure the best possible outcomes for our patients.</p>

								</div>

							</a>
						</div>
					</div> <!-- END SERVICE BOX #2 -->


					<!-- SERVICE BOX #3 -->
					<div class="col-md-6">
						<div class="sbox-7 icon-xs wow fadeInUp" data-wow-delay="0.8s">
							<a href="#">

								<!-- Icon -->
								<span class="flaticon-065-hospital-bed blue-color"></span>

								<!-- Text -->
								<div class="sbox-7-txt">

									<!-- Title -->
									<h5 class="h5-sm steelblue-color">Qualified Facilities</h5>

									<!-- Text -->
									<p class="p-sm">We provide comprehensive healthcare solutions tailored to your
										needs. Our dedicated team of medical professionals uses state-of-the-art
										technology to ensure the best possible outcomes for our patients.</p>

								</div>

							</a>
						</div>
					</div> <!-- END SERVICE BOX #3-->


					<!-- SERVICE BOX #4 -->
					<div class="col-md-6">
						<div class="sbox-7 icon-xs wow fadeInUp" data-wow-delay="1s">
							<a href="#">

								<!-- Icon -->
								<span class="flaticon-058-blood-transfusion-2 blue-color"></span>

								<!-- Text -->
								<div class="sbox-7-txt">

									<!-- Title -->
									<h5 class="h5-sm steelblue-color">Professional Services</h5>

									<!-- Text -->
									<p class="p-sm">We provide comprehensive healthcare solutions tailored to your
										needs. Our dedicated team of medical professionals uses state-of-the-art
										technology to ensure the best possible outcomes for our patients.</p>

								</div>

							</a>
						</div>
					</div> <!-- END SERVICE BOX #4 -->


					<!-- SERVICE BOX #5 -->
					<div class="col-md-6">
						<div class="sbox-7 icon-xs wow fadeInUp" data-wow-delay="1.2s">
							<a href="#">

								<!-- Icon -->
								<span class="flaticon-141-clinic-history blue-color"></span>

								<!-- Text -->
								<div class="sbox-7-txt">

									<!-- Title -->
									<h5 class="h5-sm steelblue-color">Medical Counseling</h5>

									<!-- Text -->
									<p class="p-sm">We provide comprehensive healthcare solutions tailored to your
										needs. Our dedicated team of medical professionals uses state-of-the-art
										technology to ensure the best possible outcomes for our patients.</p>

								</div>

							</a>
						</div>
					</div> <!-- END SERVICE BOX #5 -->


					<!-- SERVICE BOX #6 -->
					<div class="col-md-6">
						<div class="sbox-7 icon-xs wow fadeInUp" data-wow-delay="1.4s">
							<a href="#">

								<!-- Icon -->
								<span class="flaticon-008-ambulance-6 blue-color"></span>

								<!-- Text -->
								<div class="sbox-7-txt">

									<!-- Title -->
									<h5 class="h5-sm steelblue-color">Emergency Help</h5>

									<!-- Text -->
									<p class="p-sm">We provide comprehensive healthcare solutions tailored to your
										needs. Our dedicated team of medical professionals uses state-of-the-art
										technology Emergency Contact No. 8950177592.</p>

								</div>

							</a>
						</div>
					</div> <!-- END SERVICE BOX #6 -->


				</div>
			</div> <!-- END SERVICE BOXES -->


			<!-- INFO TABLE -->
			<div class="col-lg-4">
				<div class="services-7-table blue-table mb-30 wow fadeInUp" data-wow-delay="0.6s">

					<!-- Title -->
					<h4 class="h4-xs">Opening Hours:</h4>

					<!-- Text -->
					<p class="p-sm">We provide comprehensive healthcare solutions tailored to your needs. Our dedicated
						team of medical professionals uses state-of-the-art technology to ensure the best possible
						outcomes for our patients.</p>

					<!-- Table -->
					<table class="table">
						<tbody>
							@forelse($sidebarSchedules as $s)
							<tr>
								<td>{{ $s->day_of_week }}</td>
								<td> - </td>
								<td class="text-right">9:00 AM - 8:00 PM</td>
							</tr>
							@empty
							<tr>
								<td>Mon - Fri</td>
								<td> - </td>
								<td class="text-right">9:00 AM - 8:00 PM</td>
							</tr>
							@endforelse
							<tr class="last-tr">
								<td>Lunch Break</td>
								<td> - </td>
								<td class="text-right">2:30 PM - 4:30 PM</td>
							</tr>
						</tbody>
					</table>

					<!-- Title -->
					<h5 class="h5-sm">Need a personal health plan?</h5>

					<!-- Text -->
					<p class="p-sm">We provide comprehensive healthcare solutions tailored to your needs. Our dedicated
						team of medical professionals uses state-of-the-art technology to ensure the best possible
						outcomes for our patients.</p>

				</div>
			</div> <!-- END INFO TABLE -->


		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- END SERVICES-7 -->




<!-- TIMETABLE BANNER
			============================================= -->
<section id="banner-timetable" class="bg-blue banner-section division pt-80 pb-80">
	<div class="container white-color">
		<div class="row d-flex align-items-center">

			<!-- BANNER TEXT -->
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="banner-txt">
					<!-- Title  -->
					<h2 class="h2-lg">Need to See a Doctor?</h2>

					<!-- Text -->
					<p class="p-lg">Check our complete doctors timetable to see when they are available and easily plan
						your visit.</p>

					<!-- Button -->
					<a href="{{ route('website.schedule') }}" class="btn btn-tra-white blue-hover mt-20">View Doctors Schedule</a>
				</div>
			</div> <!-- END BANNER TEXT -->

		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- END TIMETABLE BANNER -->




<!-- STATISTIC-3
			============================================= -->
<div id="statistic-3" class="wide-60 statistic-section division">
	<div class="container">
		<div class="row d-flex align-items-center">


			<!-- TEXT BLOCK -->
			<div class="col-lg-6">
				<div class="txt-block pc-30 mb-40 wow fadeInUp" data-wow-delay="0.4s">

					<!-- Section ID -->
					<span class="section-id blue-color">Best Practices</span>

					<!-- Title -->
					<h3 class="h3-md steelblue-color">Solutions to Complex Medical Problems</h3>

					<!-- Text -->
					<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
						medical professionals uses state-of-the-art technology to ensure the best possible outcomes for
						our patients.</p>

					<!-- Statistic Holder -->
					<div class="statistic-holder">
						<div class="row">

							<!-- STATISTIC BLOCK #1 -->
							<div class="col-sm-4">
								<div class="statistic-block icon-sm">

									<!-- Icon  -->
									<span class="flaticon-062-cardiogram-3 blue-color"></span>

									<!-- Text -->
									<h5 class="statistic-number steelblue-color">9,<span
											class="count-element">632</span></h5>
									<p>Happy Patients</p>

								</div>
							</div>

							<!-- STATISTIC BLOCK #2 -->
							<div class="col-sm-4">
								<div class="statistic-block icon-sm">

									<!-- Icon  -->
									<span class="flaticon-137-doctor blue-color"></span>

									<!-- Text -->
									<h5 class="statistic-number steelblue-color"><span class="count-element">6</span>
									</h5>
									<p>Qualified Doctors</p>

								</div>
							</div>

							<!-- STATISTIC BLOCK #3 -->
							<div class="col-sm-4">
								<div class="statistic-block icon-sm">

									<!-- Icon  -->
									<span class="flaticon-065-hospital-bed blue-color"></span>

									<!-- Text -->
									<h5 class="statistic-number steelblue-color"><span class="count-element">25</span>
									</h5>
									<p>Hospital Beds</p>

								</div>
							</div>

						</div>
					</div> <!-- End Statistic Holder -->


				</div>
			</div> <!-- END TEXT BLOCK -->


			<!-- STATISTIC IMAGE -->
			<div class="col-lg-6">
				<div class="statistic-img text-center mb-40 wow fadeInUp" data-wow-delay="0.6s">
					<img class="img-fluid" src="{{ asset('website/assets/images/image-04.png') }}" alt="statistic-image">
				</div>
			</div>


		</div> <!-- End row -->
	</div> <!-- End container -->
</div> <!-- END STATISTIC-3 -->




<!-- INFO-6
			============================================= -->
<section id="info-6" class="bg-blue info-section division">


	<!-- TEXT BLOCK -->
	<div class="container">
		<div class="row d-flex align-items-center">
			<div class="col-lg-6 offset-lg-6">
				<div class="txt-block pc-30 white-color wow fadeInUp" data-wow-delay="0.4s">

					<!-- Section ID -->
					<span class="section-id id-color">Qualified Doctors</span>

					<!-- Title -->
					<h3 class="h3-md">Group of Certified and Experienced Doctors</h3>

					<!-- CONTENT BOX #1 -->
					<div class="box-list">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

					<!-- CONTENT BOX #2 -->
					<div class="box-list">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

					<!-- CONTENT BOX #3 -->
					<div class="box-list">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

					<!-- Button -->
					<a href="{{ route('website.doctors') }}" class="btn btn-tra-white blue-hover mt-25">Meet The Doctors</a>

				</div>
			</div>
		</div> <!-- End row -->
	</div> <!-- END TEXT BLOCK -->


	<!-- INFO-6 IMAGE -->
	<div class="info-6-img text-center"></div>


</section> <!-- END INFO-6 -->




<!-- TABS-1
			============================================= -->
<section id="tabs-1" class="wide-100 tabs-section division">
	<div class="container">
		<div class="row">
			<div class="col-md-12">


				@php
					$departmentTabs = [
						['name' => 'OPD', 'icon' => 'flaticon-083-stethoscope', 'image' => 'medical_complex_700x700.jpg'],
						['name' => 'Medicine dental surgery', 'icon' => 'flaticon-047-head', 'image' => 'cosmetic_dentistry_800x600.jpg'],
						['name' => 'General Medicine', 'icon' => 'flaticon-015-blood-donation-1', 'image' => 'cardiology_700x700.jpg'],
						['name' => 'Surgery', 'icon' => 'flaticon-060-cardiogram-4', 'image' => 'cardiology_700x700.jpg'],
						['name' => 'X-Ray', 'icon' => 'flaticon-048-lungs', 'image' => 'x-ray_700x700.jpg'],
						['name' => 'IPD', 'icon' => 'flaticon-031-scanner', 'image' => 'emergency_help_700x700.jpg'],
					];
				@endphp

				<!-- TABS NAVIGATION -->
				<div id="tabs-nav" class="list-group text-center">
					<ul class="nav nav-pills" id="pills-tab" role="tablist">

						@foreach($departmentTabs as $i => $tab)
						<li class="nav-item icon-xs">
							<a class="nav-link {{ $i === 0 ? 'active' : '' }}" id="tab{{ $i + 1 }}-list" data-toggle="pill" href="#tab-{{ $i + 1 }}" role="tab"
								aria-controls="tab-{{ $i + 1 }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">
								<span class="{{ $tab['icon'] }}"></span> {{ $tab['name'] }}
							</a>
						</li>
						@endforeach

					</ul>

				</div> <!-- END TABS NAVIGATION -->


				<!-- TABS CONTENT -->
				<div class="tab-content" id="pills-tabContent">


					@foreach($departmentTabs as $i => $tab)
					<!-- TAB CONTENT -->
					<div class="tab-pane fade {{ $i === 0 ? 'show active' : '' }}" id="tab-{{ $i + 1 }}" role="tabpanel" aria-labelledby="tab{{ $i + 1 }}-list">
						<div class="row d-flex align-items-center">


							<!-- TAB IMAGE -->
							<div class="col-lg-6">
								<div class="tab-img">
									<img class="img-fluid" src="{{ asset('website/assets/images/' . $tab['image']) }}" alt="{{ $tab['name'] }}">
								</div>
							</div>


							<!-- TAB TEXT -->
							<div class="col-lg-6">
								<div class="txt-block pc-30">

									<!-- Title -->
									<h3 class="h3-md steelblue-color">{{ $tab['name'] }}</h3>

									<!-- Text -->
									<p class="mb-30">We provide comprehensive healthcare solutions tailored to your
										needs. Our dedicated team of medical professionals uses state-of-the-art
										technology to ensure the best possible outcomes for our patients.</p>

									<!-- Options List -->
									<div class="row">

										<div class="col-xl-6">

											<!-- Option #1 -->
											<div class="box-list">
												<div class="box-list-icon blue-color"><i
														class="fas fa-angle-double-right"></i></div>
												<p class="p-sm">We provide comprehensive healthcare solutions tailored
													to your needs. Our dedicated team of medical professionals uses
													state-of-the-art technology to ensure the best possible outcomes for
													our patients.</p>
											</div>

											<!-- Option #2 -->
											<div class="box-list">
												<div class="box-list-icon blue-color"><i
														class="fas fa-angle-double-right"></i></div>
												<p class="p-sm">Dedicated to Your Health</p>
											</div>

											<!-- Option  #3 -->
											<div class="box-list">
												<div class="box-list-icon blue-color"><i
														class="fas fa-angle-double-right"></i></div>
												<p class="p-sm">Dedicated to Your Health</p>
											</div>

										</div>

										<div class="col-xl-6">

											<!-- Option #4 -->
											<div class="box-list">
												<div class="box-list-icon blue-color"><i
														class="fas fa-angle-double-right"></i></div>
												<p class="p-sm">We provide comprehensive healthcare solutions tailored
													to your needs. Our dedicated team of medical professionals uses
													state-of-the-art technology to ensure the best possible outcomes for
													our patients.</p>
											</div>

											<!-- Option #5 -->
											<div class="box-list">
												<div class="box-list-icon blue-color"><i
														class="fas fa-angle-double-right"></i></div>
												<p class="p-sm">Dedicated to Your Health</p>
											</div>

											<!-- Option #6 -->
											<div class="box-list">
												<div class="box-list-icon blue-color"><i
														class="fas fa-angle-double-right"></i></div>
												<p class="p-sm">Dedicated to Your Health</p>
											</div>

										</div>

									</div> <!-- End Options List -->

									<!-- Button -->
									<a href="#" class="btn btn-blue blue-hover mt-30">View More Details</a>

								</div>
							</div> <!-- END TAB TEXT -->


						</div>
					</div> <!-- END TAB CONTENT -->
					@endforeach




				</div> <!-- END TABS CONTENT -->


			</div>
		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- END TABS-1 -->




<!-- TESTIMONIALS-2
			============================================= -->
<section id="reviews-2" class="bg-lightgrey wide-100 reviews-section division">
	<div class="container">


		<!-- SECTION TITLE -->
		<div class="row">
			<div class="col-lg-10 offset-lg-1 section-title">

				<!-- Title 	-->
				<h3 class="h3-md steelblue-color">What Our Patients Say</h3>

				<!-- Text -->
				<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical
					professionals uses state-of-the-art technology to ensure the best possible outcomes for our
					patients.</p>

			</div>
		</div> <!-- END SECTION TITLE -->


		<!-- TESTIMONIALS CONTENT -->
		<div class="row">
			<div class="col-md-12">
				<div class="owl-carousel owl-theme reviews-holder">


					<!-- TESTIMONIAL #1 -->
					<div class="review-2">
						<div class="review-txt text-center">

							<!-- Quote -->
							<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

							<!-- Testimonial Text -->
							<p>The facilities here are truly world-class. The doctors were very patient and listened to all my concerns. Highly recommended for full body checkups and regular health checkings.</p>

							<!-- Testimonial Author -->
							<div class="review-author">
								<h5 class="h5-sm">Rahul Sharma</h5>
								<span>Software Engineer</span>
							</div>

						</div>
					</div> <!--END  TESTIMONIAL #1 -->


					<!-- TESTIMONIAL #2 -->
					<div class="review-2">
						<div class="review-txt text-center">

							<!-- Quote -->
							<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

							<!-- Testimonial Text -->
							<p>I visited the hospital for my daughter's treatment. The pediatric department is excellent and the staff is very caring. We always feel safe in their expert hands.</p>

							<!-- Testimonial Author -->
							<div class="review-author">
								<h5 class="h5-sm">Priya Patel</h5>
								<span>Teacher</span>
							</div>

						</div>
					</div> <!-- END TESTIMONIAL #2 -->


					<!-- TESTIMONIAL #3 -->
					<div class="review-2">
						<div class="review-txt text-center">

							<!-- Quote -->
							<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

							<!-- Testimonial Text -->
							<p>Getting an MRI was always scary for me, but the technicians made the entire process so comfortable and smooth. Excellent diagnostic service and quick delivery of reports.</p>

							<!-- Testimonial Author -->
							<div class="review-author">
								<h5 class="h5-sm">Amit Desai</h5>
								<span>Business Owner</span>
							</div>

						</div>
					</div> <!-- END TESTIMONIAL #3 -->


					<!-- TESTIMONIAL #4 -->
					<div class="review-2">
						<div class="review-txt text-center">

							<!-- Quote -->
							<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

							<!-- Testimonial Text -->
							<p>The pharmacy delivery was very quick. The interface makes it super easy to order medicines and track lab results. It is truly a one-stop healthcare solution for my whole family.</p>

							<!-- Testimonial Author -->
							<div class="review-author">
								<h5 class="h5-sm">Sneha Reddy</h5>
								<span>Marketing Manager</span>
							</div>

						</div>
					</div> <!-- END TESTIMONIAL #4 -->


					<!-- TESTIMONIAL #5 -->
					<div class="review-2">
						<div class="review-txt text-center">

							<!-- Quote -->
							<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

							<!-- Testimonial Text -->
							<p>I appreciate the cleanliness and the professional approach of the staff. Truly the best healthcare experience in the city. Thank you for the outstanding care and constant support.</p>

							<!-- Testimonial Author -->
							<div class="review-author">
								<h5 class="h5-sm">Vikram Singh</h5>
								<span>Architect</span>
							</div>

						</div>
					</div> <!-- END TESTIMONIAL #5 -->


					<!-- TESTIMONIAL #6 -->
					<div class="review-2">
						<div class="review-txt text-center">

							<!-- Quote -->
							<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

							<!-- Testimonial Text -->
							<p>Booking an appointment was seamless. The cardiologist was very thorough in explaining the test results and gave practical advice for managing my lifestyle efficiently.</p>

							<!-- Testimonial Author -->
							<div class="review-author">
								<h5 class="h5-sm">Anjali Gupta</h5>
								<span>Homemaker</span>
							</div>

						</div>
					</div> <!-- END TESTIMONIAL #6 -->


					<!-- TESTIMONIAL #7 -->
					<div class="review-2">
						<div class="review-txt text-center">

							<!-- Quote -->
							<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

							<!-- Testimonial Text -->
							<p>The nursing staff is incredibly kind and attentive. I felt very well taken care of during my brief stay. They maintained high hygiene standards the entire time.</p>

							<!-- Testimonial Author -->
							<div class="review-author">
								<h5 class="h5-sm">Manoj Kumar</h5>
								<span>Bank Manager</span>
							</div>

						</div>
					</div> <!-- END TESTIMONIAL #7 -->


					<!-- TESTIMONIAL #8 -->
					<div class="review-2">
						<div class="review-txt text-center">

							<!-- Quote -->
							<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

							<!-- Testimonial Text -->
							<p>Fast lab reports and excellent consultation. They respect your time and provide top-notch medical advice directly. It was a very pleasant hospital visit overall.</p>

							<!-- Testimonial Author -->
							<div class="review-author">
								<h5 class="h5-sm">Neha Joshi</h5>
								<span>Graphic Designer</span>
							</div>

						</div>
					</div> <!-- END TESTIMONIAL #8 -->


					<!-- TESTIMONIAL #9-->
					<div class="review-2">
						<div class="review-txt text-center">

							<!-- Quote -->
							<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

							<!-- Testimonial Text -->
							<p>A very reliable hospital equipped with modern machines. The emergency response was prompt and lifesaving. I cannot thank the dedicated team over there enough.</p>

							<!-- Testimonial Author -->
							<div class="review-author">
								<h5 class="h5-sm">Sanjay Verma</h5>
								<span>Patient</span>
							</div>

						</div>
					</div> <!-- END TESTIMONIAL #9 -->


				</div>
			</div>
		</div> <!-- END TESTIMONIALS CONTENT -->


	</div> <!-- End container -->
</section> <!-- END TESTIMONIALS-2 -->






<!-- BANNER-7
			============================================= -->
<section id="banner-7" class="bg-fixed banner-section division">
	<div class="container white-color">
		<div class="row d-flex align-items-center">


			<!-- BANNER TEXT -->
			<div class="col-md-8 col-lg-6 col-xl-5">
				<div class="banner-txt wow fadeInUp" data-wow-delay="0.4s">

					<!-- Title  -->
					<h2 class="h2-xs">Highest Quality Medical Treatment</h2>

					<!-- Text -->
					<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
						medical professionals uses state-of-the-art technology to ensure the best possible outcomes for
						our patients.</p>

					<!-- Button -->
					<a href="#" class="btn btn-blue tra-white-hover mt-20">Free Consultation</a>

				</div>
			</div> <!-- END BANNER TEXT -->


		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- END BANNER-7 -->




<!-- VIDEO-2
			============================================= -->
<section id="video-2" class="wide-60 video-section division">
	<div class="container">
		<div class="row d-flex align-items-center">


			<!-- VIDEO LINK -->
			<div class="col-md-6">
				<div class="video-preview mb-40 text-center wow fadeInUp" data-wow-delay="0.6s">

					<!-- Change the link HERE!!! -->


						<!-- Preview -->
						<img class="img-fluid" src="{{ asset('website/assets/images/video-1.png') }}" alt="video-photo">

					</a>

				</div>
			</div> <!-- END VIDEO LINK -->


			<!-- VIDEO TEXT -->
			<div class="col-md-6">
				<div class="txt-block pc-30 mb-40 wow fadeInUp" data-wow-delay="0.4s">

					<!-- Section ID -->
					<span class="section-id blue-color">Modern Medicine</span>

					<!-- Title -->
					<h3 class="h3-md steelblue-color">Better Technologies for Better Healthcare</h3>

					<!-- CONTENT BOX #1 -->
					<div class="box-list m-top-15">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

					<!-- CONTENT BOX #2 -->
					<div class="box-list">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

					<!-- CONTENT BOX #3 -->
					<div class="box-list">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

				</div>
			</div>


		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- END VIDEO-2 -->




<!-- ABOUT-6
			============================================= -->
<section id="about-6" class="pt-100 about-section division">
	<div class="container">
		<div class="row d-flex align-items-center">


			<!-- TEXT BLOCK -->
			<div class="col-lg-6">
				<div class="txt-block pc-30 wow fadeInUp" data-wow-delay="0.4s">

					<!-- Section ID -->
					<span class="section-id blue-color">Highest Quality Care</span>

					<!-- Title -->
					<h3 class="h3-md steelblue-color">Saraswati Hospital is the Best Health Care Website</h3>

					<!-- CONTENT BOX #1 -->
					<div class="box-list">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

					<!-- CONTENT BOX #2 -->
					<div class="box-list">
						<div class="box-list-icon"><i class="fas fa-genderless"></i></div>
						<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of
							medical professionals uses state-of-the-art technology to ensure the best possible outcomes
							for our patients.</p>
					</div>

					<!-- Button -->
					<a href="#" class="btn btn-blue blue-hover mt-25">Who We Are</a>

				</div>
			</div> <!-- END TEXT BLOCK -->


			<!-- IMAGE BLOCK -->
			<div class="col-lg-6">
				<div class="about-img text-center wow fadeInUp" data-wow-delay="0.6s">
					<img class="img-fluid" src="{{ asset('website/assets/images/image-02.png') }}" alt="about-image">
				</div>
			</div>


		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- END ABOUT-6 -->




<!-- FOOTER-1
			============================================= -->



@include('website::partials.footer')

<script>
	$(document).ready(function() {
		var dtPicker = $('#datetimepicker');
		var doctorSelect = $('select[name="doctor_id"]');
		var dateInput = $('input[name="appointment_date"]');
		var timeInput = $('select[name="appointment_time"]');

		// Initially disable date and time until doctor is selected
		dateInput.prop('disabled', true);
		timeInput.prop('disabled', true);

		function initPicker(allowedDays) {
			var dayMap = {
				'Sunday': 0,
				'Monday': 1,
				'Tuesday': 2,
				'Wednesday': 3,
				'Thursday': 4,
				'Friday': 5,
				'Saturday': 6
			};

			var activeDays = allowedDays.map(day => dayMap[day]);
			var disabledWeekDays = [0, 1, 2, 3, 4, 5, 6].filter(d => !activeDays.includes(d));

			dateInput.prop('disabled', false);

			// Destroy and re-init to apply new disabled days
			dtPicker.datetimepicker('destroy');
			dtPicker.datetimepicker({
				timepicker: false,
				format: 'Y-m-d',
				minDate: 0,
				maxDate: '+1970/01/11', // roughly 10 days from now
				disabledWeekDays: disabledWeekDays,
				scrollMonth: false,
				scrollInput: false,
				onSelectDate: function(ct, $i) {
					var selectedDate = $i.val();
					loadSlots(selectedDate);
				}
			});
		}

		function loadSlots(date) {
			var doctorId = doctorSelect.val();
			if (doctorId && date) {
				timeInput.prop('disabled', true).html('<option value="">Loading slots...</option>');
				$.get('/doctors/' + doctorId + '/slots?date=' + date, function(response) {
					if (response.status === 'success') {
						var options = '<option value="">Select Time Slot</option>';
						response.data.forEach(function(slot) {
							var disabled = !slot.available ? 'disabled' : '';
							var label = slot.time + (!slot.available ? ' (Booked)' : '');
							options += '<option value="' + slot.time + '" ' + disabled + '>' + label + '</option>';
						});
						timeInput.prop('disabled', false).html(options);
					} else {
						timeInput.html('<option value="">Error loading slots</option>');
					}
				});
			}
		}

		doctorSelect.on('change', function() {
			var doctorId = $(this).val();
			if (doctorId) {
				$.get('/doctors/' + doctorId + '/availability', function(response) {
					if (response.status === 'success') {
						var allowedDays = response.data.map(s => s.day_of_week);
						initPicker(allowedDays);
					}
				});
			} else {
				dateInput.val('').prop('disabled', true);
				timeInput.val('').prop('disabled', true).html('<option value="">Select Time Slot</option>');
			}
		});

		// Trigger change if doctor is already selected
		if (doctorSelect.val()) {
			doctorSelect.trigger('change');
		}
	});
</script>