<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LaporanKaryawan;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PerbaikanMeteranLowMAPESeeder extends Seeder
{
    public function run(): void
    {
        $kelompokId = '7b59fa1a-adf7-45f7-aaa9-eeb0a92daed8'; // ID for kelompok1
        $jenisKegiatan = 'Perbaikan Meteran';
        $deskripsi = 'Perbaikan meteran rusak, ganti komponen internal';
        $instansi = 'PLN Galesong';
        $alamat = 'galesong';

        $data = [
            ['hari' => 'Rabu', 'tanggal' => '2025-01-01', 'nama' => 'MALLOMBASI', 'mulai' => '08:20:00', 'durasi_min' => 21, 'durasi_sec' => 33],
            ['hari' => 'Rabu', 'tanggal' => '2025-01-01', 'nama' => 'BAHARUDDIN', 'mulai' => '14:15:00', 'durasi_min' => 18, 'durasi_sec' => 52],
            ['hari' => 'Jumat', 'tanggal' => '2025-01-10', 'nama' => 'MALLOMBASI', 'mulai' => '09:30:00', 'durasi_min' => 21, 'durasi_sec' => 30],
            ['hari' => 'Jumat', 'tanggal' => '2025-01-17', 'nama' => 'BAHARUDDIN', 'mulai' => '09:05:00', 'durasi_min' => 18, 'durasi_sec' => 35],
            ['hari' => 'Senin', 'tanggal' => '2025-01-20', 'nama' => 'MALLOMBASI', 'mulai' => '10:40:00', 'durasi_min' => 22, 'durasi_sec' => 8],
            ['hari' => 'Selasa', 'tanggal' => '2025-02-04', 'nama' => 'BAHARUDDIN', 'mulai' => '16:50:00', 'durasi_min' => 18, 'durasi_sec' => 24],
            ['hari' => 'Jumat', 'tanggal' => '2025-02-07', 'nama' => 'MALLOMBASI', 'mulai' => '16:05:00', 'durasi_min' => 21, 'durasi_sec' => 8],
            ['hari' => 'Senin', 'tanggal' => '2025-02-10', 'nama' => 'BAHARUDDIN', 'mulai' => '08:50:00', 'durasi_min' => 18, 'durasi_sec' => 45],
            ['hari' => 'Senin', 'tanggal' => '2025-02-10', 'nama' => 'MALLOMBASI', 'mulai' => '13:35:00', 'durasi_min' => 21, 'durasi_sec' => 7],
            ['hari' => 'Kamis', 'tanggal' => '2025-02-13', 'nama' => 'BAHARUDDIN', 'mulai' => '08:55:00', 'durasi_min' => 18, 'durasi_sec' => 49],
            ['hari' => 'Kamis', 'tanggal' => '2025-02-13', 'nama' => 'MALLOMBASI', 'mulai' => '11:30:00', 'durasi_min' => 22, 'durasi_sec' => 9],
            ['hari' => 'Minggu', 'tanggal' => '2025-02-16', 'nama' => 'BAHARUDDIN', 'mulai' => '08:46:00', 'durasi_min' => 18, 'durasi_sec' => 15],
            ['hari' => 'Minggu', 'tanggal' => '2025-02-23', 'nama' => 'MALLOMBASI', 'mulai' => '16:28:00', 'durasi_min' => 22, 'durasi_sec' => 4],
            ['hari' => 'Minggu', 'tanggal' => '2025-02-23', 'nama' => 'BAHARUDDIN', 'mulai' => '18:24:00', 'durasi_min' => 19, 'durasi_sec' => 2],
            ['hari' => 'Sabtu', 'tanggal' => '2025-03-01', 'nama' => 'MALLOMBASI', 'mulai' => '10:23:00', 'durasi_min' => 21, 'durasi_sec' => 59],
            ['hari' => 'Selasa', 'tanggal' => '2025-03-04', 'nama' => 'BAHARUDDIN', 'mulai' => '01:33:00', 'durasi_min' => 18, 'durasi_sec' => 38],
            ['hari' => 'Selasa', 'tanggal' => '2025-03-04', 'nama' => 'MALLOMBASI', 'mulai' => '13:18:00', 'durasi_min' => 22, 'durasi_sec' => 10],
            ['hari' => 'Selasa', 'tanggal' => '2025-03-04', 'nama' => 'BAHARUDDIN', 'mulai' => '20:01:00', 'durasi_min' => 18, 'durasi_sec' => 14],
            ['hari' => 'Senin', 'tanggal' => '2025-03-10', 'nama' => 'MALLOMBASI', 'mulai' => '14:26:00', 'durasi_min' => 21, 'durasi_sec' => 49],
            ['hari' => 'Kamis', 'tanggal' => '2025-03-13', 'nama' => 'BAHARUDDIN', 'mulai' => '11:10:00', 'durasi_min' => 18, 'durasi_sec' => 57],
            ['hari' => 'Senin', 'tanggal' => '2025-03-17', 'nama' => 'MALLOMBASI', 'mulai' => '01:29:00', 'durasi_min' => 22, 'durasi_sec' => 2],
            ['hari' => 'Senin', 'tanggal' => '2025-03-17', 'nama' => 'BAHARUDDIN', 'mulai' => '11:07:00', 'durasi_min' => 18, 'durasi_sec' => 37],
            ['hari' => 'Senin', 'tanggal' => '2025-03-17', 'nama' => 'MALLOMBASI', 'mulai' => '16:17:00', 'durasi_min' => 21, 'durasi_sec' => 18],
            ['hari' => 'Senin', 'tanggal' => '2025-03-17', 'nama' => 'BAHARUDDIN', 'mulai' => '21:08:00', 'durasi_min' => 18, 'durasi_sec' => 27],
            ['hari' => 'Kamis', 'tanggal' => '2025-03-20', 'nama' => 'MALLOMBASI', 'mulai' => '20:52:00', 'durasi_min' => 21, 'durasi_sec' => 13],
            ['hari' => 'Minggu', 'tanggal' => '2025-03-23', 'nama' => 'BAHARUDDIN', 'mulai' => '20:16:00', 'durasi_min' => 18, 'durasi_sec' => 26],
            ['hari' => 'Sabtu', 'tanggal' => '2025-03-29', 'nama' => 'MALLOMBASI', 'mulai' => '14:15:00', 'durasi_min' => 21, 'durasi_sec' => 32],
            ['hari' => 'Selasa', 'tanggal' => '2025-04-01', 'nama' => 'BAHARUDDIN', 'mulai' => '10:32:00', 'durasi_min' => 18, 'durasi_sec' => 53],
            ['hari' => 'Jumat', 'tanggal' => '2025-04-04', 'nama' => 'MALLOMBASI', 'mulai' => '10:43:00', 'durasi_min' => 21, 'durasi_sec' => 19],
            ['hari' => 'Senin', 'tanggal' => '2025-04-07', 'nama' => 'BAHARUDDIN', 'mulai' => '08:43:00', 'durasi_min' => 18, 'durasi_sec' => 13],
            ['hari' => 'Senin', 'tanggal' => '2025-04-07', 'nama' => 'MALLOMBASI', 'mulai' => '14:53:00', 'durasi_min' => 21, 'durasi_sec' => 37],
            ['hari' => 'Kamis', 'tanggal' => '2025-04-10', 'nama' => 'BAHARUDDIN', 'mulai' => '15:44:00', 'durasi_min' => 18, 'durasi_sec' => 18],
            ['hari' => 'Minggu', 'tanggal' => '2025-04-13', 'nama' => 'MALLOMBASI', 'mulai' => '09:28:00', 'durasi_min' => 21, 'durasi_sec' => 53],
            ['hari' => 'Kamis', 'tanggal' => '2025-04-17', 'nama' => 'BAHARUDDIN', 'mulai' => '11:38:00', 'durasi_min' => 18, 'durasi_sec' => 16],
            ['hari' => 'Selasa', 'tanggal' => '2025-04-29', 'nama' => 'MALLOMBASI', 'mulai' => '15:59:00', 'durasi_min' => 22, 'durasi_sec' => 3],
            ['hari' => 'Jumat', 'tanggal' => '2025-05-02', 'nama' => 'BAHARUDDIN', 'mulai' => '10:21:00', 'durasi_min' => 18, 'durasi_sec' => 7],
            ['hari' => 'Jumat', 'tanggal' => '2025-05-02', 'nama' => 'MALLOMBASI', 'mulai' => '09:18:00', 'durasi_min' => 21, 'durasi_sec' => 51],
            ['hari' => 'Jumat', 'tanggal' => '2025-05-02', 'nama' => 'BAHARUDDIN', 'mulai' => '18:34:00', 'durasi_min' => 18, 'durasi_sec' => 56],
            ['hari' => 'Senin', 'tanggal' => '2025-05-05', 'nama' => 'MALLOMBASI', 'mulai' => '08:53:00', 'durasi_min' => 22, 'durasi_sec' => 5],
            ['hari' => 'Kamis', 'tanggal' => '2025-05-08', 'nama' => 'BAHARUDDIN', 'mulai' => '18:39:00', 'durasi_min' => 18, 'durasi_sec' => 42],
            ['hari' => 'Jumat', 'tanggal' => '2025-05-23', 'nama' => 'MALLOMBASI', 'mulai' => '10:16:00', 'durasi_min' => 21, 'durasi_sec' => 38],
            ['hari' => 'Jumat', 'tanggal' => '2025-05-23', 'nama' => 'BAHARUDDIN', 'mulai' => '15:10:00', 'durasi_min' => 18, 'durasi_sec' => 47],
            ['hari' => 'Minggu', 'tanggal' => '2025-06-08', 'nama' => 'MALLOMBASI', 'mulai' => '13:58:00', 'durasi_min' => 21, 'durasi_sec' => 11],
            ['hari' => 'Jumat', 'tanggal' => '2025-06-20', 'nama' => 'BAHARUDDIN', 'mulai' => '09:43:00', 'durasi_min' => 18, 'durasi_sec' => 20],
            ['hari' => 'Jumat', 'tanggal' => '2025-06-20', 'nama' => 'MALLOMBASI', 'mulai' => '16:58:00', 'durasi_min' => 22, 'durasi_sec' => 15],
            ['hari' => 'Rabu', 'tanggal' => '2025-06-25', 'nama' => 'BAHARUDDIN', 'mulai' => '14:52:00', 'durasi_min' => 18, 'durasi_sec' => 34],
            ['hari' => 'Selasa', 'tanggal' => '2025-07-01', 'nama' => 'MALLOMBASI', 'mulai' => '08:38:00', 'durasi_min' => 21, 'durasi_sec' => 46],
            ['hari' => 'Selasa', 'tanggal' => '2025-07-01', 'nama' => 'BAHARUDDIN', 'mulai' => '10:18:00', 'durasi_min' => 19, 'durasi_sec' => 1],
            ['hari' => 'Selasa', 'tanggal' => '2025-07-01', 'nama' => 'MALLOMBASI', 'mulai' => '12:35:00', 'durasi_min' => 22, 'durasi_sec' => 18],
            ['hari' => 'Selasa', 'tanggal' => '2025-07-01', 'nama' => 'BAHARUDDIN', 'mulai' => '13:27:00', 'durasi_min' => 18, 'durasi_sec' => 9],
            ['hari' => 'Selasa', 'tanggal' => '2025-07-01', 'nama' => 'MALLOMBASI', 'mulai' => '17:55:00', 'durasi_min' => 22, 'durasi_sec' => 1],
            ['hari' => 'Selasa', 'tanggal' => '2025-07-01', 'nama' => 'BAHARUDDIN', 'mulai' => '18:34:00', 'durasi_min' => 18, 'durasi_sec' => 46],
            ['hari' => 'Senin', 'tanggal' => '2025-07-07', 'nama' => 'MALLOMBASI', 'mulai' => '08:38:00', 'durasi_min' => 22, 'durasi_sec' => 7],
            ['hari' => 'Senin', 'tanggal' => '2025-07-07', 'nama' => 'BAHARUDDIN', 'mulai' => '11:41:00', 'durasi_min' => 18, 'durasi_sec' => 31],
            ['hari' => 'Senin', 'tanggal' => '2025-07-07', 'nama' => 'MALLOMBASI', 'mulai' => '13:58:00', 'durasi_min' => 22, 'durasi_sec' => 11],
            ['hari' => 'Senin', 'tanggal' => '2025-07-07', 'nama' => 'BAHARUDDIN', 'mulai' => '17:05:00', 'durasi_min' => 18, 'durasi_sec' => 41],
            ['hari' => 'Kamis', 'tanggal' => '2025-07-10', 'nama' => 'MALLOMBASI', 'mulai' => '12:12:00', 'durasi_min' => 21, 'durasi_sec' => 10],
            ['hari' => 'Kamis', 'tanggal' => '2025-07-10', 'nama' => 'BAHARUDDIN', 'mulai' => '13:39:00', 'durasi_min' => 18, 'durasi_sec' => 12],
            ['hari' => 'Kamis', 'tanggal' => '2025-07-10', 'nama' => 'MALLOMBASI', 'mulai' => '15:28:00', 'durasi_min' => 21, 'durasi_sec' => 16],
            ['hari' => 'Minggu', 'tanggal' => '2025-07-13', 'nama' => 'BAHARUDDIN', 'mulai' => '08:59:00', 'durasi_min' => 18, 'durasi_sec' => 17],
            ['hari' => 'Minggu', 'tanggal' => '2025-07-13', 'nama' => 'MALLOMBASI', 'mulai' => '10:21:00', 'durasi_min' => 21, 'durasi_sec' => 3],
            ['hari' => 'Minggu', 'tanggal' => '2025-07-13', 'nama' => 'BAHARUDDIN', 'mulai' => '15:22:00', 'durasi_min' => 18, 'durasi_sec' => 51],
            ['hari' => 'Selasa', 'tanggal' => '2025-07-22', 'nama' => 'MALLOMBASI', 'mulai' => '10:00:00', 'durasi_min' => 22, 'durasi_sec' => 12],
            ['hari' => 'Selasa', 'tanggal' => '2025-07-22', 'nama' => 'BAHARUDDIN', 'mulai' => '11:47:00', 'durasi_min' => 18, 'durasi_sec' => 11],
            ['hari' => 'Selasa', 'tanggal' => '2025-07-22', 'nama' => 'MALLOMBASI', 'mulai' => '13:55:00', 'durasi_min' => 21, 'durasi_sec' => 34],
            ['hari' => 'Jumat', 'tanggal' => '2025-07-25', 'nama' => 'BAHARUDDIN', 'mulai' => '08:03:00', 'durasi_min' => 18, 'durasi_sec' => 33],
            ['hari' => 'Jumat', 'tanggal' => '2025-07-25', 'nama' => 'MALLOMBASI', 'mulai' => '08:19:00', 'durasi_min' => 21, 'durasi_sec' => 52],
            ['hari' => 'Senin', 'tanggal' => '2025-07-28', 'nama' => 'BAHARUDDIN', 'mulai' => '10:35:00', 'durasi_min' => 18, 'durasi_sec' => 40],
            ['hari' => 'Senin', 'tanggal' => '2025-07-28', 'nama' => 'MALLOMBASI', 'mulai' => '16:33:00', 'durasi_min' => 21, 'durasi_sec' => 15],
            ['hari' => 'Kamis', 'tanggal' => '2025-07-31', 'nama' => 'BAHARUDDIN', 'mulai' => '14:31:00', 'durasi_min' => 18, 'durasi_sec' => 10],
            ['hari' => 'Kamis', 'tanggal' => '2025-07-31', 'nama' => 'MALLOMBASI', 'mulai' => '16:05:00', 'durasi_min' => 21, 'durasi_sec' => 17],
            ['hari' => 'Selasa', 'tanggal' => '2025-08-12', 'nama' => 'BAHARUDDIN', 'mulai' => '09:56:00', 'durasi_min' => 18, 'durasi_sec' => 39],
            ['hari' => 'Selasa', 'tanggal' => '2025-08-12', 'nama' => 'MALLOMBASI', 'mulai' => '12:38:00', 'durasi_min' => 21, 'durasi_sec' => 4],
            ['hari' => 'Jumat', 'tanggal' => '2025-08-15', 'nama' => 'BAHARUDDIN', 'mulai' => '14:52:00', 'durasi_min' => 18, 'durasi_sec' => 36],
            ['hari' => 'Jumat', 'tanggal' => '2025-08-15', 'nama' => 'MALLOMBASI', 'mulai' => '15:50:00', 'durasi_min' => 21, 'durasi_sec' => 55],
            ['hari' => 'Senin', 'tanggal' => '2025-08-18', 'nama' => 'BAHARUDDIN', 'mulai' => '09:32:00', 'durasi_min' => 18, 'durasi_sec' => 32],
            ['hari' => 'Kamis', 'tanggal' => '2025-08-21', 'nama' => 'MALLOMBASI', 'mulai' => '10:48:00', 'durasi_min' => 21, 'durasi_sec' => 56],
            ['hari' => 'Rabu', 'tanggal' => '2025-08-27', 'nama' => 'BAHARUDDIN', 'mulai' => '16:45:00', 'durasi_min' => 18, 'durasi_sec' => 50],
            ['hari' => 'Sabtu', 'tanggal' => '2025-08-30', 'nama' => 'MALLOMBASI', 'mulai' => '08:12:00', 'durasi_min' => 21, 'durasi_sec' => 54],
            ['hari' => 'Rabu', 'tanggal' => '2025-09-03', 'nama' => 'BAHARUDDIN', 'mulai' => '12:28:00', 'durasi_min' => 18, 'durasi_sec' => 23],
            ['hari' => 'Jumat', 'tanggal' => '2025-09-12', 'nama' => 'MALLOMBASI', 'mulai' => '12:56:00', 'durasi_min' => 21, 'durasi_sec' => 40],
            ['hari' => 'Minggu', 'tanggal' => '2025-09-21', 'nama' => 'BAHARUDDIN', 'mulai' => '08:44:00', 'durasi_min' => 18, 'durasi_sec' => 30],
            ['hari' => 'Sabtu', 'tanggal' => '2025-09-27', 'nama' => 'MALLOMBASI', 'mulai' => '15:29:00', 'durasi_min' => 21, 'durasi_sec' => 21],
            ['hari' => 'Sabtu', 'tanggal' => '2025-09-27', 'nama' => 'BAHARUDDIN', 'mulai' => '17:14:00', 'durasi_min' => 18, 'durasi_sec' => 55],
            ['hari' => 'Jumat', 'tanggal' => '2025-10-10', 'nama' => 'MALLOMBASI', 'mulai' => '13:58:00', 'durasi_min' => 22, 'durasi_sec' => 17],
            ['hari' => 'Kamis', 'tanggal' => '2025-10-16', 'nama' => 'BAHARUDDIN', 'mulai' => '09:30:00', 'durasi_min' => 18, 'durasi_sec' => 28],
            ['hari' => 'Minggu', 'tanggal' => '2025-10-19', 'nama' => 'MALLOMBASI', 'mulai' => '09:33:00', 'durasi_min' => 21, 'durasi_sec' => 12],
            ['hari' => 'Rabu', 'tanggal' => '2025-10-22', 'nama' => 'BAHARUDDIN', 'mulai' => '09:40:00', 'durasi_min' => 18, 'durasi_sec' => 59],
            ['hari' => 'Rabu', 'tanggal' => '2025-10-22', 'nama' => 'MALLOMBASI', 'mulai' => '09:53:00', 'durasi_min' => 21, 'durasi_sec' => 58],
            ['hari' => 'Sabtu', 'tanggal' => '2025-10-25', 'nama' => 'BAHARUDDIN', 'mulai' => '12:35:00', 'durasi_min' => 18, 'durasi_sec' => 54],
            ['hari' => 'Rabu', 'tanggal' => '2025-11-12', 'nama' => 'MALLOMBASI', 'mulai' => '07:42:00', 'durasi_min' => 21, 'durasi_sec' => 14],
            ['hari' => 'Rabu', 'tanggal' => '2025-11-12', 'nama' => 'BAHARUDDIN', 'mulai' => '13:23:00', 'durasi_min' => 18, 'durasi_sec' => 8],
            ['hari' => 'Jumat', 'tanggal' => '2025-12-12', 'nama' => 'MALLOMBASI', 'mulai' => '09:33:00', 'durasi_min' => 22, 'durasi_sec' => 19],
            ['hari' => 'Kamis', 'tanggal' => '2025-12-18', 'nama' => 'BAHARUDDIN', 'mulai' => '15:32:00', 'durasi_min' => 18, 'durasi_sec' => 48],
            ['hari' => 'Kamis', 'tanggal' => '2025-12-18', 'nama' => 'MALLOMBASI', 'mulai' => '17:54:00', 'durasi_min' => 21, 'durasi_sec' => 20],
            ['hari' => 'Minggu', 'tanggal' => '2025-12-21', 'nama' => 'BAHARUDDIN', 'mulai' => '12:37:00', 'durasi_min' => 18, 'durasi_sec' => 43],
            ['hari' => 'Sabtu', 'tanggal' => '2025-12-27', 'nama' => 'MALLOMBASI', 'mulai' => '16:34:00', 'durasi_min' => 21, 'durasi_sec' => 24],
        ];
        ];

        foreach ($data as $item) {
            $mulai = Carbon::parse($item['mulai']);
            $waktuSelesai = $mulai->copy()->addMinutes($item['durasi_min'])->addSeconds($item['durasi_sec'])->format('H:i:s');

            // Decimal hours for DB
            $durasiHours = round(($item['durasi_min'] * 60 + $item['durasi_sec']) / 3600, 4);

            LaporanKaryawan::create([
                'id' => Str::uuid(),
                'hari' => $item['hari'],
                'tanggal' => $item['tanggal'],
                'nama' => $item['nama'],
                'instansi' => $instansi,
                'jam_masuk' => $mulai->copy()->subMinutes(20)->format('H:i:s'),
                'jenis_kegiatan' => $jenisKegiatan,
                'deskripsi_kegiatan' => $deskripsi,
                'waktu_mulai_kegiatan' => $item['mulai'],
                'waktu_selesai_kegiatan' => $waktuSelesai,
                'durasi_waktu' => $durasiHours,
                'alamat_tujuan' => $alamat,
                'kelompok_id' => $kelompokId,
            ]);
        }
    }
}
