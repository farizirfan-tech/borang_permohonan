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
        <a href="#" class="btn btn-outline-primary">Session</a>
        <a href="#" class="btn btn-outline-primary">Cookies</a>
        <a href="#" class="btn btn-outline-primary">MySQL</a>
    </div>

    <h3 class="mb-4">Borang Permohonan Tambah Masa Rehat</h3>

    <form action="proses.php" method="post" novalidate>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama" name="nama">
        </div>
        <div class="mb-3">
            <label for="no_matrik" class="form-label">No. Matrik <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="no_matrik" name="no_matrik">
        </div>
        <div class="mb-3">
            <label for="no_telefon" class="form-label">No. Telefon <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="no_telefon" name="no_telefon">
        </div>
        <div class="mb-3">
            <label for="emel" class="form-label">E-mel <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="emel" name="emel">
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label for="masa" class="form-label">Masa (Jam) <span class="text-danger">*</span></label>
            <input type="time" class="form-control" id="masa" name="masa">
        </div>
        <div class="mb-3">
            <label for="alasan" class="form-label">Alasan Permohonan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="alasan" name="alasan" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
    </form>

</div>
</body>
</html>