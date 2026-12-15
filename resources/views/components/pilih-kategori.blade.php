{{--
    @fitur Kategori resmi per bidang, dipakai formulir lomba dan prestasi. Hanya pilihan milik bidang terpilih yang aktif
    dan ikut terkirim. Formulir induknya menyediakan `bidang` (id bidang terpilih) di x-data.
--}}
@props(['bidang', 'data'])
@php $kategoriTerpilih = old('kategori', $data->kategori); @endphp
@foreach ($bidang as $b)
    @if ($kelompok = $b->kategoriResmi())
        <div x-cloak x-show="bidang === '{{ $b->id }}'" class="space-y-1.5">
            <label for="kategori-{{ $b->slug }}" class="block text-sm font-medium text-text">Kategori atau skema {{ $b->nama }} <span class="text-danger" aria-hidden="true">*</span></label>
            <select id="kategori-{{ $b->slug }}" name="kategori" required x-bind:disabled="bidang !== '{{ $b->id }}'" @class(['field', 'field-error' => $errors->has('kategori')])
                @error('kategori') aria-invalid="true" aria-describedby="kategori-error" @enderror>
                <option value="">Pilih kategori atau skema</option>
                @if ($data->kategori && $data->bidang_id === $b->id && ! in_array($data->kategori, Arr::flatten($kelompok), true))
                    <option value="{{ $data->kategori }}" @selected($kategoriTerpilih === $data->kategori)>{{ $data->kategori }} (data lama)</option>
                @endif
                @foreach ($kelompok as $judulKelompok => $daftar)
                    <optgroup label="{{ $judulKelompok }}">
                        @foreach ($daftar as $k)
                            <option value="{{ $k }}" @selected($kategoriTerpilih === $k)>{{ $k }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>
    @endif
@endforeach
@error('kategori')<p id="kategori-error" class="flex items-center gap-1 text-sm text-danger"><x-icon name="warning" class="size-4" />{{ $message }}</p>@enderror
