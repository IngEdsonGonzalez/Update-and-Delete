<?php declare(strict_types=1);

include("conexion.php");

try {

    $sql = 'SELECT ID, PRIMER_NOMBRE, PRIMER_APELLIDO, ALIAS 
            FROM USUARIO';

    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    $usuarios = $stmt->fetchAll();

    if ($usuarios) {

        echo "<h2>Usuarios encontrados:</h2>";

        echo "<ul>";

        foreach ($usuarios as $usuario) {

            echo "<li>" .
            htmlspecialchars($usuario['PRIMER_NOMBRE']) .
            " (" .
            htmlspecialchars($usuario['ALIAS']) .
            ")</li>";
        }

        echo "</ul>";

    } else {

        echo "No se encontraron usuarios.";

    }

} catch (\PDOException $e) {

    echo "Error en la consulta: " . $e->getMessage();

}