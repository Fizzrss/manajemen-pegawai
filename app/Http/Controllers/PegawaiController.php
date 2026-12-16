<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    /**
     * Tampilkan daftar pegawai dengan pencarian, filter, dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $departemenId = $request->input('departemen_id');
        $jabatanId = $request->input('jabatan_id');
        $status = $request->input('status');

        $pegawai = Pegawai::query()
            ->with(['jabatan', 'departemen'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nip', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->when($departemenId, fn ($q) => $q->where('departemen_id', $departemenId))
            ->when($jabatanId, fn ($q) => $q->where('jabatan_id', $jabatanId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $departemens = Departemen::orderBy('nama_departemen')->get(['id', 'nama_departemen']);
        $jabatans = Jabatan::orderBy('nama_jabatan')->get(['id', 'nama_jabatan']);

        return view('pegawai.index', compact(
            'pegawai',
            'departemens',
            'jabatans',
            'search',
            'departemenId',
            'jabatanId',
            'status'
        ));
    }

    /**
     * Tampilkan form tambah pegawai baru.
     */
    public function create(): View
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get(['id', 'nama_jabatan']);
        $departemens = Departemen::orderBy('nama_departemen')->get(['id', 'nama_departemen']);

        return view('pegawai.create', compact('jabatans', 'departemens'));
    }

    /**
     * Simpan data pegawai baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePegawai($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pegawai', 'public');
        }

        Pegawai::create($data);

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail data pegawai.
     */
    public function show(Pegawai $pegawai): View
    {
        $pegawai->load(['jabatan', 'departemen']);

        return view('pegawai.show', compact('pegawai'));
    }

    /**
     * Tampilkan form edit pegawai.
     */
    public function edit(Pegawai $pegawai): View
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get(['id', 'nama_jabatan']);
        $departemens = Departemen::orderBy('nama_departemen')->get(['id', 'nama_departemen']);

        return view('pegawai.edit', compact('pegawai', 'jabatans', 'departemens'));
    }

    /**
     * Perbarui data pegawai di database.
     */
    public function update(Request $request, Pegawai $pegawai): RedirectResponse
    {
        $data = $this->validatePegawai($request, $pegawai);

        if ($request->boolean('hapus_foto') && $pegawai->foto) {
            Storage::disk('public')->delete($pegawai->foto);
            $data['foto'] = null;
        }

        if ($request->hasFile('foto')) {
            if ($pegawai->foto) {
                Storage::disk('public')->delete($pegawai->foto);
            }
            $data['foto'] = $request->file('foto')->store('pegawai', 'public');
        }

        $pegawai->update($data);

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Hapus data pegawai dari database.
     */
    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        $nama = $pegawai->nama;

        if ($pegawai->foto) {
            Storage::disk('public')->delete($pegawai->foto);
        }

        $pegawai->delete();

        return redirect()->route('pegawai.index')
            ->with('success', "Data pegawai {$nama} berhasil dihapus.");
    }

    /**
     * Validasi terpusat untuk tambah dan edit pegawai.
     *
     * @return array<string, mixed>
     */
    private function validatePegawai(Request $request, ?Pegawai $pegawai = null): array
    {
        return $request->validate([
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pegawai', 'nip')->ignore($pegawai?->id),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'no_hp' => ['nullable', 'regex:/^[0-9]+$/', 'max:20'],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('pegawai', 'email')->ignore($pegawai?->id),
            ],
            'jabatan_id' => ['required', 'exists:jabatans,id'],
            'departemen_id' => ['required', 'exists:departemens,id'],
            'tanggal_masuk' => ['required', 'date'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar pada pegawai lain.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka.',
            'no_hp.max' => 'Nomor HP maksimal 15 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh pegawai lain.',
            'jabatan_id.required' => 'Jabatan wajib dipilih.',
            'departemen_id.required' => 'Departemen wajib dipilih.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'status.required' => 'Status pegawai wajib dipilih.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }
}
