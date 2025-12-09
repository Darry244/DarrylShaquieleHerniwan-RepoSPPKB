<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Transaction;

class TransactionController extends Controller
{
    public function bayarpajak(Request $request)
    {
        $transaction = Transaction::all();
        return view('bayarpajak', compact('transaction'));
    }

    public function index()
    {
        $transaction = Transaction::all();
        return view('staff.index', compact('transaction'));
    }

    public function store(request $request)
    {
        $request->validate([
            'name' => 'required',
            'date' => 'required',
            'tax_price' => 'required',
        ], [
            'name.required' => 'Plat nomor harus diisi',
            'date.required' => 'Tanggal harus diisi',
            'tax_price.required' => 'Nominal pajak harus diisi'
        ]);


        $createData = Transaction::create([
            'name' => $request->name,
            'date' => $request->date,
            'tax_price' => $request->tax_price
        ]);

        if ($createData) {
            return redirect()->route('home.owners.tax')->with('success', 'Berhasil melunasi pajak');
        } else {
            return redirect()->back()->with('error', 'Pajak belum dapat dilunasi');
        }
    }


}
