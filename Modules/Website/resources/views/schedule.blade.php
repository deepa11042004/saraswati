
$extra_css = '<link href="{{ asset('website/assets/css/timetable.css') }}" rel="stylesheet">';
$extra_js = '<script src="{{ asset('website/assets/js/timetable.js') }}"></script>';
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
							<li class="breadcrumb-item active" aria-current="page">Timetable</li>
						</ol>
					</nav>

					<!-- Title -->
					<h4 class="h4-sm steelblue-color">Timetable</h4>

				</div>
			</div>
		</div> <!-- End row -->
	</div> <!-- End container -->
</div> <!-- END BREADCRUMB -->




<!-- SCHEDULE TIMETABLE
			============================================= -->
<div id="timetable-page" class="timetable-section division">
	<div class="container">
		<div class="row">
			<div class="col-md-12">

				<!-- TIMETABLE	-->
				<div class="cd-schedule loading">

					<!-- Timeline -->
					<div class="timeline">
						<ul>
							<li><span>09:00</span></li>
							<li><span>09:30</span></li>
							<li><span>10:00</span></li>
							<li><span>10:30</span></li>
							<li><span>11:00</span></li>
							<li><span>11:30</span></li>
							<li><span>12:00</span></li>
							<li><span>12:30</span></li>
							<li><span>13:00</span></li>
							<li><span>13:30</span></li>
							<li><span>14:00</span></li>
							<li><span>14:30</span></li>
							<li><span>15:00</span></li>
							<li><span>15:30</span></li>
							<li><span>16:00</span></li>
							<li><span>16:30</span></li>
							<li><span>17:00</span></li>
							<li><span>17:30</span></li>
							<li><span>18:00</span></li>
							<li><span>18:30</span></li>
							<li><span>19:00</span></li>
						</ul>
					</div> <!-- End Timeline -->


					<!-- Events -->
					<div class="events">
						<ul>
							@foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
								@if(isset($schedules[$day]))
								<li class="events-group">
									<div class="top-info"><span>{{ $day }}</span></div>

									<ul>
										@foreach($schedules[$day] as $s)
										<li class="single-event" data-start="{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }}" data-end="{{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}" data-event="event-{{ ($loop->index % 8) + 1 }}">
											<div class="event-info">
												<em class="event-name">{{ $s->service_name ?? ($s->department->name ?? 'General Care') }}</em>
												<em class="event-name event-doctor">Dr. {{ $s->doctor->name }}</em>
												<em class="event-name event-room">{{ $s->room_number ?? 'OPD' }}</em>
											</div>
										</li>
										@endforeach
									</ul>
								</li>
								@endif
							@endforeach
						</ul>
					</div> <!-- End Events -->


				</div> <!-- END TIMETABLE	-->


			</div>
		</div> <!-- End row -->
	</div> <!-- End container -->
</div> <!-- END SCHEDULE TIMETABLE -->




<!-- FOOTER-1
			============================================= -->

@include('website::partials.footer')
