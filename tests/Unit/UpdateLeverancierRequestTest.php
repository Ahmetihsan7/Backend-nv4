<?php

namespace Tests\Unit;

use App\Http\Requests\UpdateLeverancierRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UpdateLeverancierRequestTest extends TestCase
{
    public function test_supplier_update_accepts_the_requested_fields(): void
    {
        $validator = Validator::make([
            'Naam' => 'Astra Sweets',
            'ContactPersoon' => 'Jasper del Monte',
            'LeverancierNummer' => 'L1029284315',
            'Mobiel' => '06-39398825',
            'Straatnaam' => 'Den Dolderlaan',
            'Huisnummer' => null,
            'Postcode' => null,
            'Stad' => null,
        ], (new UpdateLeverancierRequest)->rules());

        $this->assertTrue($validator->passes());
    }

    public function test_supplier_update_rejects_missing_required_fields_and_overlong_values(): void
    {
        $validator = Validator::make([
            'Naam' => '',
            'ContactPersoon' => 'Jasper del Monte',
            'LeverancierNummer' => 'L1029284315',
            'Mobiel' => str_repeat('1', 21),
            'Straatnaam' => null,
            'Huisnummer' => null,
            'Postcode' => null,
            'Stad' => null,
        ], (new UpdateLeverancierRequest)->rules());

        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('Naam', $validator->errors()->toArray());
        $this->assertArrayHasKey('Mobiel', $validator->errors()->toArray());
    }
}
