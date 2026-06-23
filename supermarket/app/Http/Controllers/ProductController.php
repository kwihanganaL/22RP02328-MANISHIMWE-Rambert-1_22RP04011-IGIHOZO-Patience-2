<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('product.dashboard');
    }

    public function create()
    {
        $category = Category::all();
        return view('product.add', ['category' => $category]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'itemname' => 'required|max:255',
            'description' => 'required|max:1000',
            'category_id' => 'required|exists:categories,id',
            'quantity'  => 'required|numeric',
            'unitprice'   => 'required|numeric',
        ], [
            'itemname.required'    => 'ugomba kuba ufite izina',
            'itemname.max'         => 'izina rigomba kuba rifite nibura inyuguti 255',
            'description.required' => 'ugomba kuba ufite ibisobanuro',
            'description.max'      => 'ibisobanuro bigomba kuba bifite nibura inyuguti 1000',
            'category_id.required' => 'ugomba kuba ufite id',
            'category_id.exists'   => 'id y igicuruzwa ntabwo ibaho',
            'quantity.required'    => 'injizamo ingano yanyayo',
            'quantity.numeric'     => 'ingano igomba kuba ari umubare',
            'unitprice.required'   => 'injiza igiciro',
            'unitprice.numeric'    => 'igiciro kigomba kuba ari umubare',
        ]);

        $product = Product::create([
            'itemname'              => $request->itemname,
            'description'       => $request->description,
            'category_id'       => $request->category_id,
            'quantity'          => $request->quantity,
            'unitprice'         => $request->unitprice,
            'total_stock_value' => $request->quantity * $request->unitprice,
        ]);

        if ($product) {
            return back()->with('success', 'Product inserted successfully');
        }

        return back()->with('error', 'Failed to insert product');
    }

    public function show()
    {
        $product = Product::all();
        return view('product.view')->with(['product' => $product]);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('product.index');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('product.edit')->with(['product' => $product]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'itemname'        => 'required|max:255',
            'description' => 'required|max:1000',
            'category_id' => 'required|exists:categories,id',
            'quantity'    => 'required|numeric',
            'unitprice'   => 'required|numeric',
        ], [
            'itemname.required'        => 'ugomba kuba ufite izina',
            'itemname.max'             => 'izina rigomba kuba rifite nibura inyuguti 255',
            'description.required' => 'ugomba kuba ufite ibisobanuro',
            'description.max'      => 'ibisobanuro bigomba kuba bifite nibura inyuguti 1000',
            'category_id.required' => 'ugomba kuba ufite id',
            'category_id.exists'   => 'id y igicuruzwa ntabwo ibaho',
            'quantity.required'    => 'injizamo ingano yanyayo',
            'quantity.numeric'     => 'ingano igomba kuba ari umubare',
            'unitprice.required'   => 'injiza igiciro',
            'unitprice.numeric'    => 'igiciro kigomba kuba ari umubare',
        ]);

        $product = Product::findOrFail($id);

        $update = $product->update([
            'itemname'        => $request->itemname,
            'description' => $request->description,
            'category_id'       => $request->category_id,
            'quantity'          => $request->quantity,
            'unitprice'         => $request->unitprice,
            'total_stock_value' => $request->quantity * $request->unitprice,
        ]);


        if ($update) {
            return back()->with('success', 'Product updated successfully');
        }

        return back()->with('error', 'Failed to update product');
    }

    // public function productsByCategory($category_id)
    // {
    //     $category = Category::findOrFail($category_id);
    //     $products = Product::where('category_id', $category_id)->get();

    //     return view('product.byCategory', [
    //         'category' => $category,
    //         'products' => $products
    //     ]);
    // }
}
