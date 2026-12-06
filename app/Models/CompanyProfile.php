<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'tagline',
        'description',
        'vision',
        'mission',
        'address',
        'phone',
        'email',
        'founded_year',
        'logo',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'founded_year' => 'integer',
    ];

    /** Profil yang sedang aktif (ditampilkan di website). */
    public static function active(): ?self
    {
        return static::where('is_active', true)->latest('updated_at')->first()
            ?? static::latest('updated_at')->first();
    }

    /** Misi disimpan satu poin per baris; diubah menjadi array untuk ditampilkan. */
    public function missionList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->mission))));
    }

    /** Menjadikan profil ini satu-satunya yang aktif. */
    public function activate(): void
    {
        static::whereKeyNot($this->id)->update(['is_active' => false]);
        $this->update(['is_active' => true]);
    }
}
