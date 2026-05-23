<?php declare(strict_types=1);

include("conexion.php");

try {

    $primerNombre = 'Edson';
    $primerApellido = 'Gonzalez';
    $alias = 'edson123';

    $sql = 'INSERT INTO USUARIO 
            (PRIMER_NOMBRE, PRIMER_APELLIDO, ALIAS) 
            VALUES 
            (:PRIMER_NOMBRE, :PRIMER_APELLIDO, :ALIAS)';

    $stmt = $pdo->prepare($sql);

    $resultado = $stmt->execute([
        'PRIMER_NOMBRE' => $primerNombre,
        'PRIMER_APELLIDO' => $primerApellido,
        'ALIAS' => $alias
    ]);

    if ($resultado) {

        echo "Usuario insertado correctamente.";

    }

} catch (\PDOException $e) {

    echo "Error al insertar: " . $e->getMessage();

}