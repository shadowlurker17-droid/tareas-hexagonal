<?php
declare(strict_types=1);
interface RepositorioTareas {
    public function siguienteId(): int;
    public function guardar(Tarea $tarea): void;
    /** @return Tarea[] */
    public function todas(): array;
    public function buscar(int $id): ?Tarea;
    public function eliminar(int $id): void;
}
