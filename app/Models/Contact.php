<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    protected $table = 'Contact';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'ContactPersoon',
        'Straatnaam',
        'Huisnummer',
        'Postcode',
        'Stad',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    public function leveranciers(): HasMany
    {
        return $this->hasMany(Leverancier::class, 'ContactId', 'Id');
    }
}
