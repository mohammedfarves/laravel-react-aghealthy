<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        return response()->json([
            'message' => 'Login successful',
            'admin' => $admin
        ]);
    }

    public function logout()
    {
        return response()->json(['message' => 'Logged out successfully']);
    }

    public function dashboardStats()
    {
        try {
            $totalCustomers = Customer::count();
            $totalOrders = Order::count();
            $totalProducts = Product::count();

            return response()->json([
                'totalCustomers' => $totalCustomers,
                'totalOrders' => $totalOrders,
                'totalProducts' => $totalProducts,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error fetching dashboard stats',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
