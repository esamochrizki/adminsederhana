<?php include 'koneksi.php';

$id = $_GET['id'];

$del = $konek->query("delete from surat where no='$id'");

?>

<script>
    document.location.href="surat.php";
</script>