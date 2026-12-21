
<?php

//Funcion para obtener todas las reservas de un usuario
function obtenerReservas($usuario) {

    //Compruebo si el usuario tiene reservas
    if (isset($_SESSION['reservas'][$usuario])) {

        //Creo un array para guardar las reservas recuperadas
        $reservas = [];

        //Recorro las reservas del usuario
        foreach ($_SESSION['reservas'][$usuario] as $reservaSerializada) {

            //Recupero el objeto reserva
            $reserva = unserialize($reservaSerializada);

            //Guardo el objeto dentro del array
            $reservas[] = $reserva;
        }

        //Devuelvo el array con las reservas
        return $reservas;

    } else {

        //Si no tiene reservas devuelvo un array vacio
        return [];
    }
}


//Funcion para contar las reservas de un usuario
function contarReservas($usuario) {

    //Obtengo las reservas del usuario
    $reservas = obtenerReservas($usuario);

    //Devuelvo el numero de reservas
    return count($reservas);
}


//Funcion para buscar una reserva por su indice
function buscarReserva($usuario, $indice) {

    //Obtengo las reservas del usuario
    $reservas = obtenerReservas($usuario);

    //Compruebo si existe una reserva con ese indice
    if (isset($reservas[$indice])) {

        //Devuelvo la reserva encontrada
        return $reservas[$indice];

    } else {

        //Si no existe devuelvo false
        return false;
    }
}

?>
