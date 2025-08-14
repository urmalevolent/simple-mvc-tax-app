<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fa-solid fa-user fa-sm"></i> Data Laporan Pajak Penduduk</h3>
                    <div class="card-tools">
                    </div>
                </div>
                <div class="card-body table-responsive p-3">
                    <table class="table table-hover text-nowrap" id="bayar_pajak">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Alamat</th>
                                <th>Nomor telepon</th>
                                <th>Pekerjaan</th>
                                <th>Total Pajak Per Tahun</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data['pjk'] as $pjk) : ?>
                                <tr>
                                    <td class="align-middle pl-3"><?= $no++;  ?></td>
                                    <td><img src="../public/img/<?= $pjk['foto']; ?>" class="rounded-circle" style="object-position: center; object-fit: cover;" width="70" height="70"></td>
                                    <td class="align-middle"><?= $pjk['nama'];  ?></td>
                                    <td class="align-middle"><?= $pjk['email'];  ?></td>
                                    <td class="align-middle"><?= $pjk['alamat'];  ?></td>
                                    <td class="align-middle"><?= $pjk['no_telepon'];  ?></td>
                                    <td class="align-middle"><?= $pjk['pekerjaan'];  ?></td>
                                    <td class="align-middle"><?= $pjk['total_pajak'];  ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>