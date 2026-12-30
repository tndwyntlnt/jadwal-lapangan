<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Mendatang</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<main>
    <h1>Jadwal Mendatang</h1>
    <p><a href="{{ route('jadwal.index') }}">Buat jadwal baru</a></p>

    @if (session('sukses'))
        <p class="pesan" role="status">{{ session('sukses') }}</p>
    @endif

    @if ($kegiatan->isEmpty())
        <p class="pesan">Belum ada jadwal mendatang.</p>
    @else
        <ul class="daftar-jadwal">
            @foreach ($kegiatan as $item)
                <li>
                    <strong>{{ $item->nama }}</strong>
                    <div>{{ $item->waktu->locale('id')->translatedFormat('l, j F Y, H:i') }} WIB</div>
                    <div>{{ config('lokasi')[$item->kode_lokasi] ?? $item->kode_lokasi }}, {{ $item->cuaca }}</div>
                    @if ($item->dikonfirmasi_pada)
                        <div><strong>Sudah dikonfirmasi</strong></div>
                    @else
                        <form action="{{ route('jadwal.konfirmasi', $item) }}" method="post">
                            @csrf
                            <button type="submit" aria-label="Konfirmasi {{ $item->nama }}">Konfirmasi</button>
                        </form>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    <footer>Sumber data cuaca: BMKG (Badan Meteorologi, Klimatologi, dan Geofisika)</footer>
</main>
</body>
</html>