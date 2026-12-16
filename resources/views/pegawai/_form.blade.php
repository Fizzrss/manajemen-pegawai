<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <!-- Foto Pegawai -->
    <div class="md:col-span-2">
        <label for="foto" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Foto Pegawai
        </label>
        <div class="flex flex-col gap-4 rounded-2xl border border-[#E2E8F0] bg-[#F3F6FC] p-4 sm:flex-row sm:items-center">
            <div class="relative h-20 w-20 shrink-0 overflow-hidden rounded-2xl border border-[#CBD5E1] bg-[#EBF1FE]">
                @if (isset($pegawai) && $pegawai->foto)
                    <img id="foto-preview"
                         src="{{ asset('storage/' . $pegawai->foto) }}"
                         alt="Foto {{ $pegawai->nama }}"
                         class="h-full w-full object-cover">
                    <div id="foto-placeholder" class="hidden h-full w-full items-center justify-center text-lg font-bold text-[#0A1680]">
                        <i data-lucide="users" class="h-7 w-7"></i>
                    </div>
                @else
                    <img id="foto-preview" src="" alt="Preview Foto" class="hidden h-full w-full object-cover">
                    <div id="foto-placeholder" class="flex h-full w-full items-center justify-center text-[#0A1680]">
                        <i data-lucide="users" class="h-7 w-7"></i>
                    </div>
                @endif
            </div>

            <div class="flex-1 space-y-2">
                <input id="foto"
                       name="foto"
                       type="file"
                       accept="image/jpeg,image/png,image/webp"
                       onchange="previewPegawaiFoto(this)"
                       class="block w-full cursor-pointer text-sm text-[#64748B] file:mr-3 file:cursor-pointer file:rounded-xl file:border-0 file:bg-[#0A1680] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white file:transition hover:file:bg-[#060E54]">
                <p class="text-xs text-[#8C8FA3]">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>

                @if (isset($pegawai) && $pegawai->foto)
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-red-600">
                        <input type="checkbox" name="hapus_foto" value="1" class="h-3.5 w-3.5 rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>Hapus foto saat ini</span>
                    </label>
                @endif
            </div>
        </div>
        @error('foto')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- NIP -->
    <div>
        <label for="nip" class="mb-1.5 block text-sm font-medium text-[#374151]">
            NIP <span class="text-red-500">*</span>
        </label>
        <input id="nip"
               name="nip"
               type="text"
               value="{{ old('nip', $pegawai->nip ?? '') }}"
               required
               maxlength="30"
               placeholder="Contoh: EMP-2026001"
               class="w-full rounded-xl border {{ $errors->has('nip') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
        @error('nip')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Nama Lengkap -->
    <div>
        <label for="nama" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Nama Lengkap <span class="text-red-500">*</span>
        </label>
        <input id="nama"
               name="nama"
               type="text"
               value="{{ old('nama', $pegawai->nama ?? '') }}"
               required
               maxlength="150"
               placeholder="Masukkan nama lengkap pegawai"
               class="w-full rounded-xl border {{ $errors->has('nama') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
        @error('nama')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Jenis Kelamin -->
    <div>
        <label for="jenis_kelamin" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Jenis Kelamin <span class="text-red-500">*</span>
        </label>
        <select id="jenis_kelamin"
                name="jenis_kelamin"
                required
                class="w-full rounded-xl border {{ $errors->has('jenis_kelamin') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
            <option value="">Pilih Jenis Kelamin</option>
            <option value="Laki-laki" {{ old('jenis_kelamin', $pegawai->jenis_kelamin ?? '') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ old('jenis_kelamin', $pegawai->jenis_kelamin ?? '') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
        @error('jenis_kelamin')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Status -->
    <div>
        <label for="status" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Status Pegawai <span class="text-red-500">*</span>
        </label>
        <select id="status"
                name="status"
                required
                class="w-full rounded-xl border {{ $errors->has('status') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
            <option value="Aktif" {{ old('status', $pegawai->status ?? 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Tidak Aktif" {{ old('status', $pegawai->status ?? '') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
        @error('status')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Jabatan -->
    <div>
        <label for="jabatan_id" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Jabatan <span class="text-red-500">*</span>
        </label>
        <select id="jabatan_id"
                name="jabatan_id"
                required
                class="w-full rounded-xl border {{ $errors->has('jabatan_id') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
            <option value="">Pilih Jabatan</option>
            @foreach ($jabatans as $jabatan)
                <option value="{{ $jabatan->id }}" {{ (string) old('jabatan_id', $pegawai->jabatan_id ?? '') === (string) $jabatan->id ? 'selected' : '' }}>
                    {{ $jabatan->nama_jabatan }}
                </option>
            @endforeach
        </select>
        @error('jabatan_id')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Departemen -->
    <div>
        <label for="departemen_id" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Departemen <span class="text-red-500">*</span>
        </label>
        <select id="departemen_id"
                name="departemen_id"
                required
                class="w-full rounded-xl border {{ $errors->has('departemen_id') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
            <option value="">Pilih Departemen</option>
            @foreach ($departemens as $departemen)
                <option value="{{ $departemen->id }}" {{ (string) old('departemen_id', $pegawai->departemen_id ?? '') === (string) $departemen->id ? 'selected' : '' }}>
                    {{ $departemen->nama_departemen }}
                </option>
            @endforeach
        </select>
        @error('departemen_id')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Tempat Lahir -->
    <div>
        <label for="tempat_lahir" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Tempat Lahir
        </label>
        <input id="tempat_lahir"
               name="tempat_lahir"
               type="text"
               value="{{ old('tempat_lahir', $pegawai->tempat_lahir ?? '') }}"
               maxlength="100"
               placeholder="Contoh: Jakarta"
               class="w-full rounded-xl border {{ $errors->has('tempat_lahir') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
        @error('tempat_lahir')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Tanggal Lahir -->
    <div>
        <label for="tanggal_lahir" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Tanggal Lahir
        </label>
        <input id="tanggal_lahir"
               name="tanggal_lahir"
               type="date"
               value="{{ old('tanggal_lahir', isset($pegawai) && $pegawai->tanggal_lahir ? $pegawai->tanggal_lahir->format('Y-m-d') : '') }}"
               class="w-full rounded-xl border {{ $errors->has('tanggal_lahir') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
        @error('tanggal_lahir')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Nomor HP -->
    <div>
        <label for="no_hp" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Nomor HP
        </label>
        <input id="no_hp"
            name="no_hp"
            type="text"
            inputmode="numeric"
            pattern="[0-9]*"
            value="{{ old('no_hp', $pegawai->no_hp ?? '') }}"
            maxlength="15"
            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
            placeholder="Contoh: 081234567890"
            class="w-full rounded-xl border {{ $errors->has('no_hp') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
        @error('no_hp')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Email -->
    <div>
        <label for="email" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Email
        </label>
        <input id="email"
               name="email"
               type="email"
               value="{{ old('email', $pegawai->email ?? '') }}"
               maxlength="150"
               placeholder="pegawai@perusahaan.com"
               class="w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
        @error('email')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Tanggal Masuk -->
    <div>
        <label for="tanggal_masuk" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Tanggal Masuk <span class="text-red-500">*</span>
        </label>
        <input id="tanggal_masuk"
               name="tanggal_masuk"
               type="date"
               value="{{ old('tanggal_masuk', isset($pegawai) && $pegawai->tanggal_masuk ? $pegawai->tanggal_masuk->format('Y-m-d') : date('Y-m-d')) }}"
               required
               class="w-full rounded-xl border {{ $errors->has('tanggal_masuk') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">
        @error('tanggal_masuk')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Alamat -->
    <div class="md:col-span-2">
        <label for="alamat" class="mb-1.5 block text-sm font-medium text-[#374151]">
            Alamat
        </label>
        <textarea id="alamat"
                  name="alamat"
                  rows="3"
                  placeholder="Masukkan alamat lengkap pegawai"
                  class="w-full rounded-xl border {{ $errors->has('alamat') ? 'border-red-400' : 'border-[#E5E7EB]' }} bg-white px-3.5 py-2.5 text-sm text-[#1F2937] outline-none transition focus:border-[#7C3AED] focus:ring-3 focus:ring-purple-200">{{ old('alamat', $pegawai->alamat ?? '') }}</textarea>
        @error('alamat')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
