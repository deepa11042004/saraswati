@include('website::partials.header')

<div id="breadcrumb" class="division">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="breadcrumb-holder">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Lab</li>
                        </ol>
                    </nav>
                    <h4 class="h4-sm steelblue-color">Lab Test Request</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="wide-60 contacts-section division">
    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <h4 class="h4-md steelblue-color">Lab Packages (All Tests Available)</h4>
                <p>Choose from pre-built lab packages or select individual tests. Upload prescription for faster service.</p>
                <ul class="list-group">
                    @foreach($packages as $package)
                    <li class="list-group-item">
                        <strong>{{ $package['label'] }}</strong> - INR {{ number_format($package['price']) }}<br>
                        <small>{{ implode(', ', $package['tests']) }}</small>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="col-lg-6">
                <div class="form-holder mb-40">
                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    @if($errors->any())<div class="alert alert-danger">
                        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>@endif
                    <form method="POST" action="{{ route('website.lab.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Name*" required></div>
                        <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Email*" required></div>
                        <div class="mb-2"><input type="text" name="phone" class="form-control" placeholder="Phone*" required></div>
                        <div class="mb-3">
                            <label class="form-label fw-600">Choose Package (optional)</label>
                            <div class="row">
                                @foreach($packages as $package)
                                <div class="col-md-6 mb-3">
                                    <label class="card card-body mb-0 border rounded package-option shadow-sm text-dark" style="cursor:pointer; background: #f8fbff; border-color: #55a4e0; padding: 18px;">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <input type="radio" name="package" value="{{ $package['id'] }}" class="form-check-input me-2" {{ old('package') == $package['id'] ? 'checked' : '' }}>
                                                <strong class="text-primary">{{ $package['label'] }}</strong>
                                            </div>
                                            <span class="badge" style="background-color: #0275d8; color: #fff;">INR {{ number_format($package['price']) }}</span>
                                        </div>
                                        <small class="d-block mt-2 text-secondary" style="line-height: 1.4;">{{ implode(', ', $package['tests']) }}</small>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-600">Choose Tests (optional)</label>
                            <div class="row gx-2 gy-2" style="max-height: 280px; overflow-y: auto;">
                                @foreach($tests as $test)
                                <div class="col-6">
                                    <div class="form-check bg-light p-2 rounded">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="{{ $test }}" id="test-{{ \Illuminate\Support\Str::slug($test) }}" {{ in_array($test, old('tests', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="test-{{ \Illuminate\Support\Str::slug($test) }}">{{ $test }}</label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-2"><textarea name="notes" class="form-control" rows="3" placeholder="Additional notes"></textarea></div>
                        <div class="mb-2"><label>Prescription (optional)</label><input type="file" name="prescription" class="form-control" accept=".jpg,.jpeg,.png,.pdf"></div>
                        <button type="submit" class="btn btn-blue blue-hover">Submit Lab Request</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@include('website::partials.footer')