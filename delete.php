<?php declare(strict_types=1);

include("conexion.php");

try {

    $id = 1;

    $sql = 'DELETE FROM USUARIO 
            WHERE ID = :ID';

    $stmt = $pdo->prepare($sql);

    $resultado = $stmt->execute([
        'ID' => $id
    ]);

    if ($resultado) {

        echo "Usuario eliminado correctamente.";

    }

} catch (\PDOException $e) {

    echo "Error al eliminar: " . $e->getMessage();

}