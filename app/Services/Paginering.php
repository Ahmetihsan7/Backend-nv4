<?php

namespace App\Services;

class Paginering
{
    public function aantalPaginas(int $aantal, int $perPagina): int
    {
        return (int) ceil($aantal / $perPagina);
    }

    public function offset(int $pagina, int $perPagina): int
    {
        return ($pagina - 1) * $perPagina;
    }
}
