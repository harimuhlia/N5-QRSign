<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class DokumenController extends Controller
{
    public function index()
    {
        if(auth()->user()->role=='admin'){
            $dokumens = Dokumen::with('user')
                        ->latest()
                        ->get();

        }else{
            $dokumens = Dokumen::with('user')
                        ->where('user_id',auth()->id())
                        ->latest()
                        ->get();
        }

        return view('dokumen.index',compact('dokumens'));
    }

    public function create()
    {
        $users = User::where('status','Aktif')
                    ->orderBy('name')
                    ->get();

        return view('dokumen.create',compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'=>'required|exists:users,id',
            'nomor_dokumen'=>'required|max:100|unique:dokumens,nomor_dokumen',
            'judul'=>'required|max:255',
            'keperluan'=>'required',
            'tanggal_dokumen'=>'required|date',
            'logo_barcode'=>'nullable|boolean',

        ]);

        $userId = auth()->user()->role=='admin'
                    ? $request->user_id
                    : auth()->id();

        Dokumen::create([

            'user_id'=>$userId,
            'uuid'=>Str::uuid(),
            'nomor_dokumen'=>$request->nomor_dokumen,
            'judul'=>$request->judul,
            'keperluan'=>$request->keperluan,
            'tanggal_dokumen'=>$request->tanggal_dokumen,
            'logo_barcode'=>$request->has('logo_barcode'),
            'barcode'=>null,
            'status'=>'Aktif',

        ]);

        return redirect()
                ->route('dokumen.index')
                ->with('success','Dokumen berhasil ditambahkan.');
    }

        public function show($id)
    {
        $dokumen = Dokumen::with('user')->findOrFail($id);

        if(auth()->user()->role!='admin' && $dokumen->user_id!=auth()->id()){
            abort(403);
        
        }
        $setting = Setting::first();

        return view('dokumen.show',compact('dokumen', 'setting'));
    }

    public function edit($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        if(auth()->user()->role!='admin' && $dokumen->user_id!=auth()->id()){
            abort(403);
        }

        $users = User::where('status','Aktif')
                    ->orderBy('name')
                    ->get();

        return view('dokumen.edit',compact('dokumen','users'));
    }

    public function update(Request $request,$id)
    {
        $dokumen = Dokumen::findOrFail($id);

        if(auth()->user()->role!='admin' && $dokumen->user_id!=auth()->id()){
            abort(403);
        }

        $request->validate([
            'user_id'=>'required|exists:users,id',
            'nomor_dokumen'=>'required|max:100|unique:dokumens,nomor_dokumen,'.$dokumen->id,
            'judul'=>'required|max:255',
            'keperluan'=>'required',
            'tanggal_dokumen'=>'required|date',
            'logo_barcode'=>'nullable|boolean',
            'status'=>'nullable|max:50',

        ]);

        if($dokumen->barcode){

            if(Storage::disk('public')->exists($dokumen->barcode)){
                Storage::disk('public')->delete($dokumen->barcode);

            }

        }

        $userId = auth()->user()->role=='admin'
                    ? $request->user_id
                    : auth()->id();

        $dokumen->update([

            'user_id'=>$userId,
            'nomor_dokumen'=>$request->nomor_dokumen,
            'judul'=>$request->judul,
            'keperluan'=>$request->keperluan,
            'tanggal_dokumen'=>$request->tanggal_dokumen,
            'logo_barcode'=>$request->has('logo_barcode'),
            'status'=>$request->status ?? $dokumen->status,
            // QR lama dihapus, nanti Generate ulang jika diperlukan
            'barcode'=>null,

        ]);

        return redirect()
                ->route('dokumen.index')
                ->with('success','Dokumen berhasil diperbarui.');
    }

        public function destroy($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        if(auth()->user()->role!='admin' && $dokumen->user_id!=auth()->id()){
            abort(403);
        }

        $dokumen->delete();

        return redirect()
                ->route('dokumen.index')
                ->with('success','Dokumen berhasil dipindahkan ke Trash.');
    }

    public function trash()
    {
        if(auth()->user()->role=='admin'){

            $dokumens = Dokumen::onlyTrashed()
                        ->with('user')
                        ->latest('deleted_at')
                        ->get();

        }else{

            $dokumens = Dokumen::onlyTrashed()
                        ->with('user')
                        ->where('user_id',auth()->id())
                        ->latest('deleted_at')
                        ->get();

        }

        return view('dokumen.trash',compact('dokumens'));
    }

    public function restore($id)
    {
        $dokumen = Dokumen::onlyTrashed()->findOrFail($id);

        if(auth()->user()->role!='admin' && $dokumen->user_id!=auth()->id()){
            abort(403);
        }

        $dokumen->restore();

        return redirect()
                ->route('dokumen.trash')
                ->with('success','Dokumen berhasil direstore.');
    }

    public function forceDelete($id)
    {
        $dokumen = Dokumen::onlyTrashed()->findOrFail($id);

        if(auth()->user()->role!='admin' && $dokumen->user_id!=auth()->id()){
            abort(403);
        }

        // Hapus file QR Code
        if($dokumen->barcode){

            if(Storage::disk('public')->exists($dokumen->barcode)){
                Storage::disk('public')->delete($dokumen->barcode);

            }

        }

        $dokumen->forceDelete();

        return redirect()
                ->route('dokumen.trash')
                ->with('success','Dokumen berhasil dihapus permanen.');
    }

    public function generateBarcode($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        if(auth()->user()->role!='admin' && $dokumen->user_id!=auth()->id()){
            abort(403);
        }

        if(!$dokumen->uuid){
            $dokumen->uuid = Str::uuid();
            $dokumen->save();
        }


        if(!File::exists(storage_path('app/public/barcode'))){

            File::makeDirectory(
                storage_path('app/public/barcode'),
                0755,
                true
            );

        }


        // hapus QR lama
        if($dokumen->barcode){

            $oldFile = storage_path('app/public/'.$dokumen->barcode);

            if(File::exists($oldFile)){
                File::delete($oldFile);
            }

        }


        // Ambil logo barcode
        $setting = Setting::first();

        $logoPath = null;

        if(
            $dokumen->logo_barcode &&
            $setting &&
            $setting->logo_barcode
        ){

            $logo = storage_path('app/public/'.$setting->logo_barcode);

            if(File::exists($logo)){
                $logoPath = $logo;
            }

        }


        $fileName = $dokumen->uuid.'.png';

        $path = 'barcode/'.$fileName;


        // URL yang disimpan dalam QR
        $url = route('verifikasi',$dokumen->uuid);



        $builder = Builder::create()
            ->writer(new PngWriter())
            ->data($url)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(ErrorCorrectionLevel::High)
            ->size(500)
            ->margin(10)
            ->roundBlockSizeMode(RoundBlockSizeMode::Margin);


        // Jika ada logo
        if($logoPath){

            $builder
                ->logoPath($logoPath)
                ->logoResizeToWidth(80)
                ->logoPunchoutBackground(true);

        }


        $result = $builder->build();


        $result->saveToFile(
            storage_path('app/public/'.$path)
        );


        $dokumen->update([
            'barcode'=>$path
        ]);


        return redirect()
                ->back()
                ->with('success','QR Code berhasil dibuat.');
    }

    public function downloadPng($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        if(auth()->user()->role!='admin' && $dokumen->user_id!=auth()->id()){
            abort(403);
        }

        if(!$dokumen->barcode){
            return redirect()
                ->back()
                ->with('error','QR Code belum tersedia.');
        }


        $file = storage_path('app/public/'.$dokumen->barcode);


        if(!File::exists($file)){
            return redirect()
                ->back()
                ->with('error','File QR Code tidak ditemukan.');
        }


        // Bersihkan karakter yang tidak boleh untuk nama file
        $namaFile = preg_replace(
            '/[^A-Za-z0-9\-_]/',
            '_',
            $dokumen->nomor_dokumen
        );


        return response()->download(
            $file,
            'QR-'.$namaFile.'.png',
            [
                'Content-Type'=>'image/png'
            ]
        );
    }

        public function downloadJpg($id)
    {
        // 1. Cari data dokumen berdasarkan ID
        $dokumen = Dokumen::findOrFail($id);

        // 2. Proteksi Keamanan: Hanya admin atau pemilik dokumen yang bisa mendownload
        if (auth()->user()->role != 'admin' && $dokumen->user_id != auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke dokumen ini.');
        }

        // 3. Cek apakah file barcode sudah di-generate
        if (!$dokumen->barcode) {
            return redirect()
                ->back()
                ->with('error', 'Barcode belum di-generate. Silakan generate terlebih dahulu.');
        }

        // 4. Dapatkan path fisik file PNG asli
        $pngPath = storage_path('app/public/' . $dokumen->barcode);

        if (!File::exists($pngPath)) {
            return redirect()
                ->back()
                ->with('error', 'File barcode fisik tidak ditemukan di server.');
        }

        // 5. Buat nama file unduhan berformat .jpg yang rapi
        $slugNomor = Str::slug($dokumen->nomor_dokumen, '-');
        $slugJudul = Str::slug($dokumen->judul, '-');
        $downloadName = $slugNomor . '_' . $slugJudul . '.jpg';

        // 6. Proses konversi PNG ke JPG di memori (Tanpa mengotori storage)
        // Ambil gambar PNG asli
        $image = imagecreatefrompng($pngPath);
        
        // Buat canvas baru dengan ukuran yang sama
        $width = imagesx($image);
        $height = imagesy($image);
        $background = imagecreatetruecolor($width, $height);
        
        // Beri latar belakang putih (karena JPG tidak mendukung transparansi seperti PNG)
        $white = imagecolorallocate($background, 255, 255, 255);
        imagefill($background, 0, 0, $white);
        
        // Timpa gambar QR ke canvas latar belakang putih
        imagecopy($background, $image, 0, 0, 0, 0, $width, $height);

        // 7. Kirim file JPG ke browser sebagai response download
        return response()->streamDownload(function () use ($background) {
            // Output gambar ke sistem stream dengan kualitas maksimal (100)
            imagejpeg($background, null, 100);
            
            // Bersihkan memori server setelah selesai
            imagedestroy($background);
        }, $downloadName, [
            'Content-Type' => 'image/jpeg',
            'Content-Disposition' => 'attachment; filename="' . $downloadName . '"',
        ]);
    }

        public function verifikasi($uuid)
    {
        // Cari dokumen berdasarkan UUID beserta data usernya
        $dokumen = Dokumen::with('user')->where('uuid', $uuid)->firstOrFail();

        // Tampilkan halaman verifikasi
        return view('dokumen.verifikasi', compact('dokumen'));
    }


}
