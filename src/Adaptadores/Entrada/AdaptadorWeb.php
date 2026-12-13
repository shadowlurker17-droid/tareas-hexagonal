<?php
declare(strict_types=1);
final class AdaptadorWeb {
    public function __construct(private GestionTareas $casosUso) {}
    private function id($valor): int {
        $id = filter_var($valor, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if ($id === false) throw new InvalidArgumentException('Identificador inválido.');
        return $id;
    }
    public function ejecutar(): void {
        $_SESSION['hex_csrf'] ??= bin2hex(random_bytes(32));
        $csrf = $_SESSION['hex_csrf'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (!is_string($_POST['csrf'] ?? null) || !hash_equals($csrf, $_POST['csrf'])) throw new InvalidArgumentException('Solicitud no válida.');
                $accion = $_POST['accion'] ?? '';
                $titulo = is_string($_POST['titulo'] ?? null) ? $_POST['titulo'] : '';
                switch ($accion) {
                    case 'crear': $this->casosUso->crear($titulo); $texto = 'Tarea registrada correctamente.'; break;
                    case 'editar': $this->casosUso->editar($this->id($_POST['id'] ?? null),$titulo); $texto = 'Tarea actualizada.'; break;
                    case 'estado': $this->casosUso->cambiarEstado($this->id($_POST['id'] ?? null)); $texto = 'Estado actualizado.'; break;
                    case 'eliminar': $this->casosUso->eliminar($this->id($_POST['id'] ?? null)); $texto = 'Tarea eliminada.'; break;
                    default: throw new InvalidArgumentException('Acción desconocida.');
                }
                $_SESSION['hex_mensaje'] = ['texto'=>$texto,'error'=>false];
            } catch (InvalidArgumentException $ex) { $_SESSION['hex_mensaje'] = ['texto'=>$ex->getMessage(),'error'=>true]; }
            header('Location: index.php',true,303); return;
        }
        $mensaje = $_SESSION['hex_mensaje'] ?? null; unset($_SESSION['hex_mensaje']);
        $editando = null;
        if (isset($_GET['editar'])) {
            try { $editando = $this->casosUso->buscar($this->id($_GET['editar']))->datos(); }
            catch (InvalidArgumentException $ex) { $mensaje = ['texto'=>$ex->getMessage(),'error'=>true]; }
        }
        $tareas = $this->casosUso->listar();
        $arquitectura = 'Hexagonal';
        require __DIR__ . '/vista.php';
    }
}
