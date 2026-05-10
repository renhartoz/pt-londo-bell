@extends('layouts.app')

@section('content')
<h2 class="mb-4">Keranjang Belanja</h2>

<div id="empty-cart-msg" class="alert alert-info d-none">Keranjang belanja Anda kosong. <a href="{{ route('catalog.index') }}">Kembali ke katalog</a></div>

<div class="row" id="cart-container" class="d-none">
    <div class="col-12 col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cart-table-body">
                            <!-- Items -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4 mt-4 mt-lg-0">
        <div class="card">
            <div class="card-header bg-white fw-bold">Detail Pengiriman & Pembayaran</div>
            <div class="card-body">
                <h5 class="mb-3" id="cart-total">Total: Rp. 0</h5>
                <form action="{{ route('cart.checkout') }}" method="POST" id="checkout-form">
                    @csrf
                    <input type="hidden" name="cart" id="cart-input">
                    <div class="mb-3">
                        <label>Alamat Pengiriman</label>
                        <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" rows="3" required>{{ old('shipping_address') }}</textarea>
                        @error('shipping_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label>Kode Pos</label>
                        <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" value="{{ old('postal_code') }}" required>
                        @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-success btn-modern w-100 py-2">Checkout & Cetak Faktur</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cart = JSON.parse(localStorage.getItem('cart')) || {};
    const cartContainer = document.getElementById('cart-container');
    const emptyMsg = document.getElementById('empty-cart-msg');
    const tableBody = document.getElementById('cart-table-body');
    const cartTotal = document.getElementById('cart-total');
    const cartInput = document.getElementById('cart-input');
    const checkoutForm = document.getElementById('checkout-form');

    function formatRupiah(number) {
        return 'Rp. ' + new Intl.NumberFormat('id-ID').format(number);
    }

    function renderCart() {
        const cartItems = Object.values(cart);
        if (cartItems.length === 0) {
            cartContainer.classList.add('d-none');
            emptyMsg.classList.remove('d-none');
            return;
        }

        cartContainer.classList.remove('d-none');
        emptyMsg.classList.add('d-none');
        tableBody.innerHTML = '';

        let total = 0;
        cartItems.forEach(item => {
            const subtotal = item.price * item.cart_quantity;
            total += subtotal;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${item.name}</td>
                <td>${item.category}</td>
                <td>${formatRupiah(item.price)}</td>
                <td>${item.cart_quantity}</td>
                <td>${formatRupiah(subtotal)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger btn-modern remove-btn" data-id="${item.id}" title="Hapus">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                            <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                        </svg>
                    </button>
                </td>
            `;
            tableBody.appendChild(tr);
        });

        cartTotal.textContent = 'Total: ' + formatRupiah(total);
        cartInput.value = JSON.stringify(cart);

        document.querySelectorAll('.remove-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                delete cart[id];
                localStorage.setItem('cart', JSON.stringify(cart));
                renderCart();
                if (typeof window.updateCartCount === 'function') {
                    window.updateCartCount();
                }
            });
        });
    }

    renderCart();

    checkoutForm.addEventListener('submit', function(e) {
        cartInput.value = JSON.stringify(cart);
    });
});
</script>
@endsection
