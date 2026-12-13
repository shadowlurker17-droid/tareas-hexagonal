<?php
declare(strict_types=1);
session_name('TAREAS_HEX'); session_start();
require __DIR__.'/../src/Dominio/Tarea.php';
require __DIR__.'/../src/Aplicacion/Puertos/Entrada/GestionTareas.php';
require __DIR__.'/../src/Aplicacion/Puertos/Salida/RepositorioTareas.php';
require __DIR__.'/../src/Aplicacion/ServicioTareas.php';
require __DIR__.'/../src/Adaptadores/Salida/RepositorioEnMemoria.php';
require __DIR__.'/../src/Adaptadores/Entrada/AdaptadorWeb.php';
$repositorio = new RepositorioEnMemoria($_SESSION);
$servicio = new ServicioTareas($repositorio);
(new AdaptadorWeb($servicio))->ejecutar();
