<?php

namespace App\Http\Controllers;

use App\Repositories\ProductRepository;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private const RULES = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
    ];

    public function __construct(private readonly ProductRepository $products)
    {
    }

    // Read: список
    public function index()
    {
        return view('products.index', ['products' => $this->products->all()]);
    }

    // Create: форма
    public function create()
    {
        return view('products.create');
    }

    // Create: збереження
    public function store(Request $request)
    {
        $this->products->create($request->validate(self::RULES));

        return redirect()->route('products.index');
    }

    // Read: один запис
    public function show(int $product)
    {
        return view('products.show', ['product' => $this->products->findOrFail($product)]);
    }

    // Update: форма
    public function edit(int $product)
    {
        return view('products.edit', ['product' => $this->products->findOrFail($product)]);
    }

    // Update: збереження
    public function update(Request $request, int $product)
    {
        $this->products->findOrFail($product);
        $this->products->update($product, $request->validate(self::RULES));

        return redirect()->route('products.index');
    }

    // Delete
    public function destroy(int $product)
    {
        $this->products->findOrFail($product);
        $this->products->delete($product);

        return redirect()->route('products.index');
    }
}
