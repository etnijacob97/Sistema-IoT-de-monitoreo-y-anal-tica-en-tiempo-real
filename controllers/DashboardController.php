<?php

namespace Controllers;

use MVC\Router;
use Model\Usuario;
use Model\Conteo;


class DashboardController {
    public static function index(Router $router) {

        session_start();
        isAuth();

        // A. HOY (Agrupado por Hora)
        // Ordenamos por el alias 'elemento'
        $hoy = Conteo::SQLPlano("SELECT HOUR(creado_en) AS elemento, SUM(entradas) AS entradas, SUM(salidas) AS salidas FROM conteos WHERE creado_en >= CURDATE() GROUP BY HOUR(creado_en) ORDER BY elemento ASC");

        // B. ESTA SEMANA (Agrupado por Día de la semana)
        // CORRECCIÓN: Agrupamos y ordenamos exactamente por el número de día de la semana
        $semana = Conteo::SQLPlano("SELECT DAYNAME(creado_en) AS elemento, SUM(entradas) AS entradas, SUM(salidas) AS salidas FROM conteos WHERE creado_en >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY DAYOFWEEK(creado_en), DAYNAME(creado_en) ORDER BY DAYOFWEEK(creado_en) ASC");

        // C. ESTE MES (Agrupado por fecha/día del mes)
        // CORRECCIÓN: Usamos MIN(creado_en) en el ORDER BY para indicarle a MySQL que use la fecha más antigua de ese grupo para ordenar
        $mes = Conteo::SQLPlano("SELECT DATE_FORMAT(creado_en, '%d-%b') AS elemento, SUM(entradas) AS entradas, SUM(salidas) AS salidas FROM conteos WHERE creado_en >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY DATE(creado_en), DATE_FORMAT(creado_en, '%d-%b') ORDER BY MIN(creado_en) ASC");

        // D. ESTE AÑO (Agrupado por mes)
        // CORRECCIÓN: Agrupamos y ordenamos por el número de mes, evitando conflictos con el nombre
        $anio = Conteo::SQLPlano("SELECT MONTHNAME(creado_en) AS elemento, SUM(entradas) AS entradas, SUM(salidas) AS salidas FROM conteos WHERE creado_en >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR) GROUP BY MONTH(creado_en), MONTHNAME(creado_en) ORDER BY MONTH(creado_en) ASC");

        $router->render('dashboard/index', [
            'titulo' => 'Métricas de Flujo - TechCount',
            'datosHoy' => $hoy,
            'datosSemana' => $semana,
            'datosMes' => $mes,
            'datosAnio' => $anio
        ]);
    }

    public static function registrarConteo(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            //Leer el cuerpo crudo de la peticion (el JSON que envia el STM32)
            $json =file_get_contents('php://input');
            $datos = json_decode($json, true);

            //validar que vengan los datos correctos 
            if (isset($datos['entradas']) && isset($datos['salidas'])) {
                // Instanciar un nuevo conteo con los datos del hardware
                $conteo = new Conteo();
                $conteo->entradas = intval($datos['entradas']);
                $conteo->salidas = intval($datos['salidas']);
                $conteo->creado_en = date('Y-m-d H:i:s'); // Hora exacta del registro

                $resultado = $conteo->guardar();

                if ($resultado) {
                    // Responder al STM32 que todo salió bien
                    http_response_code(201);
                    echo json_encode(['mensaje' => 'Conteo registrado exitosamente']);
                    return;
                }
            }
            // Si faltan datos o falla el guardado
            http_response_code(400);
            echo json_encode(['error' => 'Datos no válidos o incompletos']);
        }
    }

    // Dentro de tu class DashboardController {
    public static function stream(Router $router) {
    // Aquí puedes verificar si el usuario inició sesión antes de mostrar el video
        session_start();
        isAuth();
        
        $router->render('dashboard/stream', [
        'titulo' => 'Monitoreo en Tiempo Real'
        ]);
    }
    public static function perfil(Router $router) {
        session_start();
        isAuth();
        $alertas = [];

        $usuario = Usuario::find($_SESSION['id']);

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $usuario->sincronizar($_POST);

            $alertas = $usuario->validar_perfil();

            if(empty($alertas)) {

                $existeUsuario = Usuario::where('email', $usuario->email);

                if($existeUsuario && $existeUsuario->id !== $usuario->id ) {
                    // Mensaje de error
                    Usuario::setAlerta('error', 'Email no válido, ya pertenece a otra cuenta');
                    $alertas = $usuario->getAlertas();
                } else {
                    // Guardar el registro
                    $usuario->guardar();

                    Usuario::setAlerta('exito', 'Guardado Correctamente');
                    $alertas = $usuario->getAlertas();

                    // Asignar el nombre nuevo a la barra
                    $_SESSION['nombre'] = $usuario->nombre;
                }
            }
        }
        
        $router->render('dashboard/perfil', [
            'titulo' => 'Perfil',
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }

    public static function cambiar_password(Router $router) {
        session_start();
        isAuth();

        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = Usuario::find($_SESSION['id']);

            // Sincronizar con los datos del usuario
            $usuario->sincronizar($_POST);

            $alertas = $usuario->nuevo_password();

            if(empty($alertas)) {
                $resultado = $usuario->comprobar_password();

                if($resultado) {
                    $usuario->password = $usuario->password_nuevo;

                    // Eliminar propiedades No necesarias
                    unset($usuario->password_actual);
                    unset($usuario->password_nuevo);

                    // Hashear el nuevo password
                    $usuario->hashPassword();

                    // Actualizar
                    $resultado = $usuario->guardar();

                    if($resultado) {
                        Usuario::setAlerta('exito', 'Password Guardado Correctamente');
                        $alertas = $usuario->getAlertas();
                    }
                } else {
                    Usuario::setAlerta('error', 'Password Incorrecto');
                    $alertas = $usuario->getAlertas();
                }
            }
        }

        $router->render('dashboard/cambiar-password', [
            'titulo' => 'Cambiar Password',
            'alertas' => $alertas
         ]);
    }
}
