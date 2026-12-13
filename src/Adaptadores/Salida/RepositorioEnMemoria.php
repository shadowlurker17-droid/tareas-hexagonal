<?php
declare(strict_types=1);
// Trabaja con un arreglo en memoria. La sesión conserva el arreglo entre peticiones HTTP.
final class RepositorioEnMemoria implements RepositorioTareas {
    private array $registros;
    public function __construct(array &$sesion) {
        $sesion['hex_tareas'] ??= ['siguiente'=>1,'tareas'=>[]];
        $this->registros =& $sesion['hex_tareas'];
    }
    public function siguienteId(): int { return $this->registros['siguiente']; }
    public function guardar(Tarea $t): void {
        $this->registros['tareas'][$t->id] = $t->datos();
        $this->registros['siguiente'] = max($this->registros['siguiente'],$t->id+1);
    }
    private function hidratar(array $t): Tarea { return new Tarea($t['id'],$t['titulo'],$t['completada']); }
    public function todas(): array { return array_map(fn($t) => $this->hidratar($t),array_values($this->registros['tareas'])); }
    public function buscar(int $id): ?Tarea {
        $t = $this->registros['tareas'][$id] ?? null;
        return $t === null ? null : $this->hidratar($t);
    }
    public function eliminar(int $id): void { unset($this->registros['tareas'][$id]); }
}
