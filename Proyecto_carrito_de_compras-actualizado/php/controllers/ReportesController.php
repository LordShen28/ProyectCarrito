<?php
session_start();
include '../db.php';

// Validación de sesión y rol de administrador
if (!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    die(json_encode(["error" => "Acceso denegado. Permisos insuficientes."]));
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

// 1. Obtener los 5 productos más vendidos del mes actual (Gráfico)
if ($action == 'top5_mensual') {
    header('Content-Type: application/json');
    $query = "
        SELECT p.nombre, SUM(dp.cantidad) as total_vendido 
        FROM detalles_pedido dp
        JOIN productos p ON dp.producto_id = p.id
        JOIN pedidos pe ON dp.pedido_id = pe.id
        WHERE MONTH(pe.fecha) = MONTH(CURRENT_DATE()) AND YEAR(pe.fecha) = YEAR(CURRENT_DATE())
        GROUP BY p.id
        ORDER BY total_vendido DESC
        LIMIT 5
    ";
    $result = mysqli_query($conexion, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit();
} 
// 2. Generar Reporte de Inventario en PDF
elseif ($action == 'pdf_inventario') {
    require('../libs/fpdf.php');
    class PDF extends FPDF {
        function Header() {
            $this->SetFont('Arial','B',15);
            $this->Cell(80);
            $this->Cell(30,10,'GuarosMarket - Reporte Administrativo',0,0,'C');
            $this->Ln(20);
        }
        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial','I',8);
            $this->Cell(0,10,'Pagina '.$this->PageNo(),0,0,'C');
        }
    }

    $pdf = new PDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',12);

    // INVENTARIO Y STOCK CRITICO
    $pdf->Cell(0, 10, 'Inventario Actual (Destacando Stock Critico)', 0, 1);
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(90, 10, 'Producto', 1);
    $pdf->Cell(30, 10, 'Precio', 1);
    $pdf->Cell(30, 10, 'Stock Actual', 1);
    $pdf->Cell(30, 10, 'Minimo', 1);
    $pdf->Ln();

    $pdf->SetFont('Arial','',10);
    $query = "SELECT nombre, precio, stock_actual, stock_minimo FROM productos";
    $result = mysqli_query($conexion, $query);
    while($row = mysqli_fetch_assoc($result)) {
        $pdf->Cell(90, 10, utf8_decode($row['nombre']), 1);
        $pdf->Cell(30, 10, '$' . number_format($row['precio'], 2), 1);
        
        // Destacar si el stock es crítico
        if ($row['stock_actual'] < $row['stock_minimo']) {
            $pdf->SetTextColor(255, 0, 0); // Rojo
        } else {
            $pdf->SetTextColor(0, 0, 0); // Negro
        }
        
        $pdf->Cell(30, 10, $row['stock_actual'], 1);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(30, 10, $row['stock_minimo'], 1);
        $pdf->Ln();
    }

    $pdf->Ln(10);
    // PEDIDOS RECIENTES
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(0, 10, 'Listado de Pedidos Recientes', 0, 1);
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(30, 10, 'ID Pedido', 1);
    $pdf->Cell(60, 10, 'Fecha', 1);
    $pdf->Cell(40, 10, 'Total', 1);
    $pdf->Ln();

    $pdf->SetFont('Arial','',10);
    $query2 = "SELECT id, fecha, total FROM pedidos ORDER BY fecha DESC LIMIT 10";
    $result2 = mysqli_query($conexion, $query2);
    while($row2 = mysqli_fetch_assoc($result2)) {
        $pdf->Cell(30, 10, $row2['id'], 1);
        $pdf->Cell(60, 10, $row2['fecha'], 1);
        $pdf->Cell(40, 10, '$' . number_format($row2['total'], 2), 1);
        $pdf->Ln();
    }

    $pdf->Output('I', 'Reporte_GuarosMarket.pdf');
    exit();
}
// 3. Generar Reporte de Inventario en Excel (CSV)
elseif ($action == 'excel_inventario') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=inventario.csv');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, array('Producto', 'Precio', 'Stock Actual', 'Stock Minimo', 'Estado'));

    $query = "SELECT nombre, precio, stock_actual, stock_minimo FROM productos";
    $result = mysqli_query($conexion, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        $estado = ($row['stock_actual'] < $row['stock_minimo']) ? 'CRITICO' : 'OK';
        fputcsv($output, array(utf8_decode($row['nombre']), $row['precio'], $row['stock_actual'], $row['stock_minimo'], $estado));
    }
    
    fclose($output);
    exit();
}
?>
