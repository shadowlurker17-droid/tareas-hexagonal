<?php
declare(strict_types=1);
final class Tarea {
    public function __construct(public int $id, public string $titulo, public bool $completada = false) {
        $this->renombrar($titulo);
    }
    public function renombrar(string $titulo): void {
        $titulo = trim($titulo);
        if ($titulo === '' || preg_match('/^.{1,120}$/us', $titulo) !== 1) {
            throw new InvalidArgumentException('Ingresa un nombre de 1 a 120 caracteres.');
        }
        $this->titulo = $titulo;
    }
    public function cambiarEstado(): void { $this->completada = !$this->completada; }
    public function datos(): array { return ['id'=>$this->id,'titulo'=>$this->titulo,'completada'=>$this->completada]; }
}
