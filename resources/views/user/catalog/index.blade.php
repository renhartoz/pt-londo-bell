@extends('layouts.app')

@section('content')
<h2 class="mb-4">Katalog Barang</h2>

<div class="row">
    @foreach($items as $item)
    <div class="col-12 col-md-6 col-lg-4 mb-4">
        <div class="card card-hover h-100">
            @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}" style="height: 200px; object-fit: cover;">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                    No Image
                </div>
            @endif
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $item->name }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">{{ $item->category->name }}</h6>
                <p class="card-text text-primary fw-bold mb-1">Rp. {{ number_format($item->price, 0, ',', '.') }}</p>
                <p class="card-text small mb-3">Stok: {{ $item->quantity }}</p>
                
                <div class="mt-auto">
                    @if($item->quantity > 0)
                        <button type="button" class="btn btn-primary btn-modern w-100 add-to-cart-btn" 
                            data-id="{{ $item->id }}" 
                            data-name="{{ $item->name }}" 
                            data-category="{{ $item->category->name }}" 
                            data-price="{{ $item->price }}" 
                            data-quantity="{{ $item->quantity }}">
                            Masukkan Keranjang
                        </button>
                    @else
                        <button class="btn btn-secondary btn-modern w-100" disabled>Barang Habis</button>
                        <small class="text-danger d-block mt-1">Barang sudah habis, silakan tunggu hingga barang di-restock ulang.</small>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="d-flex justify-content-center mt-4 mb-5">
    {{ $items->links() }}
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.add-to-cart-btn');
    
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const category = this.getAttribute('data-category');
            const price = parseInt(this.getAttribute('data-price'));
            const maxQuantity = parseInt(this.getAttribute('data-quantity'));
            
            let cart = JSON.parse(localStorage.getItem('cart')) || {};
            
            if (cart[id]) {
                if (cart[id].cart_quantity < maxQuantity) {
                    cart[id].cart_quantity++;
                }
            } else {
                cart[id] = {
                    id: id,
                    name: name,
                    category: category,
                    price: price,
                    cart_quantity: 1
                };
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            
            // Update navbar cart count in real-time
            if (typeof window.updateCartCount === 'function') {
                window.updateCartCount();
            }
        });
    });
});
</script>
@endsection
