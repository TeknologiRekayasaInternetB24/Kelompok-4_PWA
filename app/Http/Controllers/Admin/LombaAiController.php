<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LombaAiRequest;
use App\Models\BidangLomba;
use App\Services\AiService;
use Illuminate\Http\JsonResponse;

/**
 * @fitur Endpoint tombol "Buat Deskripsi AI" dan "Tebak Jenjang AI" di form lomba admin.
 */
class LombaAiController extends Controller
{
    public function deskripsi(LombaAiRequest $request, AiService $ai): JsonResponse
    {
        $deskripsi = $ai->buatDeskripsiLomba(
            $request->string('judul')->toString(),
            BidangLomba::find($request->integer('bidang_id'))?->nama,
            $request->input('penyelenggara'),
        );

        return response()->json($deskripsi === null
            ? ['ok' => false, 'pesan' => 'AI belum bisa menyusun deskripsi. Silakan tulis manual.']
            : ['ok' => true, 'deskripsi' => $deskripsi, 'pesan' => 'Draf deskripsi dari AI sudah diisi. Periksa sebelum menyimpan.']);
    }

    public function jenjang(LombaAiRequest $request, AiService $ai): JsonResponse
    {
        $jenjang = $ai->tebakJenjang($request->string('judul')->toString(), $request->input('deskripsi'));

        return response()->json($jenjang === null
            ? ['ok' => false, 'pesan' => 'AI belum bisa menebak jenjang. Silakan isi manual.']
            : ['ok' => true, 'jenjang' => $jenjang, 'pesan' => "Jenjang diisi AI: {$jenjang}. Periksa sebelum menyimpan."]);
    }
}
