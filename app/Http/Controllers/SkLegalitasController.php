<?php

namespace App\Http\Controllers;

use App\Models\SkLegalitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SkLegalitasController extends Controller
{
    public function index()
    {
        $sklegalitas = SkLegalitas::latest()->get();

        return view('sklegalitas.index', compact('sklegalitas'));
    }

    public function create()
    {
        return view('sklegalitas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'=>'required|max:255',
            'nomor_sk'=>'required|max:255',
            'tanggal_sk'=>'required|date',
            'file'=>'required|mimes:pdf,jpg,jpeg,png|max:5120',
            'keterangan'=>'nullable'
        ]);

        $file = $request->file('file')->store('sklegalitas','public');

        $jenis_file = strtolower($request->file('file')->getClientOriginalExtension()) == 'pdf'
                        ? 'pdf'
                        : 'gambar';

        SkLegalitas::create([
            'judul'=>$request->judul,
            'nomor_sk'=>$request->nomor_sk,
            'tanggal_sk'=>$request->tanggal_sk,
            'jenis_file'=>$jenis_file,
            'file'=>$file,
            'keterangan'=>$request->keterangan
        ]);

        return redirect()->route('sklegalitas.index')
            ->with('success','SK Legalitas berhasil ditambahkan.');
    }

    public function show($id)
    {
        $sk = SkLegalitas::findOrFail($id);

        return view('sklegalitas.show', compact('sk'));
    }

    public function edit($id)
    {
        $sk = SkLegalitas::findOrFail($id);

        return view('sklegalitas.edit', compact('sk'));
    }

        public function update(Request $request, $id)
    {
        $request->validate([
            'judul'=>'required|max:255',
            'nomor_sk'=>'required|max:255',
            'tanggal_sk'=>'required|date',
            'file'=>'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
            'keterangan'=>'nullable'
        ]);

        $sk = SkLegalitas::findOrFail($id);

        $data = [
            'judul'=>$request->judul,
            'nomor_sk'=>$request->nomor_sk,
            'tanggal_sk'=>$request->tanggal_sk,
            'keterangan'=>$request->keterangan
        ];

        if($request->hasFile('file')){

            if($sk->file && Storage::disk('public')->exists($sk->file)){

                Storage::disk('public')->delete($sk->file);

            }

            $file = $request->file('file')->store('sklegalitas','public');

            $jenis_file = strtolower($request->file('file')->getClientOriginalExtension()) == 'pdf'
                            ? 'pdf'
                            : 'gambar';

            $data['file']=$file;

            $data['jenis_file']=$jenis_file;

        }

        $sk->update($data);

        return redirect()->route('sklegalitas.index')
            ->with('success','SK Legalitas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $sk = SkLegalitas::findOrFail($id);

        $sk->delete();

        return redirect()->route('sklegalitas.index')
            ->with('success','SK Legalitas berhasil dipindahkan ke Trash.');
    }

    public function trash()
    {
        $sklegalitas = SkLegalitas::onlyTrashed()->latest()->get();

        return view('sklegalitas.trash', compact('sklegalitas'));
    }

    public function restore($id)
    {
        SkLegalitas::onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('sklegalitas.trash')
            ->with('success','SK Legalitas berhasil direstore.');
    }

    public function forceDelete($id)
    {
        $sk = SkLegalitas::onlyTrashed()->findOrFail($id);

        if($sk->file && Storage::disk('public')->exists($sk->file)){

            Storage::disk('public')->delete($sk->file);

        }

        $sk->forceDelete();

        return redirect()->route('sklegalitas.trash')
            ->with('success','SK Legalitas berhasil dihapus permanen.');
    }
}
