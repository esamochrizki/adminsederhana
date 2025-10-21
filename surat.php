<?php include 'boot.php' ?>

<table class="table">
    <thead>
        <tr>
            <th scope="col">No</th>
            <th scope="col">Nosurat</th>
            <th scope="col">tanggal</th>
            <th scope="col">Type</th>
            <th scope="col">Isi</th>
            <th scope="col">Kepada</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>

        <?php include "koneksi.php";
        $tampil = $konek->query("select * from surat");
        foreach ($tampil as $data) {
            @$no++;
            ?>
            <tr>
                <th scope="row"><?= $no; ?></th>
                <td><?= $data['no_surat']; ?></td>
                <td><?= $data['tgl_surat']; ?></td>
                <td><?= $data['type_surat']; ?></td>
                <td><?= $data['isi_surat']; ?></td>
                <td><?= $data['ditunjukan_kpd']; ?></td>
                <td>
                    <a href="delete.php?id=<?= $data['no']; ?>" onclick="return confirm ('Apakah anda yakin?')"><button class="btn btn-danger"><i class="bi bi-trash"></i></button>
                    </a>
                    <a href="edit.php?id=<?= $data['no']; ?>"><button class="btn btn-warning"><i class="bi bi-pencil-square"></i></button></a>
                </td>
            </tr>
        </tbody>
    <?php } ?>
</table>
</div>