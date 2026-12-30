<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Kegiatan Lapangan</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<main>
    <h1>Jadwal Kegiatan Lapangan</h1>

    <p><a href="{{ route('jadwal.daftar') }}">Lihat jadwal mendatang</a></p>

    @if (session('sukses'))
        <p class="pesan" role="status">{{ session('sukses') }}</p>
    @endif

    @if ($errors->any())
        <ul class="pesan pesan-galat" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('jadwal.cari') }}" method="get">
        <label for="nama">Nama kegiatan</label>
        <input id="nama" name="nama" maxlength="100" required value="{{ old('nama', request('nama')) }}">

        <label for="lokasi">Kelurahan</label>
        <select id="lokasi" name="lokasi" required>
            <option value="">Pilih kelurahan</option>
            @foreach (config('lokasi') as $kode => $namaLokasi)
                <option value="{{ $kode }}" @selected(old('lokasi', request('lokasi')) === $kode)>{{ $namaLokasi }}</option>
            @endforeach
        </select>

        <label for="tanggal">Tanggal</label>
        <input id="tanggal" type="date" name="tanggal" required
               min="{{ today()->toDateString() }}"
               max="{{ today()->addDays(2)->toDateString() }}"
               value="{{ old('tanggal', request('tanggal')) }}">

        <button type="submit">Cari slot</button>
    </form>

    @isset($gagal)
        <p class="pesan pesan-galat" role="alert">Data BMKG tidak bisa diambil. Coba lagi beberapa saat.</p>
    @endisset

    @isset($slot)
        <h2>{{ \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, j F Y') }}</h2>

        @if (count($slot) === 0)
            <p class="pesan">Tidak ada slot dengan cuaca baik. Pilih tanggal lain.</p>
        @else
            <ul class="daftar-slot">
                @foreach ($slot as $item)
                    <li>
                        <strong>{{ substr($item['local_datetime'], 11, 5) }} WIB</strong>
                        <span class="cuaca">
                            <img src="{{ str_replace(' ', '%20', $item['image']) }}" alt="" width="32" height="32">
                            {{ $item['weather_desc'] }}
                        </span>
                        <form action="{{ route('jadwal.simpan') }}" method="post">
                            @csrf
                            <input type="hidden" name="nama" value="{{ request('nama') }}">
                            <input type="hidden" name="lokasi" value="{{ request('lokasi') }}">
                            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                            <input type="hidden" name="waktu" value="{{ $item['local_datetime'] }}">
                            <button type="submit" aria-label="Pilih jam {{ substr($item['local_datetime'], 11, 5) }}">Pilih</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    @endisset

    <footer>Sumber data cuaca: BMKG (Badan Meteorologi, Klimatologi, dan Geofisika)</footer>
</main>
</body>
</html>