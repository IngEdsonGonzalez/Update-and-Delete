<?php declare(strict_types=1);

include("conexion.php");

try {

    $id = 1;

    $primerNombre = 'Juan';
    $primerApellido = 'Perez';
    $alias = 'juanito';

    $sql = 'UPDATE USUARIO 
            SET PRIMER_NOMBRE = :PRIMER_NOMBRE,
                PRIMER_APELLIDO = :PRIMER_APELLIDO,
                ALIAS = :ALIAS
            WHERE ID = :ID';

    $stmt = $pdo->prepare($sql);

    $resultado = $stmt->execute([
        'ID' => $id,
        'PRIMER_NOMBRE' => $primerNombre,
        'PRIMER_APELLIDO' => $primerApellido,
        'ALIAS' => $alias
    ]);

    if ($resultado) {

        echo "Usuario actualizado correctamente.";

    }

} catch (\PDOException $e) {

    echo "Error al actualizar: " . $e->getMessage();

}