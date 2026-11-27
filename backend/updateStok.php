<?php session_start();

if(isset($_SESSION['user_admin'])){
	include "../config/koneksi.php";
	$username	=$_SESSION['user_admin'];
	$level		=$_SESSION['level'];
	
	
	if(isset($_POST['Edit'])){		
	
			mysqli_query($kon,"UPDATE setup_barang SET namabarang ='$_POST[namabarang]', stok='$_POST[stok]'+'$_POST[tambahstok]',sisa='$_POST[sisa]'+'$_POST[tambahstok]' WHERE id_barang = '$_POST[id]'");
			
		}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Beranda</title>
    <!-- Core CSS - Include with every page -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
    <!-- SB Admin CSS - Include with every page -->
    <link href="css/sb-admin.css" rel="stylesheet">

</head>

<body>

    <div id="wrapper">

       	<?php
			if($level=='gudang'){
				include"nav.php";
			}else{
				echo "Anda tidak punya hak access!! Hayoo!! sapa Loe??";
			}
		?>

        <div id="page-wrapper">
            <div class="row col-lg-12">
                <br/>
                <div class="panel panel-default">
                    <div class="panel-heading"><h3>Update Stok Barang</h3></div>
                    <div class="panel-body">
                        <div class="row col-lg-5">
                        	<form name="updateStok" action="updateStok.php" method="post" enctype="multipart/form-data">
							<?php
								if (isset($_GET['id'])){
									$comot_id=mysqli_query($kon,"select * from setup_barang where id_barang=".$_GET['id']);   
									$ngisi=mysqli_fetch_row($comot_id);
								}					 
							?>
                                <fieldset>
                                    <input name="id" type="hidden" value="<?php echo $ngisi[0]; ?>">
                                	<div class="form-group" hidden>
                                    	<label>Nama Barang</label>
                                        <input class="form-control" name="namabarang" type="text" placeholder="" value="<?php echo $ngisi[1]; ?>" readonly>
                                    </div>
                                    <div class="form-group" hidden>
                                        <label>Stok Barang</label>
                                        <input class="form-control" name="stok" type="number" placeholder="" value="<?php echo $ngisi[4]; ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Sisa Barang</label>
                                        <input class="form-control" name="sisa" placeholder="" value="<?php echo $ngisi[5]; ?>" readonly >
                                    </div>
                                    <div class="form-group">
                                        <label>Tambah Stok</label>
                                        <input class="form-control" name="tambahstok" type="number" placeholder="Input Tambah Stok Baru" value="<?php echo $ngisi[9]; ?>" required>
                                    </div>
                                    <?php
                                        if (isset($_GET['id'])){
                                    ?>
                                	<div class="btn-group">
                                    <input name="Edit" type="submit" value="Ubah" class="btn btn-info" data-hint="Klik untuk Hapus Post">
                                    </div>
                                    <?php
                                        }else{
                                    ?>
                                    <div class="btn-group">
                                	<div class="btn-group">
                                    <input name="Edit" type="submit" value="Tambah" class="btn" disabled>
                                    </div>
                                    <?php
                                        }
                                    ?>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                    
                    <div class="panel-body">
                        <div class="row col-lg-12">
                        	<table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th style="width: 14%" class="text-center">Nama Barang</th>
                                        <th class="text-center">Sisa</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                <?php
									$no=1;
									$comot=mysqli_query($kon,"select * from setup_barang order by id_barang");
									while($isi_tbl=mysqli_fetch_row($comot)){
								?>
                                    <tr>
                                        <td align="center"><?php echo $no++ ?></td>
                                        <td align="center" style="width: 14%"><?php echo $isi_tbl[1]; ?></td>
                                        <td align="center"><?php echo $isi_tbl[5]; ?></td>
                                        <td align="center" ">
                                        <a href="updateStok.php?id=<?php echo $isi_tbl[0]; ?>"><button type="button" class="btn btn-primary btn-xs"><i class="fa fa-wrench"></i></button></a>
                                        </td>
                                    </tr>
                                <?php
                                    }
                                ?>
                                </tbody>
                                
                            </table>
                        </div>
					</div>
                </div>
			</div>
        </div>
    </div>
    <script src="js/jquery-1.10.2.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="js/sb-admin.js"></script>
    <script type="text/javascript" src="tinymce/tinymce.min.js"></script>
	<script type="text/javascript">
    tinymce.init({
            selector: "textarea",
            plugins: [
                    "advlist autolink autosave link image lists charmap print preview hr anchor pagebreak spellchecker",
                    "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                    "table contextmenu directionality emoticons template textcolor paste textcolor filemanager"
            ],
    
            toolbar1: "newdocument | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | styleselect formatselect fontselect fontsizeselect",
            toolbar2: "cut copy paste | searchreplace | bullist numlist | outdent indent blockquote | undo redo | link unlink anchor image media code | inserttime preview | forecolor backcolor",
            toolbar3: "table | hr removeformat | subscript superscript | charmap emoticons | print fullscreen | ltr rtl | spellchecker | visualchars visualblocks nonbreaking template pagebreak restoredraft",
    
            menubar: false,
            toolbar_items_size: 'small',
            image_advtab: true,
            style_formats: [
                    {title: 'Bold text', inline: 'b'},
                    {title: 'Red text', inline: 'span', styles: {color: '#ff0000'}},
                    {title: 'Red header', block: 'h1', styles: {color: '#ff0000'}},
                    {title: 'Example 1', inline: 'span', classes: 'example1'},
                    {title: 'Example 2', inline: 'span', classes: 'example2'},
                    {title: 'Table styles'},
                    {title: 'Table row 1', selector: 'tr', classes: 'tablerow1'}
            ],
    
            templates: [
                    {title: 'Test template 1', content: 'Test 1'},
                    {title: 'Test template 2', content: 'Test 2'}
            ]
    });</script>
</body>

</html>
<?php
}else{
	session_destroy();
	header('Location:index.php?status=Silahkan Login');
}
?>