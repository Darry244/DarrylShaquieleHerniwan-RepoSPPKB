<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;


class OwnerController extends Controller
{
    public function taxSearch(Request $request)
    {
        $nameOwner = $request->search_owner;
        if ($nameOwner != "") {
            $owners = Owner::where('name', 'LIKE', '%'.$nameOwner.'%')->orderBy('created_at', 'DESC')->get();
        } else {
            $owners = [];
        }
        return view('taxdata', compact('owners'));
    }

    public function index() //kalau mau munculin banyak data gunakan index()
    {
        $owners = Owner::all();
        //Owner::all(): mengambil semua data pada model owner
        //mengirim data dari controller ke blade = compact()
        //Isi compact sama dengan nama variabel
        return view('admin.taxuser.index', compact('owners'));
    }
    public function create()
    {
        return view('admin.taxuser.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'nik' => 'required',
            'age' => 'required',
            'vehicle_name' => 'required',
            'vehicle_type' => 'required',
            'golongan' => 'required',
            'tax' => 'required',
        ], [
            'name.required' => 'Nama pengguna harus diisi',
            'address.required' => 'Alamat pengguna harus diisi',
            'nik.required' => 'NIK harus diisi',
            'age.required' => 'Usia harus diisi',
            'vehicle_name.required' => 'Nama kendaraan harus diisi',
            'vehicle_type.required' => 'Tipe kendaraan harus diisi',
            'golongan.required' => 'Golongan harus diisi',
            'tax.required' => 'Pajak harus diisi'
        ]);
        $createData = Owner::create([
            'name' => $request->name,
            'address' => $request->address,
            'nik' => $request->nik,
            'age' => $request->age,
            'vehicle_name' => $request->vehicle_name,
            'vehicle_type' => $request->vehicle_type,
            'golongan' => $request->golongan,
            'tax' => $request->tax
        ]);
        if ($createData) {
            return redirect()->route('admin.taxusers.index')->with('success', 'Berhasil menambahkan data bioskop');
        } else {
            return redirect()->back()->with('error', 'Gagal, silakan coba lagi');
        }
    }

    public function edit($id)
    {
        //edit($id) = $id diambil dari route {$id}
        $owners = Owner::find($id);
        //find() = mencari berdasarkan ID
        return view('admin.taxuser.edit', compact('owners'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'nik' => 'required',
            'age' => 'required',
            'vehicle_name' => 'required',
            'vehicle_type' => 'required',
            'golongan' => 'required',
            'tax' => 'required',
        ], [
            'name.required' => 'Nama pengguna harus diisi',
            'address.required' => 'Alamat pengguna harus diisi',
            'nik.required' => 'NIK harus diisi',
            'age.required' => 'Usia harus diisi',
            'vehicle_name.required' => 'Nama kendaraan harus diisi',
            'vehicle_type.required' => 'Tipe kendaraan harus diisi',
            'golongan.required' => 'Golongan harus diisi',
            'tax.required' => 'Pajak harus diisi'
        ]);
        //where() = mencari data, format where('nama_column', 'value')
        //
        $updateData = Owner::where('id', $id)->update([
            'name' => $request->name,
            'address' => $request->address,
            'nik' => $request->nik,
            'age' => $request->age,
            'vehicle_name' => $request->vehicle_name,
            'vehicle_type' => $request->vehicle_type,
            'golongan' => $request->golongan,
            'tax' => $request->tax
        ]);
        if ($updateData) {
            return redirect()->route('admin.taxusers.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal, silakan coba lagi');
        }
    }

    public function destroy($id)
    {
        // $schedules = Schedule::where('cinema_id', $id)->count();
        // if ($schedules) {
        //     return redirect()->route('admin.cinemas.index')->with('error', 'Tidak dapat menghapus data bioskop. Data tertaut dengan jadwal tayang.');
        // };
        //Sebelum menghapus data, dicari datanya pake where
        Owner::where('id', $id)->delete();
        return redirect()->route('admin.taxusers.index')->with('success', 'Berhasil menghapus data');
    }
}
