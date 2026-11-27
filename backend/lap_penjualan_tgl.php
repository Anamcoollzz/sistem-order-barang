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
$pdf->Cell(0,0.7,'LAPORAN PENJUALAN',0,0,'C');
$pdf->ln(1);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,0.7,"Periode ". indonesian_date($_POST['tgl1'])."S/D ".indonesian_date($_POST['tgl2'])."",0,0,'C');
$pdf->ln(1);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(5.3,0.7,"Di cetak pada : ".indonesian_date($timestamp),0,0,'C');
$pdf->ln(1);
$pdf->Cell(1, 0.8, 'NO', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'ID Pesan', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'Tanggal Pesan', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'ID SJ', 1, 0, 'C');
$pdf->Cell(6, 0.8, 'Nama Barang', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'Harga Jual', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'Jumlah Beli', 1, 0, 'C');
$pdf->Cell(3, 0.8, 'Total Harga', 1, 1, 'C');


$tgl1 = $_POST['tgl1']; //penamaan disesuaikan
$tgl2 = $_POST['tgl2']; //penamaan disesuaikan

$no=1;
$qy = "SELECT * FROM transaksi_detail 
		inner join tbl_pesan on transaksi_detail.id_pesan=tbl_pesan.id_pesan
		inner join setup_barang on transaksi_detail.id_barang=setup_barang.id_barang";
if (isset($tgl1) and isset($tgl2)) {
	$qy .=" where tgl_pesan between '$tgl1' and '$tgl2' and status='S2' order by id_tdetail "; //kolom disesuaikan
}
$query=mysqli_query($kon,$qy);
while($lihat=mysqli_fetch_array($query)){
	$pdf->Cell(1, 0.8, $no , 1, 0, 'C');
	$pdf->Cell(3, 0.8, "YSA00".($lihat['id_pesan'])."",1, 0, 'C');
	$pdf->Cell(3, 0.8, indonesian_date($lihat['tgl_pesan']),1, 0, 'C');
	$pdf->Cell(3, 0.8, "SJ00".($lihat['id_pesan'])."",1, 0, 'C');
	$pdf->Cell(6, 0.8, $lihat['namabarang'], 1, 0,'C');
	$pdf->Cell(3, 0.8, "Rp. ".number_format($lihat['harga'])."", 1, 0,'C');
	$pdf->Cell(3, 0.8, $lihat['jumlah']. " Dus", 1, 0,'C');
	$pdf->Cell(3, 0.8, "Rp. ".number_format($lihat['harga']*$lihat['jumlah'])."",1, 1, 'C');
	
	$no++;
}
	$pdf->Cell(19, 0.8, 'Grand Total', 1, 0, 'C');


$qy = "SELECT sum(jumlah) as totaljmlbeli from transaksi_detail 
		inner join tbl_pesan on transaksi_detail.id_pesan=tbl_pesan.id_pesan
		inner join setup_barang on transaksi_detail.id_barang=setup_barang.id_barang";
if(isset($tgl1) and isset($tgl2)) {
	$qy.=" where tgl_pesan between '$tgl1' and '$tgl2' and status='S2' "; //kolom disesuaikan
}
$q=mysqli_query($kon,$qy);
while($total=mysqli_fetch_array($q)){

	$pdf->Cell(3, 0.8,$total['totaljmlbeli']. " Dus", 1, 0, 'C');
}

$qy = "SELECT sum(harga*jumlah) as totalharga2 from transaksi_detail 
		inner join tbl_pesan on transaksi_detail.id_pesan=tbl_pesan.id_pesan
		inner join setup_barang on transaksi_detail.id_barang=setup_barang.id_barang";
if(isset($tgl1) and isset($tgl2)) {
	$qy.=" where tgl_pesan between '$tgl1' and '$tgl2' and status='S2' "; //kolom disesuaikan
}
$j=mysqli_query($kon,$qy);
$total = 0;
while($total2=mysqli_fetch_array($j)){

	$pdf->Cell(3, 0.8,"Rp. ".number_format($total2['totalharga2'])."", 1, 1, 'C');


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