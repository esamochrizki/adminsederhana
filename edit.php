<?php include 'koneksi.php';
include 'boot.php';
$id = $_GET["id"];
$tampil = $konek->query("select * from surat where no=$id");
$data = $tampil->fetch_array();
?>




<div class="container mb-2">

    <div class="card">
        <form method="POST" action="">
            <div class="card-body">
                <form class="mb-3">
                    <h1 class="text-center">Edit</h1>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Nosurat</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2" placeholder="Nosurat"
                            name="no_surat" value="<?= $data['no_surat'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Tanggal</label>
                        <input type="Date" class="form-control" id="formGroupExampleInput2" name="tgl_surat"
                            value="<?= $data['tgl_surat'] ?>" placeholder="Tanggal">
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Typesurat</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2" name="type_surat"
                            value="<?= $data['type_surat'] ?>" placeholder="Type">
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Isisurat</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2" name="isi_surat"
                            value="<?= $data['isi_surat'] ?>" placeholder="Isisurat">
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Kepada</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2" name="ditunjukan_kpd"
                            value="<?= $data['ditunjukan_kpd'] ?>" placeholder="Kepada">
                    </div>

                    <div class="text-center">
                        <button class="btn  btn-primary" name="simpan">Simpan</button>
                    </div>

                </form>

            </div>
    </div>

</div>


<?php
if (isset($_POST["simpan"])) {

    include "koneksi.php";
    $no_surat = $_POST['no_surat'];
    $tgl_surat = $_POST['tgl_surat'];
    $type_surat = $_POST['type_surat'];
    $isi_surat = $_POST['isi_surat'];
    $ditunjukan_kpd = $_POST['ditunjukan_kpd'];

    $simpan = $konek->query("update surat set no_surat='$_POST[no_surat]',tgl_surat='$_POST[tgl_surat]',type_surat='$_POST[type_surat]',isi_surat='$_POST[isi_surat]',ditunjukan_kpd='$_POST[ditunjukan_kpd]' where no='$id'");



}

?>