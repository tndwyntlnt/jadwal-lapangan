<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Services\FilterSlot;
use App\Services\PrakiraanBmkg;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    public function __construct(
        private PrakiraanBmkg $bmkg,
        private FilterSlot $filterSlot,
    ) {}

    public function index()
    {
        return view('jadwal');
    }

    public function daftar()
    {
        return view('daftar', [
            'kegiatan' => Kegiatan::where('waktu', '>=', now())->orderBy('waktu')->get(),
        ]);
    }

    public function konfirmasi(Kegiatan $kegiatan)
    {
        $kegiatan->dikonfirmasi_pada ??= now();
        $kegiatan->save();

        return redirect()->route('jadwal.daftar')->with('sukses', 'Jadwal dikonfirmasi.');
    }

    public function cari(Request $request)
    {
        $validator = $this->validasi($request->query());

        if ($validator->fails()) {
            return redirect()->route('jadwal.index')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        try {
            $slot = $this->cariSlot($data);
        } catch (ConnectionException|RequestException) {
            return view('jadwal', ['gagal' => true]);
        }

        return view('jadwal', ['slot' => $slot, 'tanggal' => $data['tanggal']]);
    }

    public function simpan(Request $request)
    {
        $validator = $this->validasi($request->post(), ['waktu' => ['required', 'string']]);

        if ($validator->fails()) {
            return redirect()->route('jadwal.index')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        // Slot dicek ulang di server karena input tersembunyi bisa diubah dari browser.
        try {
            $dipilih = collect($this->cariSlot($data))->firstWhere('local_datetime', $data['waktu']);
        } catch (ConnectionException|RequestException) {
            return redirect()->route('jadwal.index')
                ->withErrors('Data BMKG tidak bisa diambil. Jadwal belum disimpan.')
                ->withInput();
        }

        if (! $dipilih) {
            return redirect()->route('jadwal.index')
                ->withErrors('Slot itu sudah tidak tersedia. Cari ulang.')
                ->withInput();
        }

        Kegiatan::create([
            'nama' => $data['nama'],
            'kode_lokasi' => $data['lokasi'],
            'waktu' => $dipilih['local_datetime'],
            'cuaca' => $dipilih['weather_desc'],
        ]);

        return redirect()->route('jadwal.index')->with('sukses', 'Jadwal disimpan.');
    }

    private function validasi(array $input, array $aturanTambahan = [])
    {
        return Validator::make($input, [
            'nama' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', Rule::in(array_keys(config('lokasi')))],
            'tanggal' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:'.today()->toDateString(),
                'before_or_equal:'.today()->addDays(2)->toDateString(),
            ],
            ...$aturanTambahan,
        ], [
            'nama.required' => 'Nama kegiatan wajib diisi.',
            'nama.max' => 'Nama kegiatan maksimal 100 karakter.',
            'lokasi.*' => 'Pilih lokasi dari daftar.',
            'tanggal.*' => 'Pilih tanggal antara hari ini dan 2 hari ke depan.',
            'waktu.*' => 'Pilih salah satu slot.',
        ]);
    }

    private function cariSlot(array $data): array
    {
        return $this->filterSlot->filter(
            $this->bmkg->ambil($data['lokasi']),
            $data['tanggal'],
            now()->toDateTimeString(),
        );
    }
}