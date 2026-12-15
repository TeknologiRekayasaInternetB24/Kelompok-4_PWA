<?php

use App\Enums\Peran;
use App\Models\BidangLomba;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

/*
| @fitur Integrasi AI Groq di form lomba admin: tombol, otorisasi, guard clause, whitelist jenjang, dan fallback.
*/

function balasanGroq(string $isi): array
{
    return ['choices' => [['message' => ['content' => $isi]]]];
}

beforeEach(function () {
    config([
        'services.groq.key' => 'gsk_uji_rahasia',
        'services.groq.url' => 'https://api.groq.com/openai/v1/chat/completions',
        'services.groq.model' => 'llama-3.3-70b-versatile',
    ]);
});

it('menampilkan tombol AI di form tambah lomba', function () {
    $this->actingAs(buatPengguna(Peran::Admin))
        ->get(route('admin.lomba.create'))
        ->assertOk()
        ->assertSee('Buat Deskripsi AI')
        ->assertSee('Tebak Jenjang AI');
});

it('menolak endpoint AI untuk mahasiswa dan dosen', function (Peran $peran) {
    Http::fake();
    $pengguna = buatPengguna($peran);

    $this->actingAs($pengguna)->postJson(route('admin.lomba.ai.deskripsi'), ['judul' => 'Gemastik'])->assertForbidden();
    $this->actingAs($pengguna)->postJson(route('admin.lomba.ai.jenjang'), ['judul' => 'Gemastik'])->assertForbidden();

    Http::assertNothingSent();
})->with([Peran::Mahasiswa, Peran::Dosen]);

it('membuat draf deskripsi dari kategori dan bidang terpilih', function () {
    $pkm = BidangLomba::factory()->create(['nama' => 'PKM', 'slug' => 'pkm']);
    Http::fake(['api.groq.com/*' => Http::response(balasanGroq('"PKM Karsa Cipta menantang mahasiswa merancang prototipe."'))]);

    $this->actingAs(buatPengguna(Peran::Admin))
        ->postJson(route('admin.lomba.ai.deskripsi'), ['judul' => 'PKM Karsa Cipta (PKM-KC)', 'bidang_id' => $pkm->id])
        ->assertOk()
        ->assertJson(['ok' => true, 'deskripsi' => 'PKM Karsa Cipta menantang mahasiswa merancang prototipe.']);

    Http::assertSent(fn (Request $req) => $req->hasHeader('Authorization', 'Bearer gsk_uji_rahasia')
        && str_contains($req['messages'][1]['content'], 'Bidang: PKM'));
});

it('hanya menerima jenjang yang ada di daftar', function () {
    Http::fake(['api.groq.com/*' => Http::sequence()
        ->push(balasanGroq('D3/D4/S1'))
        ->push(balasanGroq('SD'))]);
    $admin = buatPengguna(Peran::Admin);

    $this->actingAs($admin)->postJson(route('admin.lomba.ai.jenjang'), ['judul' => 'Gemastik CTF'])
        ->assertOk()->assertJson(['ok' => true, 'jenjang' => 'D3/D4/S1']);

    $this->actingAs($admin)->postJson(route('admin.lomba.ai.jenjang'), ['judul' => 'Gemastik CTF'])
        ->assertOk()->assertJson(['ok' => false])->assertJsonMissing(['jenjang' => 'SD']);
});

it('tidak memanggil API saat API key kosong', function () {
    config(['services.groq.key' => null]);
    Http::fake();

    $this->actingAs(buatPengguna(Peran::Admin))
        ->postJson(route('admin.lomba.ai.deskripsi'), ['judul' => 'Gemastik'])
        ->assertOk()->assertJson(['ok' => false]);

    Http::assertNothingSent();
});

it('mewajibkan judul lomba', function () {
    Http::fake();

    $this->actingAs(buatPengguna(Peran::Admin))
        ->postJson(route('admin.lomba.ai.deskripsi'), ['judul' => ''])
        ->assertUnprocessable()->assertJsonValidationErrors('judul');

    Http::assertNothingSent();
});

it('mengembalikan fallback aman saat Groq gagal', function () {
    Http::fake(['api.groq.com/*' => Http::response(['error' => 'rate_limit'], 429)]);

    $this->actingAs(buatPengguna(Peran::Admin))
        ->postJson(route('admin.lomba.ai.deskripsi'), ['judul' => 'Gemastik'])
        ->assertOk()->assertJson(['ok' => false]);
});
