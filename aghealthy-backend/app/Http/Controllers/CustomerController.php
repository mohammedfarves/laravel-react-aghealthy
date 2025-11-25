<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function store(Request $request){
        $data = $request->validate([
            'name'=>'required|string',
            'phone'=>'required|digits:10',
            'email'=>'nullable|email',
            'address'=>'nullable|string',
            'wants_offers'=>'boolean'
        ]);

        $customer = Customer::create($data);
        return response()->json(['message'=>'Customer created','customer'=>$customer]);
    }
}
