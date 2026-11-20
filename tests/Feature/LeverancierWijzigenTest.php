<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LeverancierWijzigenTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createSupplierTables();
        $this->seedSuppliers();
    }

    public function test_guest_is_redirected_to_login_from_the_edit_overview(): void
    {
        $this->get(route('leverancier.wijzigen.index'))
            ->assertRedirect(route('login'));
    }

    public function test_overview_shows_four_suppliers_per_page_and_keeps_a_second_page(): void
    {
        $response = $this->actingAs(User::factory()->make())
            ->get(route('leverancier.wijzigen.index'));

        $response->assertOk()
            ->assertSee('Overzicht Leveranciers')
            ->assertSee('Naam')
            ->assertSee('Contactpersoon')
            ->assertSee('Leveranciernummer')
            ->assertSee('Mobiel')
            ->assertSee('Leverancier Details')
            ->assertSee('Astra Sweets')
            ->assertSee('Haribo')
            ->assertDontSee('Venco')
            ->assertSee('page=2')
            ->assertSee(route('leverancier.wijzigen.show', 2), false);

        $this->actingAs(User::factory()->make())
            ->get(route('leverancier.wijzigen.index', ['page' => 2]))
            ->assertSee('Venco')
            ->assertSee('Quality Street');
    }

    public function test_supplier_details_and_edit_form_show_the_existing_values(): void
    {
        $this->actingAs(User::factory()->make())
            ->get(route('leverancier.wijzigen.show', 2))
            ->assertOk()
            ->assertSee('Astra Sweets')
            ->assertSee('Jasper del Monte')
            ->assertSee('L1029284315')
            ->assertSee('06-39398734')
            ->assertSee('Wijzig')
            ->assertSee('Terug')
            ->assertSee('Home');

        $this->get(route('leverancier.wijzigen.edit', 2))
            ->assertOk()
            ->assertSee('name="Naam"', false)
            ->assertSee('value="Astra Sweets"', false)
            ->assertSee('name="Mobiel"', false)
            ->assertSee('value="06-39398734"', false)
            ->assertSee('Sla op')
            ->assertSee('Terug')
            ->assertSee('Home');
    }

    public function test_astra_sweets_update_persists_both_supplier_and_contact_data(): void
    {
        $response = $this->actingAs(User::factory()->make())
            ->put(route('leverancier.wijzigen.update', 2), $this->supplierData(2, [
                'Mobiel' => '06-39398825',
                'Straatnaam' => 'Den Dolderlaan',
            ]));

        $response->assertRedirect(route('leverancier.wijzigen.melding', 2));

        $this->get(route('leverancier.wijzigen.melding', 2))
            ->assertOk()
            ->assertSee('De wijzigingen zijn doorgevoerd')
            ->assertSee('}, 3000);', false)
            ->assertSee(route('leverancier.wijzigen.show', 2), false);

        $this->get(route('leverancier.wijzigen.show', 2))
            ->assertSee('06-39398825')
            ->assertSee('Den Dolderlaan');

        $this->assertDatabaseHas('Leverancier', [
            'Id' => 2,
            'Mobiel' => '06-39398825',
            'ContactPersoon' => 'Jasper del Monte',
        ]);
        $this->assertDatabaseHas('Contact', [
            'Id' => 2,
            'Straatnaam' => 'Den Dolderlaan',
            'ContactPersoon' => 'Jasper del Monte',
        ]);
    }

    public function test_de_bron_technical_failure_leaves_supplier_and_contact_unchanged(): void
    {
        config()->set('leverancier.simulate_update_failure', true);

        $response = $this->actingAs(User::factory()->make())
            ->put(route('leverancier.wijzigen.update', 5), $this->supplierData(5, [
                'Mobiel' => '06-39398825',
            ]));

        $response->assertRedirect(route('leverancier.wijzigen.melding', 5));

        $this->get(route('leverancier.wijzigen.melding', 5))
            ->assertOk()
            ->assertSee('Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens')
            ->assertSee('}, 3000);', false)
            ->assertSee(route('leverancier.wijzigen.show', 5), false);

        $this->assertDatabaseHas('Leverancier', [
            'Id' => 5,
            'Mobiel' => '06-34291234',
        ]);
        $this->assertDatabaseHas('Contact', [
            'Id' => 5,
            'ContactPersoon' => 'Remco Veenstra',
            'Straatnaam' => null,
        ]);
    }

    public function test_invalid_supplier_data_is_rejected_without_database_changes(): void
    {
        $gegevens = $this->supplierData(2);
        $gegevens['Naam'] = '';

        $this->actingAs(User::factory()->make())
            ->from(route('leverancier.wijzigen.edit', 2))
            ->put(route('leverancier.wijzigen.update', 2), $gegevens)
            ->assertRedirect(route('leverancier.wijzigen.edit', 2))
            ->assertSessionHasErrors(['Naam']);

        $this->assertDatabaseHas('Leverancier', [
            'Id' => 2,
            'Naam' => 'Astra Sweets',
            'Mobiel' => '06-39398734',
        ]);
    }

    /**
     * @param  array<string, string|null>  $overrides
     * @return array<string, string|null>
     */
    private function supplierData(int $supplierId, array $overrides = []): array
    {
        $supplier = DB::table('Leverancier')->where('Id', $supplierId)->first();
        $contact = DB::table('Contact')->where('Id', $supplierId)->first();

        return array_replace([
            'Naam' => $supplier->Naam,
            'ContactPersoon' => $contact->ContactPersoon,
            'LeverancierNummer' => $supplier->LeverancierNummer,
            'Mobiel' => $supplier->Mobiel,
            'Straatnaam' => $contact->Straatnaam,
            'Huisnummer' => $contact->Huisnummer,
            'Postcode' => $contact->Postcode,
            'Stad' => $contact->Stad,
        ], $overrides);
    }

    private function createSupplierTables(): void
    {
        Schema::create('Contact', function (Blueprint $table): void {
            $table->increments('Id');
            $table->string('ContactPersoon', 100)->nullable();
            $table->string('Straatnaam', 100)->nullable();
            $table->string('Huisnummer', 20)->nullable();
            $table->string('Postcode', 10)->nullable();
            $table->string('Stad', 100)->nullable();
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->nullable();
            $table->dateTime('DatumGewijzigd', 6)->nullable();
        });

        Schema::create('Leverancier', function (Blueprint $table): void {
            $table->increments('Id');
            $table->string('Naam', 100);
            $table->string('ContactPersoon', 100);
            $table->string('LeverancierNummer', 20);
            $table->string('Mobiel', 20);
            $table->unsignedInteger('ContactId')->nullable();
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->nullable();
            $table->dateTime('DatumGewijzigd', 6)->nullable();
            $table->foreign('ContactId')->references('Id')->on('Contact');
        });
    }

    private function seedSuppliers(): void
    {
        $suppliers = [
            [1, 'Venco', 'Bert van Linge', 'L1029384719', '06-28493827'],
            [2, 'Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398734'],
            [3, 'Haribo', 'Sven Stalman', 'L1029324748', '06-24383291'],
            [4, 'Basset', 'Joyce Stelterberg', 'L1023845773', '06-48293823'],
            [5, 'De Bron', 'Remco Veenstra', 'L1023857736', '06-34291234'],
            [6, 'Quality Street', 'Johan Nooij', 'L1029234586', '06-23458456'],
        ];

        foreach ($suppliers as [$id, $naam, $contactPersoon, $nummer, $mobiel]) {
            DB::table('Contact')->insert([
                'Id' => $id,
                'ContactPersoon' => $contactPersoon,
                'IsActief' => true,
            ]);

            DB::table('Leverancier')->insert([
                'Id' => $id,
                'Naam' => $naam,
                'ContactPersoon' => $contactPersoon,
                'LeverancierNummer' => $nummer,
                'Mobiel' => $mobiel,
                'ContactId' => $id,
                'IsActief' => true,
            ]);
        }
    }
}
