<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Item;
use App\Models\Category;

class ItemController extends Controller
{
    public function userPage()
    {
        $itemList = Item::with('category')->paginate(5);
        return view('user', compact('itemList'));
    }

    public function adminPage()
    {
        $itemList = Item::with('category')->paginate(5);
        return view('admin', compact('itemList'));
    }

    public function showCreate()
    {
        $categories = Category::all();
        return view('create', compact('categories'));
    }

    public function create(Request $req)
    {
        $req->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:5|max:80',
            'price' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $filename = null;

        if ($req->hasFile('image')) {
            $now = now()->format('Y-m-d_H.i.s');
            $filename = $now . '_' . $req->file('image')->getClientOriginalName();
            $req->file('image')->storeAs('images', $filename, 'public');
        }

        Item::create([
            'category_id' => $req->category_id,
            'name' => $req->name,
            'price' => $req->price,
            'stock' => $req->stock,
            'image' => $filename
        ]);

        return redirect()->route('admin.page')->with('success', 'Barang berhasil ditambahkan');
    }

    public function showUpdate($id)
    {
        $item = Item::findOrFail($id);
        $categories = Category::all();
        return view('update', compact('item', 'categories'));
    }

    public function update(Request $req, $id)
    {
        $req->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:5|max:80',
            'price' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $item = Item::findOrFail($id);
        $item->category_id = $req->category_id;
        $item->name = $req->name;
        $item->price = $req->price;
        $item->stock = $req->stock;

        if ($req->hasFile('image')) {
            if ($item->image) {
                Storage::disk('public')->delete('images/' . $item->image);
            }
            $now = now()->format('Y-m-d_H.i.s');
            $filename = $now . '_' . $req->file('image')->getClientOriginalName();
            $req->file('image')->storeAs('images', $filename, 'public');
            $item->image = $filename;
        }

        $item->save();

        return redirect()->route('admin.page')->with('success', 'Barang berhasil diupdate');
    }

    public function delete($id)
    {
        $item = Item::findOrFail($id);
        if ($item->image) {
            Storage::disk('public')->delete('images/' . $item->image);
        }
        $item->delete();
        
        return redirect()->route('admin.page')->with('success', 'Barang berhasil dihapus');
    }
}