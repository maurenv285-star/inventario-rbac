<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Product;
use Illuminate\Http\Request;

class MovementController extends Controller
{
    // 📄 LISTAR MOVIMIENTOS (TE FALTABA ESTO)
    public function index()
    {
        $movements = Movement::with('product')->get();
        $products = Product::all();

        return view('movements.index', compact('movements', 'products'));
    }

    // 📦 REGISTRAR MOVIMIENTO
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        Movement::create([
            'product_id' => $request->product_id,
            'type' => $request->type,
            'quantity' => $request->quantity,
            'status' => 'pendiente',
        ]);

        return redirect()->back()->with('success', 'Movimiento registrado');
    }

    // ✅ APROBAR MOVIMIENTO
    public function approve(Movement $movement)
    {
        $this->authorize('approve', $movement);

        $movement->update([
            'status' => 'aprobado'
        ]);

        return redirect()->back();
    }

    // 🚚 CONFIRMAR ENTREGA
    public function confirm(Movement $movement)
    {
        $this->authorize('confirm', $movement);

        $movement->update([
            'status' => 'entregado'
        ]);

        return response()->json([
            'message' => 'Entrega confirmada',
            'movement' => $movement
        ]);
    }
}