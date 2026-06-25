@include('website::partials.header')

<div id="breadcrumb" class="division">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="breadcrumb-holder">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Pharmacy</li>
                        </ol>
                    </nav>
                    <h4 class="h4-sm steelblue-color">Pharmacy Request</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="wide-60 contacts-section division">
    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <h4 class="h4-md steelblue-color">Pharmacy Service</h4>
                <p>All medicines are available with maximum discount. Upload your prescription and our team will contact you soon.</p>
                <ul class="list-group">
                    <li class="list-group-item">Immediate processing for uploaded prescriptions</li>
                    <li class="list-group-item">Great discounts on branded and generic medicines</li>
                    <li class="list-group-item">Payment and delivery options available</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <div class="form-holder mb-40">
                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    @if($errors->any())<div class="alert alert-danger">
                        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>@endif
                    <form method="POST" action="{{ route('website.pharmacy.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Name*" required></div>
                        <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Email*" required></div>
                        <div class="mb-2"><input type="text" name="phone" class="form-control" placeholder="Phone*" required></div>
                        <div class="mb-2"><textarea name="items" class="form-control" rows="4" placeholder="List of medicine/item requirements"></textarea></div>
                        <div class="mb-2"><textarea name="notes" class="form-control" rows="3" placeholder="Additional notes"></textarea></div>
                        <div class="mb-2"><label>Prescription (optional)</label><input type="file" name="prescription" class="form-control" accept=".jpg,.jpeg,.png,.pdf"></div>
                        <button type="submit" class="btn btn-blue blue-hover">Submit Pharmacy Request</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@include('website::partials.footer')