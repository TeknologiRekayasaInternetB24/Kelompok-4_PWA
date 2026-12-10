<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berkas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'berkas';

    protected $fillable = ['pendaftaran_id', 'jenis', 'nama_asli', 'path', 'mime', 'ukuran', 'diunggah_oleh'];

    protected $hidden = ['path'];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diunggah_oleh');
    }

    public function labelJenis(): string
    {
        return config("aksara.berkas.jenis.{$this->jenis}.label", $this->jenis);
    }
}
