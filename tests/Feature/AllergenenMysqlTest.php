<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AllergenenMysqlTest extends TestCase
{
    public function test_mysql_procedures_serve_the_three_allergen_scenarios(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            $this->markTestSkipped('Alleen uitvoeren met een geschikte MySQL-database met BE04-testgegevens.');
        }

        $this->actingAs(User::factory()->make());

        $eerstePagina = $this->get(route('allergenen.index'));
        $eerstePagina->assertOk()->assertSeeInOrder(['Drop ninja’s', 'Honingdrop', 'Kruis Drop', 'Mintnopjes'])
            ->assertSee('AZO-Kleurstof')->assertSee('Gelatine')->assertSee('Gluten')
            ->assertDontSee('page=3');
        $this->assertSame(1, substr_count($eerstePagina->getContent(), '>Mintnopjes<'));

        $tweedePagina = $this->get(route('allergenen.index', ['page' => 2]));
        $tweedePagina->assertOk()->assertSeeInOrder(['Turtles', 'Zoute Rijen', 'Zoute Ruitjes']);
        $this->assertSame(1, substr_count($tweedePagina->getContent(), '>Zoute Rijen<'));
        $this->assertSame(1, substr_count($tweedePagina->getContent(), '>Zoute Ruitjes<'));

        $this->get(route('allergenen.index', ['allergeen' => 4]))
            ->assertOk()->assertSeeInOrder(['Honingdrop', 'Kruis Drop', 'Zoute Ruitjes'])
            ->assertDontSee('Turtles');
        $this->get(route('allergenen.index', ['allergeen' => 5]))
            ->assertOk()->assertSeeInOrder(['Drop ninja’s', 'Turtles', 'Zoute Rijen', 'Zoute Ruitjes'])
            ->assertSee('Onbekend');
        $this->get(route('allergenen.leveranciers', ['productId' => 12, 'allergeen' => 4]))
            ->assertOk()->assertSeeInOrder(['De Bron', 'Remco Veenstra', '06-34291234', 'Lunteren', 'Leon van Bonstraat', '213']);
        $this->get(route('allergenen.leveranciers', ['productId' => 14, 'allergeen' => 5]))
            ->assertOk()->assertSee('Hom Ken Food')->assertSee('Hom Ken')->assertSee('06-23458477')
            ->assertSee('colspan="3"', false)->assertSee('Er zijn geen adresgegevens bekend');
    }

    public function test_existing_pages_render_with_the_new_product_and_supplier(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            $this->markTestSkipped('Alleen uitvoeren met een geschikte MySQL-database met BE04-testgegevens.');
        }

        $this->actingAs(User::factory()->make());

        $this->get(route('dashboard'))->assertOk()->assertSee('Overzicht Allergenen');
        $this->get(route('magazijn.index'))->assertOk()->assertSeeInOrder([
            'Mintnopjes', 'Schoolkrijt', 'Honingdrop', 'Zure Beren', 'Cola Flesjes',
            'Turtles', 'Witte Muizen', 'Reuzen Slangen', 'Zoute Rijen', 'Drop Munten',
            'Kruis Drop', 'Zoute Ruitjes', 'Drop ninja’s',
        ])->assertDontSee('Winegums');
        $this->get(route('allergeen.show', 14))->assertOk()->assertSee('Soja');
        $this->get(route('levering.show', 14))->assertOk()->assertSee('geen voorraad aanwezig');
        $this->get(route('leverancier.index'))->assertOk()->assertSee('Hom Ken Food');
        $this->get(route('leverancier.producten', 7))->assertOk()->assertSee('Drop ninja’s');
        $this->get(route('leverancier.wijzigen.index'))->assertOk();
    }
}
