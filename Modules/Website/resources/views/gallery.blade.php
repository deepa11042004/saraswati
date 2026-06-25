@include('website::partials.header')

<!-- BREADCRUMB -->
<div id="breadcrumb" class="division">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="breadcrumb-holder">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('website.home') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                        </ol>
                    </nav>
                    <h4 class="h4-sm steelblue-color">Our Gallery</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GALLERY SECTION -->
<div id="gallery-page" class="gallery-section division pt-60 bb-100">
    <div class="container">
        <div class="row">
            @forelse($images as $image)
            <div class="col-md-4 mb-4" style="margin-bottom: 24px;">
                <div class="gallery-item" style="overflow: hidden; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
                    <a href="{{ asset($image->image_path) }}" class="image-popup-gallery" title="{{ $image->title }}">
                        <img src="{{ asset($image->image_path) }}" alt="{{ $image->title }}" class="img-fluid gallery-square-img">
                    </a>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p>No gallery images found.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    .gallery-square-img {
        width: 100%;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .gallery-item:hover .gallery-square-img {
        transform: scale(1.05);
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('website/assets/js/jquery-magnific-popup.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $(".image-popup-gallery").magnificPopup({
            type: "image",
            gallery: {
                enabled: true,
                navigateByImgClick: true,
                preload: [0, 1]
            },
            image: {
                titleSrc: function(item) {
                    return item.el.attr("title") || "";
                }
            }
        });
    });
</script>

@include('website::partials.footer')