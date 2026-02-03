<?php
require_once '../../config/database.php';
require_once '../../libs/fpdf.php';

$start_date = isset($_GET['start']) ? $_GET['start'] : date('Y-m-01');
$end_date = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d');

$poList = [];
$totalPurchases = 0;
if (isset($pdo)) {
    try {
        $sql = "SELECT p.*, s.name as supplier_name 
                FROM purchases p 
                JOIN suppliers s ON p.supplier_id = s.id 
                WHERE DATE(p.purchase_date) BETWEEN ? AND ?
                ORDER BY p.purchase_date DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$start_date, $end_date]);
        $poList = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($poList as $po)
            $totalPurchases += $po['total_amount'];

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

class PDF extends FPDF
{
    /**
     * Page Header
     */
    function Header()
    {
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'KARUNIA TEXTILE', 0, 1, 'C');
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 10, 'Laporan Pembelian (Purchase Order)', 0, 1, 'C');
        $this->Line(10, 35, 200, 35);
        $this->Ln(10);
    }

    /**
     * Page Footer
     */
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

$pdf->Cell(30, 6, 'Periode:', 0, 0);
$pdf->Cell(0, 6, date('d/m/Y', strtotime($start_date)) . ' - ' . date('d/m/Y', strtotime($end_date)), 0, 1);
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(25, 10, 'No. PO', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Tanggal', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'Supplier', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Total', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Status', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 9);
if (empty($poList)) {
    $pdf->Cell(170, 10, 'Tidak ada data pembelian pada periode ini.', 1, 1, 'C');
} else {
    foreach ($poList as $row) {
        $pdf->Cell(25, 8, 'PO-' . str_pad($row['id'], 5, '0', STR_PAD_LEFT), 1, 0, 'C');
        $pdf->Cell(30, 8, date('d/m/Y', strtotime($row['purchase_date'])), 1, 0, 'C');
        $pdf->Cell(50, 8, substr($row['supplier_name'], 0, 25), 1, 0, 'L');
        $pdf->Cell(35, 8, 'Rp ' . number_format($row['total_amount'], 0, ',', '.'), 1, 0, 'R');

        $status = ucfirst($row['status']);
        $pdf->Cell(30, 8, $status, 1, 1, 'C');
    }
}

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(105, 10, 'Grand Total Pembelian', 1, 0, 'R');
$pdf->Cell(35, 10, 'Rp ' . number_format($totalPurchases, 0, ',', '.'), 1, 1, 'R');
$pdf->Cell(30, 10, '', 1, 1, 'C');

$pdf->Ln(10);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Dicetak oleh: Admin', 0, 1, 'R');
$pdf->Cell(0, 5, 'Waktu: ' . date('d/m/Y H:i'), 0, 1, 'R');

$pdf->Output();
?>