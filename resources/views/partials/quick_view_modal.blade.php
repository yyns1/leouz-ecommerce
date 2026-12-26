<div class="modal-header border-0">
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body pb-5">
    <div class="row">
        <div class="col-md-6">
            <img src="{{ asset($product->image) }}" class="img-fluid w-100" alt="{{ $product->name }}">
            </div>

        <div class="col-md-6">
            <h3 class="fw-bold">{{ $product->name }}</h3>
            
            <div class="text-warning mb-2">
                ★★★★☆ <span class="text-muted small">(No reviews)</span>
            </div>

            <h4 class="fw-bold mb-3">€{{ $product->price }} </h4>
            
            <p class="text-muted mb-4 small">
                {{ Str::limit($product->description, 150) }}
            </p>

            <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                @csrf
                
                @if($product->sizes)
                <div class="mb-3">
                    <label class="fw-bold small">Size:</label>
                    <div class="d-flex gap-2 mt-1">
                        @foreach(explode(',', $product->sizes) as $size)
                            <div class="form-check form-check-inline m-0">
                                <input class="btn-check" type="radio" name="size" id="modal_size_{{$size}}" value="{{$size}}" required>
                                <label class="btn btn-outline-dark btn-sm rounded-0" for="modal_size_{{$size}}">{{$size}}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="d-flex gap-3 mt-4">
                    <input type="number" name="quantity" value="1" min="1" class="form-control w-25 text-center">
                    <button type="submit" class="btn btn-dark w-100 text-uppercase fw-bold">ADD TO CART</button>
                </div>
            </form>
            
            <div class="mt-3">
                <a href="{{ route('product.detail', $product->slug) }}" class="text-decoration-underline small text-dark">
                    View full details
                </a>
            </div>
        </div>
    </div>
</div>