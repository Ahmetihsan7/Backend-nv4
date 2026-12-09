<?php

use App\Services\Paginering;

test('dertien records met vier per pagina geeft vier paginas', function () {
    expect((new Paginering)->aantalPaginas(13, 4))->toBe(4);
});

test('pagina twee met vier per pagina begint bij offset vier', function () {
    expect((new Paginering)->offset(2, 4))->toBe(4);
});
