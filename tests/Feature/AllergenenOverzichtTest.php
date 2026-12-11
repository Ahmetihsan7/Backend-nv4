<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AllergenenOverzichtTest extends TestCase
{
    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('allergenen.index'))->assertRedirect(route('login'));
        $this->get(route('allergenen.leveranciers', 12))->assertRedirect(route('login'));
    }

    public function test_database_failure_returns_a_dutch_error(): void
    {
        $this->actingAs(User::factory()->make())->get(route('allergenen.index'))
            ->assertStatus(503)->assertSee('De database is tijdelijk niet beschikbaar.');
    }

    public function test_filter_pagination_and_missing_stock(): void
    {
        $this->maakTestgegevens();

        $this->actingAs(User::factory()->make())
            ->get(route('allergenen.index', ['allergeen' => 4]))
            ->assertOk()->assertSeeInOrder(['Honingdrop', 'Kruis Drop', 'Zoute Ruitjes'])
            ->assertDontSee('Turtles');

        $this->get(route('allergenen.index', ['allergeen' => 5]))
            ->assertOk()->assertSeeInOrder(['Drop ninja’s', 'Turtles', 'Zoute Rijen', 'Zoute Ruitjes'])
            ->assertSee('Onbekend')->assertDontSee('Honingdrop');

        $this->get(route('allergenen.index'))
            ->assertOk()->assertSee('page=2')->assertDontSee('page=3');

        $this->get(route('allergenen.index', ['page' => 2]))
            ->assertOk()->assertSee('Vorige')->assertDontSee('page=3');
    }

    public function test_unfiltered_overview_lists_each_product_once_and_combines_allergens(): void
    {
        $this->maakTestgegevens();

        $eerstePagina = $this->actingAs(User::factory()->make())
            ->get(route('allergenen.index'));

        $eerstePagina->assertOk()->assertSeeInOrder(['Drop ninja’s', 'Honingdrop', 'Kruis Drop', 'Mintnopjes'])
            ->assertSee('AZO-Kleurstof')->assertSee('Gelatine')->assertSee('Gluten');
        $this->assertSame(1, substr_count($eerstePagina->getContent(), '>Mintnopjes<'));

        $tweedePagina = $this->get(route('allergenen.index', ['page' => 2]));
        $tweedePagina->assertOk()->assertSeeInOrder(['Turtles', 'Zoute Rijen', 'Zoute Ruitjes']);
        $this->assertSame(1, substr_count($tweedePagina->getContent(), '>Zoute Rijen<'));
        $this->assertSame(1, substr_count($tweedePagina->getContent(), '>Zoute Ruitjes<'));
    }

    public function test_supplier_details_are_distinct_and_back_link_preserves_filter_and_page(): void
    {
        $this->maakTestgegevens();

        $response = $this->actingAs(User::factory()->make())->get(route('allergenen.leveranciers', [
            'productId' => 12, 'allergeen' => 4, 'overzicht_page' => 2,
        ]));

        $response->assertOk()->assertSeeInOrder(['De Bron', 'Remco Veenstra', '06-34291234', 'Lunteren', 'Leon van Bonstraat', '213'])
            ->assertSee(str_replace('&', '&amp;', route('allergenen.index', ['allergeen' => 4, 'page' => 2])), false);
        $this->assertSame(1, substr_count($response->getContent(), '>De Bron<'));
    }

    public function test_supplier_without_address_and_product_without_supplier(): void
    {
        $this->maakTestgegevens();

        $this->actingAs(User::factory()->make())
            ->get(route('allergenen.leveranciers', ['productId' => 14, 'allergeen' => 5]))
            ->assertOk()->assertSee('Hom Ken Food')->assertSee('Hom Ken')->assertSee('06-23458477')
            ->assertSee('colspan="3"', false)->assertSee('Er zijn geen adresgegevens bekend');

        $this->get(route('allergenen.leveranciers', 3))->assertOk()
            ->assertSee('Er zijn geen leveranciers bekend voor dit product.');
    }

    public function test_invalid_parameters_and_no_results_are_handled(): void
    {
        $this->maakTestgegevens();
        $this->actingAs(User::factory()->make());

        $this->get(route('allergenen.index', ['allergeen' => '1 OR 1=1']))->assertStatus(422)->assertSee('Ongeldig allergeen');
        $this->get(route('allergenen.index', ['allergeen' => 999]))->assertStatus(422)->assertSee('Ongeldig allergeen');
        $this->get(route('allergenen.index', ['page' => 0]))->assertStatus(422)->assertSee('Ongeldig paginanummer');
        $this->get(route('allergenen.index', ['page' => 999]))->assertNotFound()->assertSee('Deze pagina bestaat niet');
        $this->get(route('allergenen.leveranciers', 999))->assertNotFound()->assertSee('Product niet gevonden');
        $this->get(route('allergenen.index', ['allergeen' => 6]))->assertOk()->assertSee('Er zijn geen producten met allergenen gevonden');
    }

    public function test_database_values_are_html_escaped(): void
    {
        $this->maakTestgegevens();
        DB::table('Product')->where('Id', 14)->update(['Naam' => '<script>alert(1)</script>']);

        $this->actingAs(User::factory()->make())->get(route('allergenen.index', ['allergeen' => 5]))
            ->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    private function maakTestgegevens(): void
    {
        Schema::create('Product', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->string('Naam');
            $table->boolean('IsActief')->default(true);
        });
        Schema::create('Allergeen', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->string('Naam');
            $table->string('Omschrijving');
            $table->boolean('IsActief')->default(true);
        });
        Schema::create('ProductPerAllergeen', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->integer('ProductId');
            $table->integer('AllergeenId');
            $table->boolean('IsActief')->default(true);
        });
        Schema::create('Magazijn', function (Blueprint $table): void {
            $table->integer('ProductId');
            $table->integer('AantalAanwezig')->nullable();
            $table->boolean('IsActief')->default(true);
        });
        Schema::create('Contact', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->string('Stad')->nullable();
            $table->string('Straatnaam')->nullable();
            $table->string('Huisnummer')->nullable();
            $table->boolean('IsActief')->default(true);
        });
        Schema::create('Leverancier', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->string('Naam');
            $table->string('ContactPersoon');
            $table->string('Mobiel');
            $table->integer('ContactId')->nullable();
            $table->boolean('IsActief')->default(true);
        });
        Schema::create('ProductPerLeverancier', function (Blueprint $table): void {
            $table->integer('ProductId');
            $table->integer('LeverancierId');
            $table->boolean('IsActief')->default(true);
        });

        foreach ([1 => 'Mintnopjes', 3 => 'Honingdrop', 6 => 'Turtles', 9 => 'Zoute Rijen', 10 => 'Winegums', 12 => 'Kruis Drop', 13 => 'Zoute Ruitjes', 14 => 'Drop ninja’s'] as $id => $naam) {
            DB::table('Product')->insert(['Id' => $id, 'Naam' => $naam, 'IsActief' => $id !== 10]);
        }
        foreach ([1 => 'Gluten', 2 => 'Gelatine', 3 => 'AZO-Kleurstof', 4 => 'Lactose', 5 => 'Soja', 6 => 'Noten'] as $id => $naam) {
            DB::table('Allergeen')->insert(['Id' => $id, 'Naam' => $naam, 'Omschrijving' => "Bevat $naam"]);
        }
        foreach ([[1, 2], [1, 1], [1, 3], [3, 4], [6, 5], [9, 2], [9, 5], [10, 2], [12, 4], [13, 1], [13, 4], [13, 5], [14, 5]] as $index => [$product, $allergeen]) {
            DB::table('ProductPerAllergeen')->insert(['Id' => $index + 1, 'ProductId' => $product, 'AllergeenId' => $allergeen]);
        }
        DB::table('Magazijn')->insert(['ProductId' => 12, 'AantalAanwezig' => 467]);
        DB::table('Contact')->insert(['Id' => 5, 'Stad' => 'Lunteren', 'Straatnaam' => 'Leon van Bonstraat', 'Huisnummer' => '213']);
        DB::table('Leverancier')->insert([
            ['Id' => 5, 'Naam' => 'De Bron', 'ContactPersoon' => 'Remco Veenstra', 'Mobiel' => '06-34291234', 'ContactId' => 5],
            ['Id' => 7, 'Naam' => 'Hom Ken Food', 'ContactPersoon' => 'Hom Ken', 'Mobiel' => '06-23458477', 'ContactId' => null],
        ]);
        DB::table('ProductPerLeverancier')->insert([
            ['ProductId' => 12, 'LeverancierId' => 5],
            ['ProductId' => 12, 'LeverancierId' => 5],
            ['ProductId' => 14, 'LeverancierId' => 7],
        ]);
    }
}
