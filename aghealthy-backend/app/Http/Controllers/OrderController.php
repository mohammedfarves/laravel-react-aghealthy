<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(Order::all());
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'customerName' => 'required|string|max:255',
                'email' => 'nullable|email',
                'phone' => 'nullable|string|max:20',
                'address' => 'required|string',
                'totalAmount' => 'required|numeric',
                'items' => 'required|array|min:1',
            ]);

            $order = Order::create([
                'customerName' => $validated['customerName'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'],
                'totalAmount' => $validated['totalAmount'],
                'items' => json_encode($validated['items']),
                'status' => 'Pending',
            ]);

            return response()->json([
                'message' => 'Order placed successfully!',
                'order' => $order
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to place order',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $order = Order::find($id);
        if (!$order) return response()->json(['message' => 'Order not found'], 404);
        return response()->json($order);
    }

    public function destroy($id)
    {
        $order = Order::find($id);
        if (!$order) return response()->json(['message' => 'Order not found'], 404);
        $order->delete();
        return response()->json(['message' => 'Order deleted']);
    }
}
