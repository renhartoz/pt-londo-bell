<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        return view('user.cart.index');
    }

    public function checkout(Request $request)
    {
        $cartData = $request->input('cart');
        $cart = json_decode($cartData, true);
        
        if (empty($cart)) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $request->validate([
            'shipping_address' => 'required|string|min:10|max:100',
            'postal_code' => 'required|string|size:5|regex:/^[0-9]+$/',
        ], [
            'postal_code.regex' => 'Kode pos harus berupa angka.',
            'postal_code.size' => 'Kode pos harus 5 digit.',
        ]);

        DB::beginTransaction();

        try {
            $totalPrice = 0;
            foreach ($cart as $details) {
                $item = Item::find($details['id']);
                if (!$item) {
                    throw new \Exception('Barang tidak ditemukan.');
                }
                if ($item->quantity < $details['cart_quantity']) {
                    throw new \Exception('Stok barang ' . $item->name . ' tidak mencukupi.');
                }
                $totalPrice += $item->price * $details['cart_quantity'];
            }

            $invoiceNumber = 'INV-' . strtoupper(uniqid());

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => Auth::id(),
                'shipping_address' => $request->shipping_address,
                'postal_code' => $request->postal_code,
                'total_price' => $totalPrice,
            ]);

            foreach ($cart as $details) {
                $item = Item::find($details['id']);
                $subtotal = $item->price * $details['cart_quantity'];

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_id' => $item->id,
                    'quantity' => $details['cart_quantity'],
                    'subtotal' => $subtotal,
                ]);

                $item->decrement('quantity', $details['cart_quantity']);
            }

            DB::commit();

            return redirect()->route('invoices.show', $invoice->id)->with('success', 'Checkout berhasil.')->with('clear_cart', true);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Checkout gagal: ' . $e->getMessage());
        }
    }
}
