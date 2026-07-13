<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::first();

        if(!$setting){

            $setting = Setting::create([
                'nama_aplikasi'=>'Aplikasi Barcode Signature',
                'nama_instansi'=>'',
            ]);

        }

        return view('setting.edit',compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_aplikasi'=>'required|max:255',
            'nama_instansi'=>'required|max:255',
            'alamat_instansi'=>'nullable',
            'email'=>'nullable|email',
            'telepon'=>'nullable|max:30',
            'website'=>'nullable|max:255',
            'footer'=>'nullable',
            'logo_aplikasi'=>'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'favicon'=>'nullable|image|mimes:png,ico|max:1024',
            'logo_barcode'=>'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $setting = Setting::first();

        $data = [
            'nama_aplikasi'=>$request->nama_aplikasi,
            'nama_instansi'=>$request->nama_instansi,
            'alamat_instansi'=>$request->alamat_instansi,
            'email'=>$request->email,
            'telepon'=>$request->telepon,
            'website'=>$request->website,
            'footer'=>$request->footer
        ];

        if($request->hasFile('logo_aplikasi')){

            if($setting->logo_aplikasi && Storage::disk('public')->exists($setting->logo_aplikasi)){
                Storage::disk('public')->delete($setting->logo_aplikasi);

            }

            $data['logo_aplikasi']=$request->file('logo_aplikasi')->store('setting','public');

        }

        if($request->hasFile('favicon')){

            if($setting->favicon && Storage::disk('public')->exists($setting->favicon)){
                Storage::disk('public')->delete($setting->favicon);

            }

            $data['favicon']=$request->file('favicon')->store('setting','public');

        }

        if($request->hasFile('logo_barcode')){

            if($setting->logo_barcode && Storage::disk('public')->exists($setting->logo_barcode)){
                Storage::disk('public')->delete($setting->logo_barcode);

            }

            $data['logo_barcode']=$request->file('logo_barcode')->store('setting','public');

        }

        $setting->update($data);

        return redirect()->route('setting.edit')->with('success','Setting aplikasi berhasil diperbarui.');
    }
}