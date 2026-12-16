<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartemenController extends Controller
{
    /**
     * Tampilkan daftar departemen dengan pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $departemens = Departemen::query()
            ->withCount('pegawai')
            ->when($search !== '', fn ($q) => $q->where('nama_departemen', 'like', "%{$search}%"))
            ->orderBy('nama_departemen')
            ->paginate(10)
            ->withQueryString();

        return view('departemen.index', compact('departemens', 'search'));
    }

    /**
     * Simpan departemen baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_departemen' => ['required', 'string', 'max:100', 'unique:departemens,nama_departemen'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_departemen.required' => 'Nama departemen wajib diisi.',
            'nama_departemen.unique' => 'Nama departemen sudah ada.',
            'nama_departemen.max' => 'Nama departemen maksimal 100 karakter.',
        ]);

        Departemen::create($data);

        return redirect()->route('departemen.index')
            ->with('success', 'Data departemen berhasil ditambahkan.');
    }

    /**
     * Perbarui data departemen di database.
     */
    public function update(Request $request, Departemen $departemen): RedirectResponse
    {
        $data = $request->validate([
            'nama_departemen' => [
                'required',
                'string',
                'max:100',
                Rule::unique('departemens', 'nama_departemen')->ignore($departemen->id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_departemen.required' => 'Nama departemen wajib diisi.',
            'nama_departemen.unique' => 'Nama departemen sudah digunakan.',
            'nama_departemen.max' => 'Nama departemen maksimal 100 karakter.',
        ]);

        $departemen->update($data);

        return redirect()->route('departemen.index')
            ->with('success', 'Data departemen berhasil diperbarui.');
    }

    /**
     * Hapus departemen jika tidak sedang digunakan oleh pegawai.
     */
    public function destroy(Departemen $departemen): RedirectResponse
    {
        $jumlahPegawai = $departemen->pegawai()->count();

        if ($jumlahPegawai > 0) {
            return redirect()->route('departemen.index')
                ->with('error', "Departemen \"{$departemen->nama_departemen}\" tidak dapat dihapus karena masih digunakan oleh {$jumlahPegawai} pegawai.");
        }

        $nama = $departemen->nama_departemen;
        $departemen->delete();

        return redirect()->route('departemen.index')
            ->with('success', "Departemen \"{$nama}\" berhasil dihapus.");
    }
}
