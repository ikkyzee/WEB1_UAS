<?php
require('../../config/database.php');
require('../../libs/fpdf.php');

class PDF extends FPDF
{
    /**
     * Page Header
     */
    function Header()
    {
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'Laporan Riwayat Penjualan - Karunia Textile', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Jl. Otto Iskandardinata 143A, Bandung', 0, 1, 'C');
        $this->Ln(10);

        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(230, 230, 230);
        $this->Cell(10, 10, 'No', 1, 0, 'C', true);
        $this->Cell(35, 10, 'Tanggal', 1, 0, 'C', true);
        $this->Cell(60, 10, 'Nama Produk', 1, 0, 'C', true);
        $this->Cell(20, 10, 'Qty', 1, 0, 'C', true);
        $this->Cell(35, 10, 'Total', 1, 0, 'C', true);
        $this->Cell(30, 10, 'Status', 1, 0, 'C', true);
        $this->Ln();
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

$sql = "SELECT s.id, s.sale_date, s.total_amount, s.status, p.name as product_name, si.quantity, p.unit
        FROM sales s
        JOIN sale_items si ON s.id = si.sale_id
        JOIN products p ON si.product_id = p.id
        ORDER BY s.sale_date DESC";
$stmt = $pdo->query($sql);
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

$no = 1;
$total_income = 0;

foreach ($sales as $row) {
    $pdf->Cell(10, 8, $no++, 1, 0, 'C');
    $pdf->Cell(35, 8, date('d-m-Y H:i', strtotime($row['sale_date'])), 1, 0, 'C');
    $pdf->Cell(60, 8, $row['product_name'], 1, 0, 'L');
    $pdf->Cell(20, 8, $row['quantity'] . ' ' . $row['unit'], 1, 0, 'C');
    $pdf->Cell(35, 8, 'Rp ' . number_format($row['total_amount'], 0, ',', '.'), 1, 0, 'R');
    $pdf->Cell(30, 8, ucfirst($row['status']), 1, 0, 'C');
    $pdf->Ln();

    $total_income += $row['total_amount'];
}

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(125, 10, 'Total Pendapatan', 1, 0, 'R');
$pdf->Cell(65, 10, 'Rp ' . number_format($total_income, 0, ',', '.'), 1, 0, 'R');

$pdf->Output();
?>