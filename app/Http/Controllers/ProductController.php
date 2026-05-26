<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductController extends Controller implements HasMiddleware
{
    /*
    |--------------------------------------------------------------------------
    | MIDDLEWARES
    |--------------------------------------------------------------------------
    */

    public static function middleware(): array
    {
        return [

            // VER PRODUCTOS
            new Middleware(
                'permission:ver productos',
                only: ['index', 'show']
            ),

            // CREAR PRODUCTOS
            new Middleware(
                'permission:crear productos',
                only: ['store']
            ),

            // EDITAR PRODUCTOS
            new Middleware(
                'permission:editar productos',
                only: ['update']
            ),

            // ELIMINAR PRODUCTOS
            new Middleware(
                'permission:eliminar productos',
                only: ['destroy']
            ),

            // ROLE OR PERMISSION
            new Middleware(
                'role_or_permission:admin|crear productos',
                only: ['create']
            ),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | LISTAR PRODUCTOS
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    /*
    |--------------------------------------------------------------------------
    | MOSTRAR PRODUCTO
    |--------------------------------------------------------------------------
    */

    public function show(Product $product)
    {
        return $product;
    }

    /*
    |--------------------------------------------------------------------------
    | FORM CREAR
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('products.create');
    }

    /*
    |--------------------------------------------------------------------------
    | GUARDAR PRODUCTO
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        Product::create([

            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,

        ]);

        return redirect()->route('products.index');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDITAR
    |--------------------------------------------------------------------------
    */

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR PRODUCTO
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Product $product)
    {
        $product->update([

            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,

        ]);

        return redirect()->route('products.index');
    }

    /*
    |--------------------------------------------------------------------------
    | ELIMINAR PRODUCTO
    |--------------------------------------------------------------------------
    */

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index');
    }
}