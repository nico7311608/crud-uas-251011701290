<?php

namespace App\Http\Controllers;

use App\Models\Parkir;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ParkirController extends Controller
{
    private function rules(): array
    {
        return [
            'nomor_plat'      => 'required|string|max:15',
            'jenis_kendaraan' => 'required|in:Motor,Mobil,Truk,Bus',
            'nama_pemilik'    => 'required|string|max:100',
            'jam_masuk'       => 'required|date',
            'jam_keluar'      => 'nullable|date|after_or_equal:jam_masuk',
            'gambar'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'required'                  => ':attribute wajib diisi.',
            'image'                     => ':attribute harus berupa gambar.',
            'max'                       => ':attribute terlalu besar/panjang.',
            'jam_keluar.after_or_equal' => 'Jam keluar tidak boleh lebih awal dari jam masuk.',
        ];
    }

    private function attributes(): array
    {
        return [
            'nomor_plat'      => 'Nomor plat',
            'jenis_kendaraan' => 'Jenis kendaraan',
            'nama_pemilik'    => 'Nama pemilik',
            'jam_masuk'       => 'Jam masuk',
            'jam_keluar'      => 'Jam keluar',
            'gambar'          => 'Gambar',
        ];
    }

    public function index()
    {
        $parkir = Parkir::latest('id_parkir')->get();
        return view('parkir.index', compact('parkir'));
    }

    public function create()
    {
        return view('parkir.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());
        $data['nomor_plat'] = strtoupper($data['nomor_plat']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('parkir', 'public');
        }

        Parkir::create($data);
        return redirect()->route('parkir.index')->with('success', 'Data parkir berhasil ditambahkan.');
    }

    public function edit(Parkir $parkir)
    {
        return view('parkir.edit', compact('parkir'));
    }

    public function update(Request $request, Parkir $parkir)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());
        $data['nomor_plat'] = strtoupper($data['nomor_plat']);

        if ($request->hasFile('gambar')) {
            if ($parkir->gambar) {
                Storage::disk('public')->delete($parkir->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('parkir', 'public');
        }

        $parkir->update($data);
        return redirect()->route('parkir.index')->with('success', 'Data parkir berhasil diperbarui.');
    }

    public function destroy(Parkir $parkir)
    {
        if ($parkir->gambar) {
            Storage::disk('public')->delete($parkir->gambar);
        }
        $parkir->delete();
        return redirect()->route('parkir.index')->with('success', 'Data parkir berhasil dihapus.');
    }

    public function exportPdf()
    {
        $parkir = Parkir::orderBy('id_parkir')->get();
        return Pdf::loadView('parkir.pdf', compact('parkir'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-parkir.pdf');
    }
}