<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::all();
        return view('admin.payments.index', compact('methods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required',
            'account_number' => 'required',
            'account_holder' => 'required',
            'logo_color' => 'required'
        ]);
        PaymentMethod::create($request->all());
        return redirect()->back()->with('success', 'Metode pembayaran ditambahkan!');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        $paymentMethod->delete();
        return redirect()->back()->with('success', 'Dihapus!');
    }
}