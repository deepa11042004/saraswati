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
							<li class="breadcrumb-item active" aria-current="page">Delete Account</li>
						</ol>
					</nav>

					<!-- Title -->
					<h4 class="h4-sm steelblue-color">Delete Account</h4>

				</div>
			</div>
		</div> <!-- End row -->
	</div> <!-- End container -->
</div> <!-- END BREADCRUMB -->


<!-- DELETE ACCOUNT PAGE
============================================= -->
<section id="delete-account-page" class="wide-80 delete-account-section division">
	<div class="container">
		<div class="row">
			<div class="col-lg-10 offset-lg-1">
				<div class="txt-block">

					<!-- Intro -->
					<h4 class="h4-sm steelblue-color">Request Account Deletion</h4>
					<p class="p-lg">If you no longer wish to use {{ config('website.name') }}, you can request the
						deletion of your account and the personal data associated with it.</p>

					<!-- How to request -->
					<h4 class="h4-sm steelblue-color mt-35">How to Request Deletion</h4>
					<p>Users can request deletion of their {{ config('website.name') }} account by emailing
						<a href="mailto:saraswatihospitalynr@gmail.com">saraswatihospitalynr@gmail.com</a>.</p>

					<!-- What happens -->
					<h4 class="h4-sm steelblue-color mt-35">What Happens Next</h4>
					<p>We will delete the account and associated personal data within <strong>7 working days</strong>,
						except data we are legally required to retain.</p>

					<!-- Note -->
					<p class="p-sm grey-color mt-25">Please send your request from the email address registered with your
						account so we can verify your identity. Certain records, such as those required for medical,
						legal, or regulatory compliance, may be retained as permitted by law.</p>

				</div>
			</div>
		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- END DELETE ACCOUNT PAGE -->


@include('website::partials.footer')
