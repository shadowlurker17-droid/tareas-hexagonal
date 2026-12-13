<?php
declare(strict_types=1);
final class ServicioTareas implements GestionTareas {
    public function __construct(private RepositorioTareas $repositorio) {}
    public function crear(string $titulo): void {
        $t = new Tarea($this->repositorio->siguienteId(),$titulo);
        $this->repositorio->guardar($t);
    }
    public function listar(): array { return array_map(fn(Tarea $t) => $t->datos(),$this->repositorio->todas()); }
    public function buscar(int $id): Tarea {
        return $this->repositorio->buscar($id) ?? throw new InvalidArgumentException('La tarea no existe.');
    }
    public function editar(int $id, string $titulo): void {
        $t = $this->buscar($id); $t->renombrar($titulo); $this->repositorio->guardar($t);
    }
    public function cambiarEstado(int $id): void {
        $t = $this->buscar($id); $t->cambiarEstado(); $this->repositorio->guardar($t);
    }
    public function eliminar(int $id): void { $this->buscar($id); $this->repositorio->eliminar($id); }
}
