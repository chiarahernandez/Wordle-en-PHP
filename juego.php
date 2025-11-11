<?php
include 'conexion.php';
session_start();

// Función para reiniciar el juego, no pide parametros, es un proceso que va a ser llamado a lo largo del código
function reiniciar_juego() {
    global $mysqli;

    // Selecciona una palabra aleatoria no usada
    $sql = "SELECT id, palabra FROM palabras WHERE usada = 0 ORDER BY RAND() LIMIT 1";
    $result = mysqli_query($mysqli, $sql);

    if (mysqli_num_rows($result) > 0) {
        $fila = mysqli_fetch_assoc($result);
        $_SESSION['palabra'] = $fila['palabra'];
        $id_palabra = $fila['id'];

        // Marca la palabra seleccionada como usada
        $update_sql = "UPDATE palabras SET usada = 1 WHERE id = $id_palabra";
        mysqli_query($mysqli, $update_sql);
    } else {
        // Si no hay palabras no usadas, restablecer todas las palabras a usada = 0
        $update2_sql = "UPDATE palabras SET usada = 0";
        mysqli_query($mysqli, $update2_sql);

        // Vuelve a llamar a reiniciar_juego para seleccionar una nueva palabra
        reiniciar_juego();
    }

    // Inicializa los intentos, historial y cookies
    $_SESSION['intentos'] = 6;
    $_SESSION['historial'] = [];
    $tiempo_actual = time();
    $limite_tiempo = 100;
    setcookie('inicio_juego', $tiempo_actual, $tiempo_actual + $limite_tiempo, "/");
    setcookie('limite_juego', $limite_tiempo, $tiempo_actual + $limite_tiempo, "/");
    $_SESSION['inicio_juego'] = $tiempo_actual;
    $_SESSION['limite_juego'] = $limite_tiempo;
}


// Función para verificar si el tiempo límite ha expirado
function tiempo_expirado() {
    if (isset($_COOKIE['inicio_juego']) && isset($_COOKIE['limite_juego'])) { //verifica si estan las cookies definidas
        $inicio_juego = $_COOKIE['inicio_juego']; // se guarda el inicio del juego
        $limite_juego = $_COOKIE['limite_juego']; //se guarda el limite de tiempo
        $tiempo_restante = ($inicio_juego + $limite_juego) - time(); //en tiempo restante se guarda el inicio más el limite menos

        return $tiempo_restante <= 0; // Devuelve true si el tiempo ha expirado
    }
    return false;
}

// Función para obtener el tiempo restante
function obtener_tiempo_restante() {
    if (isset($_COOKIE['inicio_juego']) && isset($_COOKIE['limite_juego'])) {
        $inicio_juego = $_COOKIE['inicio_juego'];
        $limite_juego = $_COOKIE['limite_juego'];
        return max(0, ($inicio_juego + $limite_juego) - time());
    }
    return 0;
}

// Reiniciar el juego si la sesión está mal configurada o si es necesario reiniciar
// Llama a reiniciar_juego solo una vez en cada ciclo de ejecución
if (isset($_POST['reiniciar']) || !isset($_SESSION['palabra']) || !isset($_SESSION['intentos']) || tiempo_expirado()) {
    reiniciar_juego();
}


// Procesar la entrada del usuario
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['reiniciar'])) { 
    if (tiempo_expirado()) {
        $mensaje = "¡Se acabó el tiempo! Reinicia el juego para intentar de nuevo.";
        session_destroy();  // Terminar el juego si el tiempo ha expirado
    } else {
        if ($_SESSION['intentos'] > 0) {
            $entrada = strtolower(trim($_POST['palabra']));  
            $palabra_correcta = $_SESSION['palabra'];

            // Verificar si la palabra tiene 5 letras
            if (strlen($entrada) != 5) {
                $mensaje = "La palabra debe tener 5 letras.";
            } else {
                // Comparar palabra con la correcta
                $resultado = [];
                for ($i = 0; $i < 5; $i++) {
                    if ($entrada[$i] == $palabra_correcta[$i]) {
                        $resultado[$i] = "<div class='square correct'>{$entrada[$i]}</div>";
                    } elseif (strpos($palabra_correcta, $entrada[$i]) !== false) {
                        $resultado[$i] = "<div class='square misplaced'>{$entrada[$i]}</div>";
                    } else {
                        $resultado[$i] = "<div class='square incorrect'>{$entrada[$i]}</div>";
                    }
                }
                // Guardar el resultado formateado en el historial
                $_SESSION['historial'][] = implode(" ", $resultado);

                // Verificar si el jugador ha ganado
                if ($entrada == $palabra_correcta) {
                    $mensaje = "¡Felicidades! Adivinaste la palabra: <strong>$palabra_correcta</strong>";
                    session_destroy();  // Reiniciar la sesión al ganar
                } else {
                    // Reducir el número de intentos
                    $_SESSION['intentos']--;
                    if ($_SESSION['intentos'] == 0) {
                        $mensaje = "¡Lo siento! Has perdido. La palabra correcta era: <strong>$palabra_correcta</strong>";
                        session_destroy();  // Reiniciar el juego al perder
                    }
                }
            }
        } else {
            $mensaje = "¡No te quedan más intentos!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wordle en PHP</title>
    <link rel="stylesheet" href="estilos.css">
    <script>
        // JavaScript para mostrar el tiempo restante
        function mostrarTiempoRestante(segundos) {
            var cuentaAtras = setInterval(function () {
                var minutos = Math.floor(segundos / 60);
                var segundosRestantes = segundos % 60;
                document.getElementById("temporizador").innerHTML = minutos + "m " + segundosRestantes + "s";

                if (segundos <= 0) {
                    clearInterval(cuentaAtras);
                    document.getElementById("temporizador").innerHTML = "¡Tiempo agotado!";
                    document.getElementById("formulario").style.display = "none"; // Ocultar el formulario cuando se acaba el tiempo
                }
                segundos--;
            }, 1000);
        }

        window.onload = function () {
            var tiempoRestante = <?php echo obtener_tiempo_restante(); ?>;
            mostrarTiempoRestante(tiempoRestante);
        };
    </script>
</head>
<body>

<div class="container">
    <h1>¡Adivina la palabra!</h1>
    <p>Te quedan <strong><?php echo $_SESSION['intentos']; ?></strong> intentos.</p>

    <div id="temporizador"></div> <!-- Mostrar el temporizador -->

    <?php
    // Verificar si el tiempo ha expirado
    if (tiempo_expirado()) {
        echo "<p>¡Se acabó el tiempo! Reinicia el juego para intentarlo de nuevo.</p>";
    } elseif ($_SESSION['intentos'] > 0) {
        // Mostrar el formulario solo si quedan intentos y el tiempo no ha expirado
        echo '
        <form id="formulario" method="POST" action="juego.php">
            <input type="text" name="palabra" maxlength="5" placeholder="Introduce una palabra" required>
            <br>
            <button type="submit">Adivinar</button>
        </form>';
    } else {
        echo "<p>El juego ha terminado. ¡Reinicia para jugar de nuevo!</p>";
    }
    ?>

    <div class="result">
        <?php
        if (!empty($mensaje)) {
            echo $mensaje;
        }
        ?>
    </div>

    <div class="history">
    <?php
    $historial_completo = $_SESSION['historial'];
    $filas_faltantes = 6 - count($historial_completo);

    foreach ($historial_completo as $intento) {
        echo "<div>$intento</div>";
    }

    for ($i = 0; $i < $filas_faltantes; $i++) {
        echo "<div class='fila-vacia'>";
        for ($j = 0; $j < 5; $j++) {
            echo "<div class='square empty'></div>";
        }
        echo "</div>";
    }
    ?>
    </div>

    <form method="POST" action="juego.php">
        <input type="hidden" name="reiniciar" value="1">
        <button type="submit">Reiniciar juego</button>
    </form>
</div>

</body>
</html>
