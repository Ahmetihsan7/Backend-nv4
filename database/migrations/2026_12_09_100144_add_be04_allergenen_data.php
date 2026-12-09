<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $this->insertMissing('Product', [
                'Id' => 14, 'Naam' => 'Drop ninja’s', 'Barcode' => '8719587323277',
            ], ['Barcode' => '8719587323277']);
            $this->insertMissing('Leverancier', [
                'Id' => 7, 'Naam' => 'Hom Ken Food', 'ContactPersoon' => 'Hom Ken',
                'LeverancierNummer' => 'L1029234599', 'Mobiel' => '06-23458477', 'ContactId' => null,
            ], ['LeverancierNummer' => 'L1029234599']);
            $this->insertMissing('ProductPerAllergeen', [
                'Id' => 13, 'ProductId' => 14, 'AllergeenId' => 5,
            ], ['ProductId' => 14, 'AllergeenId' => 5]);
            $this->insertMissing('ProductPerLeverancier', [
                'Id' => 18, 'LeverancierId' => 7, 'ProductId' => 14,
                'DatumLevering' => '2023-04-14', 'Aantal' => 20, 'DatumEerstVolgendeLevering' => null,
            ], ['LeverancierId' => 7, 'ProductId' => 14, 'DatumLevering' => '2023-04-14']);

            $adressen = [
                1 => ['L1029384719', 'Bert van Linge', 'Van Gilslaan', '34', '1045CB', 'Hilvarenbeek'],
                2 => ['L1029284315', 'Jasper del Monte', 'Den Dolderpad', '2', '1067RC', 'Utrecht'],
                3 => ['L1029324748', 'Sven Stalman', 'Fredo Raalteweg', '257', '1236OP', 'Nijmegen'],
                4 => ['L1023845773', 'Joyce Stelterberg', 'Bertrand Russellhof', '21', '2034AP', 'Den Haag'],
                5 => ['L1023857736', 'Remco Veenstra', 'Leon van Bonstraat', '213', '145XC', 'Lunteren'],
                6 => ['L1029234586', 'Johan Nooij', 'Bea van Lingenlaan', '234', '2197FG', 'Sint Pancras'],
            ];

            foreach ($adressen as $id => [$nummer, $persoon, $straat, $huisnummer, $postcode, $stad]) {
                $leverancier = DB::table('Leverancier')->where('Id', $id)
                    ->where('LeverancierNummer', $nummer)->where('ContactPersoon', $persoon)
                    ->where('ContactId', $id)->first();
                if ($leverancier === null) {
                    continue;
                }

                foreach (['Straatnaam' => $straat, 'Huisnummer' => $huisnummer, 'Postcode' => $postcode, 'Stad' => $stad] as $kolom => $waarde) {
                    DB::table('Contact')->where('Id', $id)->whereNull($kolom)->update([$kolom => $waarde]);
                }
            }
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Deze migratie wordt niet teruggedraaid om bestaande gegevens te behouden.');
    }

    /**
     * @param  array<string, mixed>  $record
     * @param  array<string, mixed>  $identiteit
     */
    private function insertMissing(string $tabel, array $record, array $identiteit): void
    {
        $bestaand = DB::table($tabel)->where('Id', $record['Id'])->first();

        if ($bestaand !== null) {
            foreach ($record as $kolom => $waarde) {
                if ((string) $bestaand->$kolom !== (string) $waarde || (($bestaand->$kolom === null) !== ($waarde === null))) {
                    throw new RuntimeException("Bestaand record {$tabel} met ID {$record['Id']} wijkt af; er is niets overschreven.");
                }
            }

            return;
        }

        if (DB::table($tabel)->where($identiteit)->exists()) {
            throw new RuntimeException("Een record in {$tabel} bestaat al onder een ander ID; controleer de gegevens.");
        }

        DB::table($tabel)->insert($record + [
            'IsActief' => 1,
            'DatumAangemaakt' => now(),
            'DatumGewijzigd' => now(),
        ]);
    }
};
