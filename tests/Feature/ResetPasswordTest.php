<?php

use App\Enums\Peran;
use App\Models\AuditLog;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

it('menampilkan form lupa password dan tautannya di halaman login', function () {
    $this->get(route('login'))->assertOk()->assertSee(route('password.request'));
    $this->get(route('password.request'))->assertOk()->assertSee('Kirim tautan reset');
});

it('mengirim tautan reset ke email akun yang terdaftar', function () {
    Notification::fake();
    $user = buatPengguna(Peran::Mahasiswa);

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect()
        ->assertSessionHas('success');

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notifikasi) use ($user) {
        $surat = $notifikasi->toMail($user);

        return $surat->subject === 'Reset password akun AKSARA'
            && str_contains($surat->actionUrl, route('password.reset', $notifikasi->token));
    });
});

it('memberi pesan yang sama untuk email yang tidak terdaftar', function () {
    Notification::fake();
    $user = buatPengguna(Peran::Mahasiswa);

    $terdaftar = $this->post(route('password.email'), ['email' => $user->email])->getSession()->get('success');
    $tidakAda = $this->post(route('password.email'), ['email' => 'tidakada@contoh.test'])->getSession()->get('success');

    expect($tidakAda)->toBe($terdaftar);
    Notification::assertSentTimes(ResetPassword::class, 1);
});

it('mengganti password dengan token yang sah lalu bisa login', function () {
    $user = buatPengguna(Peran::Mahasiswa);
    $token = Password::createToken($user);

    $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->assertOk()
        ->assertSee($user->email);

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'sandi-baru-123',
        'password_confirmation' => 'sandi-baru-123',
    ])->assertRedirect(route('login'))->assertSessionHas('success');

    expect(Hash::check('sandi-baru-123', $user->fresh()->password))->toBeTrue()
        ->and(AuditLog::where('aksi', 'akun.password_direset')->exists())->toBeTrue();

    $this->post('/login', ['email' => $user->email, 'password' => 'sandi-baru-123'])
        ->assertRedirect(route('dashboard'));
});

it('menolak token yang salah dan tidak mengubah password', function () {
    $user = buatPengguna(Peran::Mahasiswa);

    $this->post(route('password.update'), [
        'token' => 'token-palsu',
        'email' => $user->email,
        'password' => 'sandi-baru-123',
        'password_confirmation' => 'sandi-baru-123',
    ])->assertSessionHasErrors('email');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('membatasi laju permintaan tautan reset', function () {
    Notification::fake();
    $batas = (int) config('aksara.rate_limit.lupa_password_per_jam');

    foreach (range(1, $batas) as $percobaan) {
        $this->post(route('password.email'), ['email' => "orang{$percobaan}@contoh.test"]);
    }

    $this->post(route('password.email'), ['email' => 'lagi@contoh.test'])->assertTooManyRequests();
});
