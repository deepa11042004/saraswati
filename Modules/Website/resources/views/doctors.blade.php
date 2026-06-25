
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
								    	<li class="breadcrumb-item"><a href="#">Home</a></li>
								    	<li class="breadcrumb-item active" aria-current="page">Meet the Doctors</li>
								  	</ol>
								</nav>

								<!-- Title -->
								<h4 class="h4-sm steelblue-color">Meet the Doctors</h4>

							</div>
						</div>
					</div>  <!-- End row -->	
				</div>	<!-- End container -->		
			</div>	<!-- END BREADCRUMB -->	




			<!-- DOCTORS-3
			============================================= -->
			<section id="doctors-3" class="bg-lightgrey wide-60 doctors-section division">
				<div class="container">
					<div class="row">


						<!-- DOCTOR LOOP -->
						@forelse($doctors as $doctor)
						<div class="col-md-6 col-lg-4 mb-4">
							<div class="doctor-2">	
								<!-- Doctor Photo -->
								<div class="hover-overlay" style="height: 350px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8f9fa;"> 
									@if($doctor->photo)
										<img class="img-fluid" src="{{ $doctor->photo }}" alt="doctor-foto" style="min-height: 100%; min-width: 100%; object-fit: cover;">	
									@else
										<img class="img-fluid" src="{{ asset('website/assets/images/doctor-1.jpg') }}" alt="doctor-foto" style="min-height: 100%; min-width: 100%; object-fit: cover;">
									@endif
								</div>								
														
								<!-- Doctor Meta -->		
								<div class="doctor-meta text-center mt-3">
									<h5 class="h5-md blue-color mb-1">{{ $doctor->name }} {{ $doctor->title }}</h5>
									<span class="d-block mb-3">{{ $doctor->specialization }} {{ $doctor->department ? '- (' . $doctor->department->name . ')' : '' }}</span>

									<!-- Buttons -->
									<div class="d-flex justify-content-center mt-3">
										<a class="btn btn-sm btn-blue mr-2" href="{{ route('website.doctor-profile', ['doctor' => $doctor->id]) }}" title="">View Profile</a>
										<a class="btn btn-sm btn-blue ml-2" href="{{ route('website.appointment', ['doctor_id' => $doctor->id]) }}" title="">Book Appointment</a>
									</div>
								</div>	
							</div>								
						</div>	
						@empty
						<div class="col-12 text-center">
							<p>No doctors found.</p>
						</div>
						@endforelse
						<!-- END DOCTOR LOOP -->


					</div>	    <!-- End row -->
				</div>	   <!-- End container -->
			</section>	<!-- END DOCTORS-3 -->




			<!-- STATISTIC-1
			============================================= -->
			<div id="statistic-1" class="bg-scroll statistic-section division">
				<div class="container white-color">
					<div class="row">


						<!-- STATISTIC BLOCK #1 -->
						<div class="col-md-6 col-lg-3">						
							<div class="statistic-block icon-lg wow fadeInUp" data-wow-delay="0.4s">

								<!-- Icon  -->
								<span class="flaticon-062-cardiogram-3"></span>

								<!-- Text -->
								<h5 class="statistic-number">9,<span class="count-element">632</span></h5>
								<p class="txt-400">Happy Patients</p>																			
													
							</div>								
						</div>


						<!-- STATISTIC BLOCK #2 -->
						<div class="col-md-6 col-lg-3">								
							<div class="statistic-block icon-lg wow fadeInUp" data-wow-delay="0.6s">

								<!-- Icon  -->
								<span class="flaticon-137-doctor"></span>

								<!-- Text -->
								<h5 class="statistic-number"><span class="count-element">178</span></h5>	
								<p class="txt-400">Qualified Doctors</p>										
																		
							</div>							
						</div>


						<!-- STATISTIC BLOCK #3 -->
						<div class="col-md-6 col-lg-3">					
							<div class="statistic-block icon-lg wow fadeInUp" data-wow-delay="0.8s">	

								<!-- Icon  -->
								<span class="flaticon-065-hospital-bed"></span>

								<!-- Text -->
								<h5 class="statistic-number"><span class="count-element">864</span></h5>
								<p class="txt-400">Hospital Rooms</p>									

							</div>						
						</div>
					

						<!-- STATISTIC BLOCK #4 -->
						<div class="col-md-6 col-lg-3">						
							<div class="statistic-block icon-lg wow fadeInUp" data-wow-delay="1s">	

								<!-- Icon  -->
								<span class="flaticon-040-placeholder"></span>

								<!-- Text -->	
								<h5 class="statistic-number"><span class="count-element">473</span></h5>
								<p class="txt-400">Local Partners</p>				
								
							</div>						
						</div>


					</div>  <!-- End row -->
				</div>	 <!-- End container -->		
			</div>	 <!-- END STATISTIC-1 -->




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
							<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>
										
						</div> 
					</div>	 <!-- END SECTION TITLE -->
				
					
					<!-- TESTIMONIALS CONTENT -->
					<div class="row">
						<div class="col-md-12">					
							<div class="owl-carousel owl-theme reviews-holder">

						
								<!-- TESTIMONIAL #1 -->
								<div class="review-2">
									<div class="review-txt text-center">

										<!-- Quote -->
										<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>	

										<!-- Author Avatar -->
										<div class="testimonial-avatar">
											<img src="{{ asset('website/assets/images/review-author-1.jpg') }}" alt="testimonial-avatar">
										</div>
																
										<!-- Testimonial Text -->
										<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>	

										<!-- Testimonial Author -->
										<div class="review-author">
											<h5 class="h5-sm">Scott Boxer</h5>	
											<span>Programmer</span>	
										</div>							
																
									</div>						
								</div>	<!--END  TESTIMONIAL #1 -->
						
						
								<!-- TESTIMONIAL #2 -->
								<div class="review-2">
									<div class="review-txt text-center">

										<!-- Quote -->
										<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>	

										<!-- Author Avatar -->
										<div class="testimonial-avatar">
											<img src="{{ asset('website/assets/images/review-author-2.jpg') }}" alt="testimonial-avatar">
										</div>
																
										<!-- Testimonial Text -->
										<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>										

										<!-- Testimonial Author -->
										<div class="review-author">
											<h5 class="h5-sm">Penelopa Peterson</h5>	
											<span>Project Manager</span>	
										</div>

									</div>						
								</div>	<!-- END TESTIMONIAL #2 -->
						
						
								<!-- TESTIMONIAL #3 -->
								<div class="review-2">
									<div class="review-txt text-center">

										<!-- Quote -->
										<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>	

										<!-- Author Avatar -->
										<div class="testimonial-avatar">
											<img src="{{ asset('website/assets/images/review-author-3.jpg') }}" alt="testimonial-avatar">
										</div>
																
										<!-- Testimonial Text -->
										<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

										<!-- Testimonial Author -->
										<div class="review-author">
											<h5 class="h5-sm">M.Scanlon</h5>	
											<span>Photographer</span>	
										</div>

									</div>						
								</div>	<!-- END TESTIMONIAL #3 -->


								<!-- TESTIMONIAL #4 -->
								<div class="review-2">
									<div class="review-txt text-center">

										<!-- Quote -->
										<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

										<!-- Author Avatar -->
										<div class="testimonial-avatar">
											<img src="{{ asset('website/assets/images/review-author-4.jpg') }}" alt="testimonial-avatar">
										</div>	
																
										<!-- Testimonial Text -->
										<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

										<!-- Testimonial Author -->
										<div class="review-author">
											<h5 class="h5-sm">Jeremy Kruse</h5>	
											<span>Graphic Designer</span>	
										</div>
					
									</div>						
								</div>	<!-- END TESTIMONIAL #4 -->
								
								
								<!-- TESTIMONIAL #5 -->
								<div class="review-2">
									<div class="review-txt text-center">

										<!-- Quote -->
										<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>	

										<!-- Author Avatar -->
										<div class="testimonial-avatar">
											<img src="{{ asset('website/assets/images/review-author-5.jpg') }}" alt="testimonial-avatar">
										</div>
																
										<!-- Testimonial Text -->
										<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

										<!-- Testimonial Author -->
										<div class="review-author">
											<h5 class="h5-sm">Evelyn Martinez</h5>	
											<span>Senior UX/UI Designer</span>	
										</div>						
																
									</div>						
								</div>	<!-- END TESTIMONIAL #5 -->
								
								
								<!-- TESTIMONIAL #6 -->
								<div class="review-2">
									<div class="review-txt text-center">

										<!-- Quote -->
										<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

										<!-- Author Avatar -->
										<div class="testimonial-avatar">
											<img src="{{ asset('website/assets/images/review-author-6.jpg') }}" alt="testimonial-avatar">
										</div>	
																
										<!-- Testimonial Text -->
										<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

										<!-- Testimonial Author -->
										<div class="review-author">
											<h5 class="h5-sm">Dan Hodges</h5>	
											<span>Internet Surfer</span>	
										</div>

									</div>						
								</div>	<!-- END TESTIMONIAL #6 -->
								
								
								<!-- TESTIMONIAL #7 -->
								<div class="review-2">
									<div class="review-txt text-center">

										<!-- Quote -->
										<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>	

										<!-- Author Avatar -->
										<div class="testimonial-avatar">
											<img src="{{ asset('website/assets/images/review-author-7.jpg') }}" alt="testimonial-avatar">
										</div>
																
										<!-- Testimonial Text -->
										<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

										<!-- Testimonial Author -->
										<div class="review-author">
											<h5 class="h5-sm">Isabel M.</h5>	
											<span>SEO Manager</span>	
										</div>

									</div>						
								</div>	<!-- END TESTIMONIAL #7 -->


								<!-- TESTIMONIAL #8 -->
								<div class="review-2">
									<div class="review-txt text-center">

										<!-- Quote -->
										<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>	

										<!-- Author Avatar -->
										<div class="testimonial-avatar">
											<img src="{{ asset('website/assets/images/review-author-8.jpg') }}" alt="testimonial-avatar">
										</div>
																
										<!-- Testimonial Text -->
										<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

										<!-- Testimonial Author -->
										<div class="review-author">
											<h5 class="h5-sm">Alex Ross</h5>	
											<span>Patient</span>	
										</div>							
																
									</div>						
								</div>	<!-- END TESTIMONIAL #8 -->


								<!-- TESTIMONIAL #9-->
								<div class="review-2">
									<div class="review-txt text-center">

										<!-- Quote -->
										<div class="quote"><img src="{{ asset('website/assets/images/quote.png') }}" alt="quote-img"></div>

										<!-- Author Avatar -->
										<div class="testimonial-avatar">
											<img src="{{ asset('website/assets/images/review-author-9.jpg') }}" alt="testimonial-avatar">
										</div>	
																
										<!-- Testimonial Text -->
										<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

										<!-- Testimonial Author -->
										<div class="review-author">
											<h5 class="h5-sm">Alisa Milano</h5>	
											<span>Housewife</span>	
										</div>
						
									</div>						
								</div>	<!-- END TESTIMONIAL #9 -->

							
							</div>
						</div>									
					</div>	<!-- END TESTIMONIALS CONTENT --> 
							
						
				</div>	   <!-- End container -->
			</section>	 <!-- END TESTIMONIALS-2 -->


	

			<!-- FOOTER-1
			============================================= -->
			
@include('website::partials.footer')
