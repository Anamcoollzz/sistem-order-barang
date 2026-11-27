<?php

include "../config/koneksi.php";
include"date_helper.php";
require('pdf/fpdf.php');

$timestamp = date('d-F-Y');

$pdf = new FPDF("L","cm","A4");

$pdf->SetMargins(2,1,1);
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','B',20);
$pdf->SetX(4);            
$pdf->MultiCell(23,0.5,'CV YANG SHUI ABADI',0,'C');
$pdf->SetX(4);
$pdf->MultiCell(23,0.5,'',0,'L');    
$pdf->SetFont('Arial','B',12);
$pdf->SetX(4);
$pdf->MultiCell(23,0.5,'Kp. Batu Tapak RT. 002 RW. 04 Kel Pedurenan',0,'C');
$pdf->SetX(4);
$pdf->MultiCell(23,0.5,'Kec. Gudung Sindur, BOGOR - JAWA BARAT',0,'C');
$pdf->Line(1,3.1,28.5,3.1);
$pdf->SetLineWidth(0.1);      
$pdf->Line(1,3.2,28.5,3.2);   
$pdf->SetLineWidth(0);
$pdf->ln(1);
$pdf->SetFont('Arial','B',18);
$pdf->Cell(0,0.7,'LAPORAN DATA BARANG',0,0,'C');
$pdf->ln(1);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(5.3,0.7,"Di cetak pada : ".indonesian_date($timestamp),0,0,'C');
$pdf->ln(1);
$pdf->Cell(1, 0.8, 'NO', 1, 0, 'C');
$pdf->Cell(9.6, 0.8, 'Nama Barang', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'Satuan', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'Sisa', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'Harga Barang', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'Diskon', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'Harga Jual', 1, 1, 'C');


$no=1;
$query = mysqli_query($kon,"SELECT * FROM setup_barang ");
while($lihat=mysqli_fetch_array($query)){
    $pdf->Cell(1, 0.8, $no , 1, 0, 'C');
    $pdf->Cell(9.6, 0.8, $lihat['namabarang'],1, 0, 'C');
    $pdf->Cell(3, 0.8, $lihat['satuan'],1, 0, 'C');
    $pdf->Cell(3, 0.8, $lihat['sisa']." Dus",1, 0, 'C');
    $pdf->Cell(3, 0.8, $lihat['hargabarang']. " IDR",1, 0, 'C');
    $pdf->Cell(3, 0.8, $lihat['diskon']." %", 1, 0,'C');
    $pdf->Cell(3, 0.8, $lihat['hargabarang']-(($lihat['diskon'])/100)*$lihat['hargabarang'], 1, 1,'C');
    
    $no++;
}





$pdf->ln(1);
$pdf->SetFont('Arial','B',10);
$pdf->MultiCell(43.3,0.5,"Bogor, ".indonesian_date($timestamp),0,'C');
$pdf->MultiCell(42,0.5,'Mengetahui,',0,'C');
$pdf->ln(1);
$pdf->ln(1);
$pdf->MultiCell(43,0.5,'(..................................)',0,'C');

$pdf->Output("laporan_buku.pdf","I");

?>