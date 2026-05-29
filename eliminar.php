<?php
    include "conexion.php";

    // Verificamos si el ID llegó por el formulario (POST)
    if (isset($_GET['id'])) {
        $id_eliminar = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = :id");
        $stmt->execute([':id' => $id_eliminar]);
    }
?>

<div style="display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border-radius: 8px; background-color: #f0fdf4; border: 1px solid #bbf7d0; max-width: 550px; margin: 20px auto; font-family: system-ui, -apple-system, sans-serif;">
    <div style="display: flex; align-items: center; gap: 10px;">
        <span style="color: #16a34a; font-size: 1.2rem; font-weight: bold; line-height: 1;">✓</span>
        <span style="color: #166534; font-size: 0.9rem; font-weight: 500;">Usuario eliminado con éxito.</span>
    </div>
    <a href="index.php" style="color: #166534; background-color: #dcfce7; border: 1px solid #86efac; border-radius: 6px; padding: 6px 16px; font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: background-color 0.2s;">
        Volver
    </a>
</div>