
<?php

interface CrudDAOInterface
{
    public function inserir(object $objeto): bool;
    public function listar(): array;
    public function buscarPorId(int $id): ?object;
    public function excluir(int $id): bool;
}
