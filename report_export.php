<?php
require 'vendor/autoload.php'; // Load PhpSpreadsheet

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$conn = new mysqli("localhost", "root", "", "jenny_store");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    if (isset($_POST['export_products'])) {
        $sheet->setTitle("Top Selling Products");
        $sheet->setCellValue('A1', 'Product Name');
        $sheet->setCellValue('B1', 'Total Quantity Sold');

        $sql = "
            SELECT 
                p.name AS product_name,
                SUM(oi.quantity) AS total_quantity_sold
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            GROUP BY oi.product_id
            ORDER BY total_quantity_sold DESC
            LIMIT 10;
        ";

        $result = $conn->query($sql);
        $rowNum = 2;
        while ($row = $result->fetch_assoc()) {
            $sheet->setCellValue("A{$rowNum}", $row['product_name']);
            $sheet->setCellValue("B{$rowNum}", $row['total_quantity_sold']);
            $rowNum++;
        }

        $filename = 'Top_10_Best_Selling_Products.xlsx';
    }

    if (isset($_POST['export_clients'])) {
        $sheet->setTitle("Top Clients");
        $sheet->setCellValue('A1', 'Customer Name');
        $sheet->setCellValue('B1', 'Total Orders');
        $sheet->setCellValue('C1', 'Total Spent (Rs)');

        $sql = "
            SELECT 
                c.name AS customer_name,
                COUNT(DISTINCT o.id) AS total_orders,
                SUM(oi.quantity * p.price) AS total_spent
            FROM customers c
            JOIN orders o ON c.id = o.customer_id
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            GROUP BY c.id
            ORDER BY total_spent DESC
            LIMIT 10;
        ";

        $result = $conn->query($sql);
        $rowNum = 2;
        while ($row = $result->fetch_assoc()) {
            $sheet->setCellValue("A{$rowNum}", $row['customer_name']);
            $sheet->setCellValue("B{$rowNum}", $row['total_orders']);
            $sheet->setCellValue("C{$rowNum}", number_format($row['total_spent'], 2));
            $rowNum++;
        }

        $filename = 'Top_10_Clients.xlsx';
    }

    // Output as downloadable .xlsx file
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment;filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save("php://output");
    exit;
}

$conn->close();
?>
