<?php

namespace Tests\Unit\Http\Controllers;

use App\Http\Controllers\WijzigLeverancierController;
use App\Services\LeverancierBeheerService;
use Mockery;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class WijzigLeverancierControllerTest extends TestCase
{
    public function test_show_geeft_de_view_met_de_gevonden_leverancier(): void
    {
        $leverancier = (object) ['Id' => 2, 'Naam' => 'Astra Sweets'];
        $service = Mockery::mock(LeverancierBeheerService::class);
        $service->shouldReceive('find')->once()->with(2)->andReturn($leverancier);
        $controller = new WijzigLeverancierController($service);

        $view = $controller->show(2);

        $this->assertSame('leverancier.beheer.show', $view->name());
        $this->assertSame($leverancier, $view->getData()['leverancier']);
    }

    public function test_show_geeft_een_404_als_de_leverancier_niet_bestaat(): void
    {
        $service = Mockery::mock(LeverancierBeheerService::class);
        $service->shouldReceive('find')->once()->with(99)->andReturn(null);
        $controller = new WijzigLeverancierController($service);

        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('Leverancier niet gevonden.');

        $controller->show(99);
    }
}
