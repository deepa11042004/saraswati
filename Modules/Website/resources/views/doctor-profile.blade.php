
@include('website::partials.header')





			<!-- DOCTOR BREADCRUMBS -->
			<section id="doctor-breadcrumbs" class="bg-fixed doctor-details-section division">	
				<div class="container">
					<div class="row">
						<div class="col-md-7 offset-md-5">
			 				<div class="doctor-data white-color">

			 					<!-- Name -->	
			 					<h2 class="h2-xs">{{ $doctor->name }} {{ $doctor->title }}</h2>
			 					<h5 class="h5-md">{{ $doctor->specialization }} {{ $doctor->department ? '- ' . $doctor->department->name : '' }}</h5>

							</div>
						</div>
					</div>   <!-- End row -->	
				</div>	  <!-- End container -->
			</section>	<!-- END DOCTOR BREADCRUMBS -->




			<!-- DOCTOR-1 DETAILS -->
			<section id="doctor-1-details" class="doctor-details-section division">	
				<div class="container">
					<div class="row">


						<!-- DOCTOR PHOTO -->
						<div class="col-md-5">
			 				<div class="doctor-photo mb-40">

			 					<!-- Photo -->	
			 					@if($doctor->photo)
									<img class="img-fluid" src="{{ $doctor->photo }}" alt="doctor-foto">
								@else
									<img class="img-fluid" src="{{ asset('website/assets/images/doctor-3.jpg') }}" alt="doctor-foto">
								@endif

			 					<!-- Doctor Info -->
			 					<div class="doctor-info">
									<table class="table table-striped">
										<tbody>
										    <tr>
										      	<td>Degrees</td>
										      	<td>{{ is_array($doctor->degrees) ? implode(', ', $doctor->degrees) : ($doctor->degrees ?? 'N/A') }}</td>
										    </tr>
										    <tr>
										      	<td>Areas of Expertise</td>
										      	<td><span><i class="fas fa-angle-double-right"></i> {{ $doctor->specialization }}</span></td>
										   	</tr>
										   	<tr>
										      	<td>Language(s)</td>
										      	<td>{{ is_array($doctor->languages) ? implode(', ', $doctor->languages) : ($doctor->languages ?? 'N/A') }}</td>
										   	</tr>
										   	<tr class="last-tr">
										      	<td>Work Days</td>
										      	<td>{{ is_array($doctor->work_days) ? implode(', ', $doctor->work_days) : ($doctor->work_days ?? 'N/A') }}</td>
										   	</tr>
										</tbody>
									</table>
								</div>	<!-- End Doctor Info -->

								<!-- Doctor Contacts -->	
			 					<div class="doctor-contacts text-center">
				 					<h4 class="h4-xs"><i class="fas fa-mobile-alt"></i> {{ $doctor->phone ?? 'N/A' }}</h4>
									<h4 class="h4-xs blue-color"><i class="fas fa-envelope-open-text"></i> 
										<a href="mailto:{{ $doctor->email }}" class="blue-color">{{ $doctor->email }}</a>
									</h4>
								</div>

								<!-- Buttons -->
								<div class="doctor-photo-btn text-center">
									<a href="{{ route('website.appointment', ['doctor_id' => $doctor->id]) }}" class="btn btn-md btn-blue blue-hover">Book an Appointment</a>
								</div>

			 				</div>
			 			</div>	<!-- END DOCTOR PHOTO -->


			 			<!-- DOCTOR'S BIO -->
						<div class="col-md-7">
							<div class="doctor-bio">

			 					<!-- Text -->	
						   		<p>{{ $doctor->bio ?? 'No biography available for this doctor.' }}</p>

								@if($doctor->media()->where('collection_name', 'certificates')->count() > 0)
								<!-- CERTIFICATES -->	
								<div class="certificates mt-5">
									<!-- Title -->	
									<h5 class="h5-md blue-color">Diplomas and Certificates</h5>
									<!-- Certificate Preview -->
									<div class="row">
										@foreach($doctor->media()->where('collection_name', 'certificates')->get() as $cert)
										<!-- Certificate Image -->
										<div class="col-sm-6 col-lg-4 mb-4">
											<div class="certificate-image">
												<a class="image-link" href="{{ $cert->url }}" target="_blank" title="">
													@if($cert->file_type === 'Image')
														<img class="img-fluid" src="{{ $cert->url }}" alt="certificate-image" style="max-height: 250px; object-fit: contain;">
													@else
														<div class="text-center p-4 bg-light w-100 h-100 border">
															<i class="fas fa-file-pdf fa-4x text-danger mb-2"></i>
															<br>
															<span>View PDF</span>
														</div>
													@endif
												</a>
											</div>
										</div>
										@endforeach
									</div>
								</div>	<!-- END CERTIFICATES -->
								@endif	

							</div>
						</div>	<!-- END DOCTOR BIO -->


					</div>    <!-- End row -->	
				</div>	   <!-- End container -->
			</section>  <!-- END DOCTOR-1 DETAILS -->




			<!-- TESTIMONIALS-2
			============================================= -->
			<section id="reviews-2" class="bg-lightgrey wide-100 reviews-section division">
				<div class="container">


					<!-- SECTION TITLE -->	
					<div class="row">	
						<div class="col-lg-10 offset-lg-1 section-title">		

							<!-- Title 	-->	
							<h3 class="h3-md steelblue-color">What Patients Say About Matthew</h3>	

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
