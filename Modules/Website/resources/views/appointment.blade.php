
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
								    	<li class="breadcrumb-item active" aria-current="page">Appointment</li>
								  	</ol>
								</nav>

								<!-- Title -->
								<h4 class="h4-sm steelblue-color">Appointment</h4>

							</div>
						</div>
					</div>  <!-- End row -->	
				</div>	<!-- End container -->		
			</div>	<!-- END BREADCRUMB -->	




			<!-- APPOINTMENT PAGE
			============================================= -->
			<div id="appointment-page" class="wide-60 appointment-page-section division">
				<div class="container">
				 	<div class="row">


				 		<!-- SERVICE DETAILS -->
				 		<div class="col-lg-8">
				 			<div class="txt-block pr-30">

				 				<!-- Title -->
								<h3 class="h3-md steelblue-color">Book an Appointment</h3>

								<!-- Text -->
								<p>We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

								<!-- APPOINTMENT FORM -->
								<div id="appointment-form-holder" class="text-center">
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

									<form name="appointmentform" class="row appointment-form" action="{{ route('website.appointment.store') }}" method="POST">
										@csrf

										<!-- Form Select -->
						                <div id="input-department" class="col-md-12 input-department">
						                    <select id="inlineFormCustomSelect1" name="department_id" class="custom-select department" required="">
						                        <option value="">Select Department</option>  
												@foreach($departments as $department)
						                      		<option value="{{ $department->id }}">{{ $department->name }}</option>
												@endforeach
						                    </select>
						                </div>

						                <div id="input-doctor" class="col-md-12 input-doctor">
						                    <select id="inlineFormCustomSelect2" name="doctor_id" class="custom-select doctor" required="">
						                        <option value="">Select Doctor</option>
												@foreach($doctors as $doctor)
						                      		<option value="{{ $doctor->id }}" {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }} ({{ $doctor->specialization ?? $doctor->department->name ?? '' }})</option>
												@endforeach
						                    </select>
						                </div>

						                <!-- Contact Form Input -->
						                <div id="input-date" class="col-lg-12">
						                	<input id="datetimepicker" type="text" name="appointment_date" class="form-control date" placeholder="Appointment Date" required=""> 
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
						                	<textarea class="form-control message" name="message" rows="6" placeholder="Your Message ..."></textarea>
						                </div> 
						                                            
						                <!-- Contact Form Button -->
						                <div class="col-lg-12 form-btn">  
						                	<button type="submit" class="btn btn-blue blue-hover submit">Request an Appointment</button> 
						                </div>
						                                                              
						                <!-- Contact Form Message -->
						                <div class="col-lg-12 appointment-form-msg text-center">
						                	<div class="sending-msg"><span class="loading"></span></div>
						                </div>  
					                                              
					                </form> 

								</div>	<!-- END APPOINTMENT FORM -->

								<!-- Text -->
								<p class="p-sm grey-color mb-30">We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>
								
				 				
				 			</div>
				 		</div>	<!-- END SERVICE DETAILS -->


				 		<!-- SIDEBAR -->
						<aside id="sidebar" class="col-lg-4">


							<!-- TEXT WIDGET -->						
							<div id="txt-widget" class="sidebar-div mb-50">
										
								<!-- Title -->
								<h5 class="h5-sm steelblue-color">The Heart Of Hospital</h5>

								<!-- Head of Hospital -->
								<div class="txt-widget-unit mb-15 clearfix d-flex align-items-center">
								
									<!-- Avatar -->
									<div class="txt-widget-avatar">
										<img src="{{ asset('website/assets/images/head-of-clinic.jpg') }}" alt="testimonial-avatar">
									</div>

									<!-- Data -->
									<div class="txt-widget-data">
										<h5 class="h5-md steelblue-color">Dr. Abhinav Chauhan</h5>	
										<span>M.D. (Consultant Physician) FICC (Cardiology) PGDDM (Diabetologist) Ex. NRCH, New Delhi AIIMS, New Delhi</span>	
										<p class="blue-color">8950177592</p>	
									</div>

								</div>	<!-- End Head of Hospital -->	
								
								<!-- Text -->
								<p class="p-sm">We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

								<!-- Button -->
								<a href="#" class="btn btn-blue blue-hover">Learn More</a>
																		
							</div>	<!-- END TEXT WIDGET -->

								
							<!-- SIDEBAR TABLE -->
							<div class="sidebar-table blue-table sidebar-div mb-50">

								<!-- Title -->
								<h5 class="h5-md">Working Time</h5>

								<!-- Text -->
								<p class="p-sm">We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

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
								<h5 class="h5-xs">Need a personal health plan?</h5>

								<!-- Text -->
								<p class="p-sm">We provide comprehensive healthcare solutions tailored to your needs. Our dedicated team of medical professionals uses state-of-the-art technology to ensure the best possible outcomes for our patients.</p>

							</div>	<!-- END SIDEBAR TABLE -->


						</aside>   <!-- END SIDEBAR -->


					</div>	<!-- End row -->	
				</div>	 <!-- End container -->
			</div>	<!-- END APPOINTMENT PAGE -->

	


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
            'Sunday': 0, 'Monday': 1, 'Tuesday': 2, 'Wednesday': 3,
            'Thursday': 4, 'Friday': 5, 'Saturday': 6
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

    // Trigger change if doctor is already selected (e.g. via URL)
    if (doctorSelect.val()) {
        doctorSelect.trigger('change');
    }
});
</script>
