<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MagazijnJaminTest extends TestCase
{
    /**
     * Test 1: Scherm Overzicht Magazijn Jamin toont producten.
     */
    public function test_overzicht_magazijn_wordt_getoond(): void
    {
        $user = User::first() ?? User::factory()->create();

        $response = $this->actingAs($user)->get(route('magazijn.index'));

        $response->assertStatus(200);
        $response->assertSee('Overzicht Magazijn Jamin');
        $response->assertSee('Mintnopjes');
        $response->assertSee('Winegums');
        $response->assertSee('Zoute Ruitjes');
    }

    public function test_magazijn_toont_actieve_producten_in_volgorde_van_product_id(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite' || DB::connection()->getDatabaseName() !== ':memory:') {
            $this->markTestSkipped('Deze test vereist een geïsoleerde SQLite-geheugendatabase.');
        }

        Schema::create('Product', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->string('Naam');
            $table->string('Barcode');
            $table->boolean('IsActief');
        });
        Schema::create('Magazijn', function (Blueprint $table): void {
            $table->integer('ProductId');
            $table->decimal('VerpakkingsEenheid')->nullable();
            $table->integer('AantalAanwezig')->nullable();
        });

        $producten = [
            [1, 'Mintnopjes', '8719587231278'],
            [2, 'Schoolkrijt', '8719587326713'],
            [3, 'Honingdrop', '8719587327836'],
            [4, 'Zure Beren', '8719587321441'],
            [5, 'Cola Flesjes', '8719587321237'],
            [6, 'Turtles', '8719587322245'],
            [7, 'Witte Muizen', '8719587328256'],
            [8, 'Reuzen Slangen', '8719587325641'],
            [9, 'Zoute Rijen', '8719587322739'],
            [10, 'Winegums', '8719587327527'],
            [11, 'Drop Munten', '8719587322345'],
            [12, 'Kruis Drop', '8719587322265'],
            [13, 'Zoute Ruitjes', '8719587323256'],
            [14, 'Drop ninja’s', '8719587323277'],
        ];

        foreach (array_reverse($producten) as [$id, $naam, $barcode]) {
            DB::table('Product')->insert([
                'Id' => $id,
                'Naam' => $naam,
                'Barcode' => $barcode,
                'IsActief' => $id !== 10,
            ]);
        }

        $this->actingAs(User::factory()->make())
            ->get(route('magazijn.index'))
            ->assertOk()
            ->assertSeeInOrder([
                'Mintnopjes', 'Schoolkrijt', 'Honingdrop', 'Zure Beren', 'Cola Flesjes',
                'Turtles', 'Witte Muizen', 'Reuzen Slangen', 'Zoute Rijen', 'Drop Munten',
                'Kruis Drop', 'Zoute Ruitjes', 'Drop ninja’s',
            ])
            ->assertDontSee('Winegums');
    }

    /**
     * Test 2: User Story 1 - Scenario 01 (Mintnopjes heeft voorraad en toont leveranciergegevens).
     */
    public function test_leveringsinformatie_scenario_01_met_voorraad(): void
    {
        $user = User::first() ?? User::factory()->create();

        $response = $this->actingAs($user)->get(route('levering.show', 1));

        $response->assertStatus(200);
        $response->assertSee('LeveringsInformatie');
        $response->assertSee('Venco');
        $response->assertSee('Bert van Linge');
        $response->assertSee('Mintnopjes');
        $response->assertSee('Datum laatste levering');
    }

    /**
     * Test 3: User Story 1 - Scenario 02 (Winegums heeft geen voorraad en toont melding).
     */
    public function test_leveringsinformatie_scenario_02_geen_voorraad(): void
    {
        $user = User::first() ?? User::factory()->create();

        $response = $this->actingAs($user)->get(route('levering.show', 10));

        $response->assertStatus(200);
        $response->assertSee('Er is van dit product op dit moment geen voorraad aanwezig');
        $response->assertSee('meta http-equiv="refresh"', false);
    }

    /**
     * Test 4: User Story 2 - Scenario 01 (Zoute Ruitjes heeft allergenen en toont tabel).
     */
    public function test_allergeneninformatie_scenario_01_met_allergenen(): void
    {
        $user = User::first() ?? User::factory()->create();

        $response = $this->actingAs($user)->get(route('allergeen.show', 13));

        $response->assertStatus(200);
        $response->assertSee('Overzicht Allergenen');
        $response->assertSee('Zoute Ruitjes');
        $response->assertSee('Gluten');
        $response->assertSee('Lactose');
        $response->assertSee('Soja');
    }

    /**
     * Test 5: User Story 2 - Scenario 02 (Cola Flesjes heeft géén allergenen en toont melding).
     */
    public function test_allergeneninformatie_scenario_02_geen_allergenen(): void
    {
        $user = User::first() ?? User::factory()->create();

        $response = $this->actingAs($user)->get(route('allergeen.show', 5));

        $response->assertStatus(200);
        $response->assertSee('In dit product zitten geen stoffen die een allergische reactie kunnen veroorzaken');
        $response->assertSee('meta http-equiv="refresh"', false);
    }
}
