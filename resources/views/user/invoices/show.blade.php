@extends('layouts.app')

@section('content')
<div class="row justify-content-center mb-5 mt-4">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center rounded-top-4 py-3">
                <h5 class="mb-0">Faktur Pembelian</h5>
                <span class="fw-bold">{{ $invoice->invoice_number }}</span>
            </div>
            <div class="card-body p-4 p-md-5">
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <h6 class="mb-3">Ke:</h6>
                        <div><strong>{{ $invoice->user->name }}</strong></div>
                        <div>Email: {{ $invoice->user->email }}</div>
                        <div>Phone: {{ $invoice->user->phone }}</div>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <h6 class="mb-3">Pengiriman:</h6>
                        <div>{{ $invoice->shipping_address }}</div>
                        <div>Kode Pos: {{ $invoice->postal_code }}</div>
                        <div>Tanggal: {{ $invoice->created_at->format('d M Y H:i') }}</div>
                    </div>
                </div>

                <div class="table-responsive mt-4">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th class="center">#</th>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th class="right">Harga Satuan</th>
                                <th class="center">Kuantitas</th>
                                <th class="right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $index => $invoiceItem)
                            <tr>
                                <td class="center">{{ $index + 1 }}</td>
                                <td class="left">{{ $invoiceItem->item->name }}</td>
                                <td class="left">{{ $invoiceItem->item->category->name }}</td>
                                <td class="right">Rp. {{ number_format($invoiceItem->item->price, 0, ',', '.') }}</td>
                                <td class="center">{{ $invoiceItem->quantity }}</td>
                                <td class="right">Rp. {{ number_format($invoiceItem->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-sm-5 ms-auto">
                        <table class="table table-clear">
                            <tbody>
                                <tr>
                                    <td class="left"><strong>Total</strong></td>
                                    <td class="right"><strong>Rp. {{ number_format($invoice->total_price, 0, ',', '.') }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-center py-4 border-0 rounded-bottom-4">
                <button class="btn btn-secondary btn-modern px-4" onclick="window.print()">Cetak Halaman</button>
                <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-modern px-4">Kembali ke Katalog</a>
            </div>
        </div>
    </div>
</div>
@endsection
