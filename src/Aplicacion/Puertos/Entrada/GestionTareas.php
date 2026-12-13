<?php
declare(strict_types=1);
interface GestionTareas {
    public function crear(string $titulo): void;
    public function listar(): array;
    public function buscar(int $id): Tarea;
    public function editar(int $id, string $titulo): void;
    public function cambiarEstado(int $id): void;
    public function eliminar(int $id): void;
}
