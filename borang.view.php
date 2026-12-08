<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Permohonan Tambah Masa Rehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">

    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="index.php?sumber=session" class="btn <?php echo aktif($sumber, 'session'); ?>">Session</a>
        <a href="index.php?sumber=cookies" class="btn <?php echo aktif($sumber, 'cookies'); ?>">Cookies</a>
        <a href="index.php?sumber=mysql" class="btn <?php echo aktif($sumber, 'mysql'); ?>">MySQL</a>
    </div>

    <?php if ($mesej_db != '') { ?>
        <div class="alert alert-danger"><?php echo h($mesej_db); ?></div>
    <?php } ?>

    <h3 class="mb-4">Borang Permohonan Tambah Masa Rehat</h3>

    <form action="proses.php" method="post" novalidate>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
            <input type="text" class="form-control<?php echo salah('nama'); ?>" id="nama" name="nama" value="<?php echo h($data['nama']); ?>">
            <?php mesej('nama'); ?>
        </div>

        <div class="mb-3">
            <label for="no_matrik" class="form-label">No. Matrik <span class="text-danger">*</span></label>
            <input type="text" class="form-control<?php echo salah('no_matrik'); ?>" id="no_matrik" name="no_matrik" value="<?php echo h($data['no_matrik']); ?>">
            <?php mesej('no_matrik'); ?>
        </div>

        <div class="mb-3">
            <label for="no_telefon" class="form-label">No. Telefon <span class="text-danger">*</span></label>
            <input type="text" class="form-control<?php echo salah('no_telefon'); ?>" id="no_telefon" name="no_telefon" value="<?php echo h($data['no_telefon']); ?>">
            <?php mesej('no_telefon'); ?>
        </div>

        <div class="mb-3">
            <label for="emel" class="form-label">E-mel <span class="text-danger">*</span></label>
            <input type="text" class="form-control<?php echo salah('emel'); ?>" id="emel" name="emel" value="<?php echo h($data['emel']); ?>">
            <?php mesej('emel'); ?>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
            <textarea class="form-control<?php echo salah('alamat'); ?>" id="alamat" name="alamat" rows="3"><?php echo h($data['alamat']); ?></textarea>
            <?php mesej('alamat'); ?>
        </div>

        <div class="mb-3">
            <label for="masa" class="form-label">Masa (Jam) <span class="text-danger">*</span></label>
            <input type="time" class="form-control<?php echo salah('masa'); ?>" id="masa" name="masa" value="<?php echo h($data['masa']); ?>">
            <?php mesej('masa'); ?>
        </div>

        <div class="mb-3">
            <label for="alasan" class="form-label">Alasan Permohonan <span class="text-danger">*</span></label>
            <textarea class="form-control<?php echo salah('alasan'); ?>" id="alasan" name="alasan" rows="3"><?php echo h($data['alasan']); ?></textarea>
            <?php mesej('alasan'); ?>
        </div>

        <button type="submit" class="btn btn-success">Submit</button>
    </form>

</div>
</body>
</html>