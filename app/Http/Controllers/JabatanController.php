<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JabatanController extends Controller
{
    /**
     * Tampilkan daftar jabatan dengan pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $jabatans = Jabatan::query()
            ->withCount('pegawai')
            ->when($search !== '', fn ($q) => $q->where('nama_jabatan', 'like', "%{$search}%"))
            ->orderBy('nama_jabatan')
            ->paginate(10)
            ->withQueryString();

        return view('jabatan.index', compact('jabatans', 'search'));
    }

    /**
     * Simpan jabatan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_jabatan' => ['required', 'string', 'max:100', 'unique:jabatans,nama_jabatan'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.unique' => 'Nama jabatan sudah ada.',
            'nama_jabatan.max' => 'Nama jabatan maksimal 100 karakter.',
        ]);

        Jabatan::create($data);

        return redirect()->route('jabatan.index')
            ->with('success', 'Data jabatan berhasil ditambahkan.');
    }

    /**
     * Perbarui data jabatan di database.
     */
    public function update(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $data = $request->validate([
            'nama_jabatan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jabatans', 'nama_jabatan')->ignore($jabatan->id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.unique' => 'Nama jabatan sudah digunakan.',
            'nama_jabatan.max' => 'Nama jabatan maksimal 100 karakter.',
        ]);

        $jabatan->update($data);

        return redirect()->route('jabatan.index')
            ->with('success', 'Data jabatan berhasil diperbarui.');
    }

    /**
     * Hapus jabatan jika tidak sedang digunakan oleh pegawai.
     */
    public function destroy(Jabatan $jabatan): RedirectResponse
    {
        $jumlahPegawai = $jabatan->pegawai()->count();

        if ($jumlahPegawai > 0) {
            return redirect()->route('jabatan.index')
                ->with('error', "Jabatan \"{$jabatan->nama_jabatan}\" tidak dapat dihapus karena masih digunakan oleh {$jumlahPegawai} pegawai.");
        }

        $nama = $jabatan->nama_jabatan;
        $jabatan->delete();

        return redirect()->route('jabatan.index')
            ->with('success', "Jabatan \"{$nama}\" berhasil dihapus.");
    }
}
