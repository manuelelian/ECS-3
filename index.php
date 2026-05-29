<?php
    include "conexion.php";
    
    try {
        $stmt = $pdo->query("SELECT * FROM clientes");
        $clientes = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
        $clientes = [];
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-table-container {
            border-radius: 8px;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-light py-5">

    <div class="container" style="max-width: 1000px;">
        <div class="card shadow-sm card-table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                        <tr>
                            <th scope="col" class="ps-4">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Email</th>
                            <th scope="col">Telefono</th>
                            <th scope="col" class="pe-4 text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($clientes) > 0): ?>
                            <?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td class="ps-4"><?php echo htmlspecialchars($cliente->id); ?></td>
                                    <td><?php echo htmlspecialchars($cliente->nombre); ?></td>
                                    <td><?php echo htmlspecialchars($cliente->email); ?></td>
                                    <td><?php echo htmlspecialchars($cliente->telefono); ?></td>
                                    <td class="pe-4 text-end">
                                        
                                        <form action="eliminar.php" method="POST" style="margin: 0;>
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($cliente->id); ?>">
                                            <a href= "eliminar.php?id=<?=$cliente->id?>" class="btn btn-sm btn-danger">Eliminar</a>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No hay clientes para mostrar.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>