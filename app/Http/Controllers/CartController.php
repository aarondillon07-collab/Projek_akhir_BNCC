<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function katalog()
    {
        $items = Item::with('category')->get();
        return view('katalog', compact('items'));
    }

    public function addToCart(Request $req)
    {
        $item = Item::findOrFail($req->item_id);
        
        if ($item->stock <= 0) {
            return back()->with('error', 'Barang sudah habis, silakan tunggu hingga barang di-restock ulang');
        }
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$item->id])) {
            $cart[$item->id]['quantity']++;
        } else {
            $cart[$item->id] = [
                'name' => $item->name,
                'category' => $item->category->name,
                'price' => $item->price,
                'quantity' => 1,
                'image' => $item->image
            ];
        }
        
        session()->put('cart', $cart);
        
        return redirect()->route('katalog')->with('success', 'Barang ditambahkan ke keranjang');
    }

    public function viewCart()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart', compact('cart', 'total'));
    }

    public function updateCart(Request $req)
    {
        $cart = session()->get('cart', []);
        
        foreach ($req->quantity as $id => $qty) {
            if (isset($cart[$id]) && $qty > 0) {
                $cart[$id]['quantity'] = $qty;
            }
        }
        
        session()->put('cart', $cart);
        
        return redirect()->route('cart.view')->with('success', 'Keranjang berhasil diupdate');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
        }
        
        session()->put('cart', $cart);
        
        return redirect()->route('cart.view')->with('success', 'Barang dihapus dari keranjang');
    }

    public function checkout(Request $req)
    {
        $req->validate([
            'address' => 'required|string|min:10|max:100',
            'postal_code' => 'required|string|size:5'
        ]);
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('katalog')->with('error', 'Keranjang kosong');
        }
        
        DB::beginTransaction();
        
        try {
            $noInvoice = 'INV/' . date('Ymd') . '/' . strtoupper(uniqid());
            
            $totalPrice = 0;
            foreach ($cart as $id => $item) {
                $totalPrice += $item['price'] * $item['quantity'];
            }
            
            $invoice = Invoice::create([
                'invoice_number' => $noInvoice,
                'user_id' => auth()->id(),
                'address' => $req->address,
                'postal_code' => $req->postal_code,
                'total_price' => $totalPrice
            ]);
            
            foreach ($cart as $id => $item) {
                $barang = Item::find($id);
                
                if ($barang->stock < $item['quantity']) {
                    throw new \Exception("Stok {$barang->name} tidak mencukupi");
                }
                
                \App\Models\InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_id' => $id,
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity']
                ]);
                
                $barang->decrement('stock', $item['quantity']);
            }
            
            session()->forget('cart');
            
            DB::commit();
            
            return redirect()->route('invoice.show', $invoice)->with('success', 'Faktur berhasil disimpan');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function showInvoice(Invoice $invoice)
    {
        if ($invoice->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }
        
        $invoice->load('items');
        return view('invoice', compact('invoice'));
    }
}