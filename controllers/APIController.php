<?php

namespace Controller;

use Model\Cita;
use Model\CitaServicio;
use Model\Servicio;

class APIController
{
    public static function index()
    {
        $servicios = Servicio::all();
        echo json_encode($servicios);
    }

    public static function guardar()
    {
        session_start();
        isAuth();

        if (isDemoAccount()) {
            http_response_code(403);
            echo json_encode([
                'resultado' => false,
                'error' => 'Las cuentas demo tienen acceso de solo lectura.'
            ]);
            return;
        }

        //ALmacena la Cita y devuelve el ID
        $cita = new Cita($_POST);
        $resultado = $cita->guardar();

        $id = $resultado['id'];


        //Almacena la cita y el servicios

        //Almacena los servicios con el ID de la cita
        $idServicios = explode(",", $_POST['servicios']);

        foreach ($idServicios as $idServicio) {
            $args = [
                'citaId' => $id,
                'servicioId' => $idServicio
            ];
            $citaServicio = new CitaServicio($args);
            $citaServicio->guardar();
        }

        echo json_encode(['resultado' => $resultado]);
    }

    public static function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            session_start();
            isAuth();

            if (isDemoAccount()) {
                http_response_code(403);
                echo json_encode([
                    'resultado' => false,
                    'error' => 'Las cuentas demo tienen acceso de solo lectura.'
                ]);
                return;
            }

            $id = $_POST['id'];
            $cita = Cita::find($id);
            $cita->eliminar();
            header('Location:' . $_SERVER['HTTP_REFERER']);
        }
    }
}
