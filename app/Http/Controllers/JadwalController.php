<?php

namespace App\Http\Controllers;

use App\Services\FilterSlot;
use App\Services\PrakiraanBmkg;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    public function index()
    {
        return view('jadwal');
    }

    public function cari(Request $request, PrakiraanBmkg $bmkg, FilterSlot $filterSlot)
    {
        $validator = Validator::make($request->query(), [
            'nama' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', Rule::in(array_keys(config('lokasi')))],
            'tanggal' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:'.today()->toDateString(),
                'before_or_equal:'.today()->addDays(2)->toDateString(),
            ],
        ], [
            'nama.required' => 'Nama kegiatan wajib diisi.',
            'nama.max' => 'Nama kegiatan maksimal 100 karakter.',
            'lokasi.*' => 'Pilih lokasi dari daftar.',
            'tanggal.*' => 'Pilih tanggal antara hari ini dan 2 hari ke depan.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('jadwal.index')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        try {
            $prakiraan = $bmkg->ambil($data['lokasi']);
        } catch (ConnectionException|RequestException) {
            return view('jadwal', ['gagal' => true]);
        }

        return view('jadwal', [
            'slot' => $filterSlot->filter($prakiraan, $data['tanggal'], now()->toDateTimeString()),
            'tanggal' => $data['tanggal'],
        ]);
    }
}