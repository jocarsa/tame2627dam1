<?php
    session_start();

    // Inicializo el año y el mes
    if(!isset($_SESSION['anio'])){
        $_SESSION['anio'] = date('Y');
        $_SESSION['mes'] = date('m');
    }

    // Atrapo el formulario y guardo el evento
    if(isset($_POST['anio'])){

        $anio = (int) $_POST['anio'];
        $mes = (int) $_POST['mes'];
        $dia = (int) $_POST['dia'];
        $nombre = trim($_POST['nombre'] ?? '');
        $color = $_POST['color'] ?? '#6495ed';

        if(!preg_match('/^#[0-9a-fA-F]{6}$/', $color)){
            $color = '#6495ed';
        }

        if(checkdate($mes, $dia, $anio) && $nombre != ''){

            $basededatos = new SQLite3('calendario.db');

            $peticion = $basededatos->prepare("
                INSERT INTO eventos
                (nombre, anio, mes, dia, hora, minuto, color)
                VALUES
                (:nombre, :anio, :mes, :dia, '', '', :color)
            ");

            $peticion->bindValue(':nombre', $nombre, SQLITE3_TEXT);
            $peticion->bindValue(':anio', (string)$anio, SQLITE3_TEXT);
            $peticion->bindValue(':mes', str_pad($mes, 2, "0", STR_PAD_LEFT), SQLITE3_TEXT);
            $peticion->bindValue(':dia', str_pad($dia, 2, "0", STR_PAD_LEFT), SQLITE3_TEXT);
            $peticion->bindValue(':color', $color, SQLITE3_TEXT);

            $resultado = $peticion->execute();

            if($resultado){
                $resultado->finalize();
            }

            $peticion->close();
            $basededatos->close();
        }

        // Evito insertar dos veces al recargar la página
        header("Location: ?");
        exit;
    }

    // Navegación entre meses
    if(isset($_GET['mes'])){

        if($_GET['mes'] == "anterior"){

            if($_SESSION['mes'] <= 1){
                $_SESSION['mes'] = 12;
                $_SESSION['anio']--;
            }else{
                $_SESSION['mes']--;
            }

        }

        if($_GET['mes'] == "siguiente"){

            if($_SESSION['mes'] >= 12){
                $_SESSION['mes'] = 1;
                $_SESSION['anio']++;
            }else{
                $_SESSION['mes']++;
            }

        }

        if($_GET['mes'] == "actual"){
            $_SESSION['anio'] = date('Y');
            $_SESSION['mes'] = date('m');
        }

        header("Location: ?");
        exit;
    }

    // Calculo la fecha del calendario
    $fecha = new DateTime(
        $_SESSION['anio']."-".$_SESSION['mes']."-01"
    );

    $primerlunes = $fecha->format('N');
    $diasdelmes = $fecha->format('t');

    // Nombres de los meses en español
    $meses = [
        1 => "Enero",
        2 => "Febrero",
        3 => "Marzo",
        4 => "Abril",
        5 => "Mayo",
        6 => "Junio",
        7 => "Julio",
        8 => "Agosto",
        9 => "Septiembre",
        10 => "Octubre",
        11 => "Noviembre",
        12 => "Diciembre"
    ];
?>
<!doctype html>
<html lang="es">
    <head>
        <title>Calendario DAM</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <style>

            /* Configuración general */

            * {
                box-sizing: border-box;
            }

            html, body {
                width: 100%;
                min-height: 100%;
                padding: 0;
                margin: 0;
                font-family: Ubuntu, "Segoe UI", sans-serif;
                background: #f1f5f9;
                color: #334155;
            }

            body {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                min-height: 100vh;
                padding: 30px;
            }

            /* Cabecera */

            #fecha {
                width: 900px;
                max-width: 100%;
                background: white;
                padding: 20px 25px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-radius: 16px 16px 0 0;
                font-size: 20px;
                font-weight: 600;
                color: #1e293b;
                box-shadow: 0 4px 30px #00000008;
            }

            #fecha button {
                border: 1px solid #e2e8f0;
                background: white;
                color: #64748b;
                width: 38px;
                height: 38px;
                border-radius: 10px;
                font-size: 18px;
                cursor: pointer;
                transition: all 0.2s;
            }

            #fecha button:hover {
                background: cornflowerblue;
                border-color: cornflowerblue;
                color: white;
            }

            #fecha .titulo {
                display: flex;
                align-items: center;
                flex-direction: column;
                gap: 5px;
            }

            #fecha .titulo a {
                font-size: 11px;
                font-weight: normal;
                color: cornflowerblue;
                text-decoration: none;
            }

            /* Días de la semana */

            #diasdelasemana {
                width: 900px;
                max-width: 100%;
                background: white;
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                color: #94a3b8;
                text-align: center;
                border-bottom: 1px solid #e2e8f0;
            }

            #diasdelasemana .dia {
                padding: 15px;
                font-size: 12px;
                font-weight: 600;
            }

            /* Calendario */

            #calendario {
                width: 900px;
                max-width: 100%;
                min-height: 550px;
                background: white;
                display: grid;
                grid-template-columns: repeat(7, minmax(0, 1fr));
                grid-auto-rows: minmax(100px, 1fr);
                box-shadow: 0 10px 30px #00000008;
                border-radius: 0 0 16px 16px;
                overflow: hidden;
            }

            #calendario .dia {
                position: relative;
                border-right: 1px solid #e2e8f0;
                border-bottom: 1px solid #e2e8f0;
                padding: 12px;
                font-size: 13px;
                font-weight: 500;
                min-width: 0;
                transition: all 0.2s;
            }

            #calendario .dia:nth-child(7n) {
                border-right: none;
            }

            #calendario .dia:nth-child(7n),
            #calendario .dia:nth-child(7n - 1) {
                background: #f8fafc;
            }

            #calendario .vacio {
                background: #f1f5f9 !important;
            }

            #calendario .seleccionable {
                cursor: pointer;
            }

            #calendario .seleccionable:hover {
                background: #eff6ff;
                box-shadow: inset 0 0 0 2px cornflowerblue;
            }

            /* Número del día */

            .numero {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 25px;
                height: 25px;
                border-radius: 50%;
            }

            /* Día actual */

            #calendario .actual {
                background: #eff6ff;
            }

            #calendario .actual .numero {
                background: cornflowerblue;
                color: white;
                font-weight: bold;
            }

            /* Icono para añadir eventos */

            .agregar {
                position: absolute;
                right: 12px;
                top: 12px;
                width: 25px;
                height: 25px;
                border-radius: 50%;
                background: #dbeafe;
                color: #2563eb;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                opacity: 0;
                transition: opacity 0.2s;
            }

            .seleccionable:hover .agregar {
                opacity: 1;
            }

            /* Eventos */

            .dia .evento {
                background: cornflowerblue;
                padding: 6px 8px;
                margin-top: 6px;
                color: white;
                border-radius: 5px;
                font-size: 11px;
                font-weight: 400;
                line-height: 1.4;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                transition: all 0.2s;
            }

            .dia .evento:hover {
                filter: brightness(1.1);
                transform: translateY(-2px);
                box-shadow: 0 3px 8px #00000020;
                white-space: normal;
                overflow-wrap: anywhere;
            }

            /* Ventana modal */

            #formulario {
                width: 440px;
                max-width: calc(100% - 30px);
                padding: 0;
                margin: auto;
                border: none;
                border-radius: 20px;
                background: white;
                color: #334155;
                box-shadow: 0 25px 80px #00000030;
            }

            #formulario::backdrop {
                background: #0f172a60;
                backdrop-filter: blur(5px);
            }

            #formulario[open] {
                animation: aparecer 0.2s ease-out;
            }

            @keyframes aparecer {
                from {
                    opacity: 0;
                    transform: translateY(15px) scale(0.96);
                }
                to {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }

            /* Cabecera del modal */

            #formulario header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 22px 25px;
                border-bottom: 1px solid #e2e8f0;
            }

            #formulario h2 {
                margin: 0;
                font-size: 20px;
                font-weight: 600;
            }

            #formulario header p {
                margin: 6px 0 0;
                color: #94a3b8;
                font-size: 12px;
            }

            #formulario header button {
                border: none;
                background: #f1f5f9;
                color: #64748b;
                width: 32px;
                height: 32px;
                border-radius: 50%;
                font-size: 22px;
                cursor: pointer;
            }

            #formulario header button:hover {
                background: #e2e8f0;
            }

            /* Formulario */

            #formulario form {
                display: flex;
                flex-direction: column;
                padding: 25px;
                gap: 20px;
            }

            #formulario label {
                display: flex;
                flex-direction: column;
                gap: 8px;
                font-size: 12px;
                font-weight: 600;
                color: #64748b;
                min-width: 0;
            }

            #formulario .camposfecha {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }

            #formulario form input {
                width: 100%;
                min-width: 0;
                height: 44px;
                border: 1px solid #e2e8f0;
                border-radius: 9px;
                outline: none;
                padding: 12px;
                background: #f8fafc;
                font-family: inherit;
                font-size: 14px;
                color: #334155;
                transition: all 0.2s;
            }

            #formulario form input:focus {
                border-color: cornflowerblue;
                box-shadow: 0 0 0 3px #6495ed20;
                background: white;
            }

            #formulario input[readonly] {
                background: #f1f5f9;
                color: #64748b;
            }

            #formulario input[type="color"] {
                width: 100%;
                height: 44px;
                padding: 4px;
                cursor: pointer;
            }

            /* Botones del modal */

            #formulario footer {
                display: flex;
                justify-content: flex-end;
                gap: 10px;
                margin-top: 5px;
            }

            #formulario footer button,
            #formulario footer input {
                width: auto;
                height: 44px;
                padding: 0 20px;
                border-radius: 9px;
                font-family: inherit;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s;
            }

            #formulario footer button {
                background: #f1f5f9;
                border: none;
                color: #64748b;
            }

            #formulario footer button:hover {
                background: #e2e8f0;
            }

            #formulario footer input[type="submit"] {
                background: cornflowerblue;
                color: white;
                border: none;
            }

            #formulario footer input[type="submit"]:hover {
                background: #487bd8;
            }

            /* Texto inferior */

            #ayuda {
                color: #94a3b8;
                font-size: 12px;
                text-align: center;
                margin-top: 20px;
            }

            /* Adaptación a móviles */

            @media (max-width: 650px) {

                body {
                    padding: 10px;
                }

                #fecha {
                    font-size: 16px;
                    padding: 15px;
                }

                #calendario {
                    min-height: 400px;
                    grid-auto-rows: minmax(80px, 1fr);
                }

                #calendario .dia {
                    padding: 5px;
                    font-size: 11px;
                }

                #diasdelasemana .dia {
                    padding: 10px 0;
                }

                .dia .evento {
                    font-size: 9px;
                    padding: 3px;
                }

                .agregar {
                    display: none;
                }

                #formulario form {
                    padding: 20px;
                }

            }

        </style>
    </head>

    <body>

        <!-- Cabecera del calendario -->

        <section id="fecha">

            <a href="?mes=anterior">
                <button aria-label="Mes anterior">&lsaquo;</button>
            </a>

            <div class="titulo">
                <?php
                    echo $meses[(int)$_SESSION['mes']].
                        " de ".$_SESSION['anio'];
                ?>
                <a href="?mes=actual">Volver a hoy</a>
            </div>

            <a href="?mes=siguiente">
                <button aria-label="Mes siguiente">&rsaquo;</button>
            </a>

        </section>

        <!-- Días de la semana -->

        <section id="diasdelasemana">
            <div class="dia">LUN</div>
            <div class="dia">MAR</div>
            <div class="dia">MIÉ</div>
            <div class="dia">JUE</div>
            <div class="dia">VIE</div>
            <div class="dia">SÁB</div>
            <div class="dia">DOM</div>
        </section>

        <!-- Calendario -->

        <section id="calendario">

            <?php

                // Abro la base de datos
                $basededatos = new SQLite3('calendario.db');

                // Pinto los días vacíos anteriores al día 1
                for($dia = 1; $dia < $primerlunes; $dia++){

                    echo '<div class="dia vacio"></div>';

                }

                // Pinto los días de verdad
                for($dia = 1; $dia <= $diasdelmes; $dia++){

                    $clase = "dia seleccionable";

                    // Compruebo si es el día actual
                    if(
                        $dia == date('d') &&
                        $_SESSION['mes'] == date('m') &&
                        $_SESSION['anio'] == date('Y')
                    ){
                        $clase .= " actual";
                    }

                    // Abro el día y le asigno el evento onclick
                    echo '<div class="'.$clase.'" onclick="abrirModal('.
                        (int)$_SESSION['anio'].','.
                        (int)$_SESSION['mes'].','.
                        $dia.
                    ')">';

                    // Pinto el número del día
                    echo '<div class="numero">'.$dia.'</div>';

                    // Pinto el icono para añadir eventos
                    echo '<div class="agregar">+</div>';

                    // Consulto los eventos del día
                    $peticion = "
                        SELECT * FROM eventos
                        WHERE
                            anio = '".(int)$_SESSION['anio']."'
                        AND
                            mes = '".str_pad($_SESSION['mes'], 2, "0", STR_PAD_LEFT)."'
                        AND
                            dia = '".str_pad($dia, 2, "0", STR_PAD_LEFT)."'
                        ORDER BY hora, minuto, id
                    ";

                    $resultado = $basededatos->query($peticion);

                    // Pinto los eventos
                    while($fila = $resultado->fetchArray(SQLITE3_ASSOC)){

                        $color = $fila['color'];

                        if(!preg_match('/^#[0-9a-fA-F]{6}$/', $color)){
                            $color = '#6495ed';
                        }

                        echo '<div class="evento" style="background:'.
                            $color.
                            '">'.
                            htmlspecialchars(
                                $fila['nombre'],
                                ENT_QUOTES,
                                'UTF-8'
                            ).
                        '</div>';

                    }

                    echo '</div>';

                }

                // Completo los días vacíos al final del mes
                $celdas = $primerlunes - 1 + $diasdelmes;

                while($celdas % 7 != 0){

                    echo '<div class="dia vacio"></div>';
                    $celdas++;

                }

                // Cierro la conexión
                $basededatos->close();

            ?>

        </section>

        <p id="ayuda">
            Pulsa sobre cualquier día para añadir un nuevo evento
        </p>

        <!-- Ventana modal -->

        <dialog id="formulario">

            <header>

                <div>
                    <h2>Nuevo evento</h2>
                    <p id="fechaseleccionada"></p>
                </div>

                <button type="button" onclick="cerrarModal()">
                    &times;
                </button>

            </header>

            <form action="?" method="POST">

                <div class="camposfecha">

                    <label>
                        Año
                        <input
                            type="number"
                            name="anio"
                            id="anio"
                            readonly
                        >
                    </label>

                    <label>
                        Mes
                        <input
                            type="number"
                            name="mes"
                            id="mes"
                            readonly
                        >
                    </label>

                    <label>
                        Día
                        <input
                            type="number"
                            name="dia"
                            id="dia"
                            readonly
                        >
                    </label>

                </div>

                <label>
                    Nombre del evento
                    <input
                        type="text"
                        name="nombre"
                        id="nombre"
                        placeholder="¿Qué tienes previsto?"
                        required
                    >
                </label>

                <label>
                    Color del evento
                    <input
                        type="color"
                        name="color"
                        id="color"
                        value="#6495ed"
                    >
                </label>

                <footer>

                    <button type="button" onclick="cerrarModal()">
                        Cancelar
                    </button>

                    <input type="submit" value="Crear evento">

                </footer>

            </form>

        </dialog>

        <script>

            // Abro el modal y relleno la fecha seleccionada
            function abrirModal(anio, mes, dia){

                document.querySelector("#anio").value = anio;
                document.querySelector("#mes").value = mes;
                document.querySelector("#dia").value = dia;

                // Limpio el formulario
                document.querySelector("#nombre").value = "";
                document.querySelector("#color").value = "#6495ed";

                // Creo una fecha en JavaScript
                let fecha = new Date(anio, mes - 1, dia);

                // Muestro la fecha en formato legible
                document.querySelector("#fechaseleccionada").textContent =
                    fecha.toLocaleDateString("es-ES", {
                        weekday: "long",
                        year: "numeric",
                        month: "long",
                        day: "numeric"
                    });

                // Abro el modal
                document.querySelector("#formulario").showModal();

                // Pongo el cursor en el nombre del evento
                document.querySelector("#nombre").focus();

            }

            // Cierro el modal
            function cerrarModal(){

                document.querySelector("#formulario").close();

            }

            // Cierro el modal al pulsar fuera
            document.querySelector("#formulario").onclick = function(evento){

                if(evento.target == this){

                    let rectangulo = this.getBoundingClientRect();

                    if(
                        evento.clientX < rectangulo.left ||
                        evento.clientX > rectangulo.right ||
                        evento.clientY < rectangulo.top ||
                        evento.clientY > rectangulo.bottom
                    ){
                        cerrarModal();
                    }

                }

            }

        </script>

    </body>
</html>