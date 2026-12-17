<?php
$sql1 = "SELECT * FROM product ORDER BY tanggal DESC";
$hasil1 = $conn->query($sql1);

$jumlah_product = $hasil1->num_rows;

$sql2 = "SELECT * FROM gallery ORDER BY tanggal DESC";
$hasil2 = $conn->query($sql2);

$jumlah_gallery = $hasil2->num_rows;
?>
<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-4">
    <div class="col">
        <div class="card border border-warning mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="p-3">
                        <h5 class="card-title"><i class="bi bi-bag"></i> Product</h5>
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill bg-brand fs-2"><?= $jumlah_product ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border border-warning mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="p-3">
                        <h5 class="card-title"><i class="bi bi-camera"></i> Gallery</h5>
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill bg-brand fs-2"><?= $jumlah_gallery ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
