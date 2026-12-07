<?php
include('connect.php');
/** @var mysqli $conn */

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// The same file displays the form and handles its AJAX update request.
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['ajax'] ?? '') === 'update_product') {
    header('Content-Type: application/json; charset=utf-8');

    $prod_id = trim((string)($_GET['prod_id'] ?? ''));
    $cate_id = trim((string)($_GET['cate_id'] ?? ''));
    $pro_name = trim((string)($_GET['pro_name'] ?? ''));
    $qty = filter_var($_GET['qty'] ?? null, FILTER_VALIDATE_INT);
    $bprice = filter_var($_GET['bprice'] ?? null, FILTER_VALIDATE_FLOAT);
    $sprice = filter_var($_GET['sprice'] ?? null, FILTER_VALIDATE_FLOAT);
    $remard = trim((string)($_GET['remard'] ?? ''));

    if ($prod_id === '' || $cate_id === '' || $pro_name === '' || $qty === false || $qty === null || $qty < 0 || $bprice === false || $bprice === null || $bprice < 0 || $sprice === false || $sprice === null || $sprice < 0) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'ກະລຸນາກວດຂໍ້ມູນໃຫ້ຄົບຖ້ວນ'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = $conn->prepare('UPDATE products SET cate_id = ?, pro_name = ?, qty = ?, bprice = ?, sprice = ?, remard = ? WHERE prod_id = ?');
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'ກຽມຄຳສັ່ງ SQL ບໍ່ສຳເລັດ'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt->bind_param('ssiddss', $cate_id, $pro_name, $qty, $bprice, $sprice, $remard, $prod_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'ແກ້ໄຂສິນຄ້າສຳເລັດ'], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'ແກ້ໄຂບໍ່ສຳເລັດ'], JSON_UNESCAPED_UNICODE);
    }
    $stmt->close();
    exit;
}

$prod_id = trim((string)($_GET['prod_id'] ?? ''));
if ($prod_id === '') {
    http_response_code(400);
    exit('ບໍ່ພົບລະຫັດສິນຄ້າ');
}

$stmt = $conn->prepare('SELECT prod_id, cate_id, pro_name, qty, bprice, sprice, remard FROM products WHERE prod_id = ?');
$stmt->bind_param('s', $prod_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    http_response_code(404);
    exit('ບໍ່ພົບຂໍ້ມູນສິນຄ້າ');
}

$categories = $conn->query('SELECT cate_id, cate_name FROM categories ORDER BY cate_name');
if (!$categories) {
    http_response_code(500);
    exit('ບໍ່ສາມາດດຶງຂໍ້ມູນປະເພດສິນຄ້າໄດ້');
}
?>
<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>ແກ້ໄຂສິນຄ້າ</title>
    <style>
        body { background-color: darkcyan; font-family: 'Noto Sans Lao', sans-serif; }
        .card { border: 0; }
    </style>
</head>
<body>
<div class="container-fluid mt-4 mt-md-5 px-3">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card shadow">
                <div class="card-header text-center bg-info">
                    <h1 class="h4 mb-0">ຟອມແກ້ໄຂຂໍ້ມູນສິນຄ້າ</h1>
                </div>
                <div class="card-body">
                    <form id="updateProductForm">
                        <input type="hidden" name="ajax" value="update_product">
                        <input type="hidden" name="prod_id" value="<?= h($product['prod_id']) ?>">

                        <div class="mb-3">
                            <label for="prod_id_display" class="form-label">ລະຫັດສິນຄ້າ</label>
                            <input type="text" id="prod_id_display" class="form-control" value="<?= h($product['prod_id']) ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="cate_id" class="form-label">ປະເພດສິນຄ້າ</label>
                            <select name="cate_id" id="cate_id" class="form-select" required>
                                <option value="">-- ເລືອກປະເພດ --</option>
                                <?php while ($category = $categories->fetch_assoc()): ?>
                                    <option value="<?= h($category['cate_id']) ?>" <?= (string)$category['cate_id'] === (string)$product['cate_id'] ? 'selected' : '' ?>><?= h($category['cate_name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="pro_name" class="form-label">ຊື່ສິນຄ້າ</label>
                            <input type="text" name="pro_name" id="pro_name" class="form-control" maxlength="255" value="<?= h($product['pro_name']) ?>" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-4">
                                <label for="qty" class="form-label">ຈຳນວນ</label>
                                <input type="text" name="qty" id="qty" class="form-control" min="0" step="1" value="<?= h($product['qty']) ?>" required>
                            </div>
                            <div class="col-6 col-sm-4">
                                <label for="bprice" class="form-label">ລາຄາຊື້</label>
                                <input type="number" name="bprice" id="bprice" class="form-control" min="0" step="0.01" value="<?= h($product['bprice']) ?>" required>
                            </div>
                            <div class="col-6 col-sm-4">
                                <label for="sprice" class="form-label">ລາຄາຂາຍ</label>
                                <input type="number" name="sprice" id="sprice" class="form-control" min="0" step="0.01" value="<?= h($product['sprice']) ?>" required>
                            </div>
                        </div>
                        <div class="mt-3 mb-4">
                            <label for="remard" class="form-label">ໝາຍເຫດ</label>
                            <textarea name="remard" id="remard" class="form-control" rows="3" maxlength="1000"><?= h($product['remard'] ?? '') ?></textarea>
                        </div>
                        <div class="d-flex gap-2 justify-content-between">
                            <a href="select_products.php" class="btn btn-outline-primary" role="button" aria-label="ກັບຄືນ"><i class="fas fa-arrow-left"></i></a>
                            <button type="submit" class="btn btn-outline-info" id="send"><i class="fas fa-edit me-1"></i>ແກ້ໄຂ</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer"><div class="show" aria-live="polite"></div></div>
            </div>
        </div>
    </div>
</div>
<script>
$(function () {
    $('#updateProductForm').on('submit', function (event) {
        event.preventDefault();
        const form = this;
        if (!form.reportValidity()) return;

        const $button = $('#send').prop('disabled', true);
        $.ajax({
            url: 'update_products.php?prod_id=' + encodeURIComponent($('input[name="prod_id"]').val()),
            method: 'GET',
            data: $(form).serialize(),
            dataType: 'json'
        }).done(function (result) {
            $('.show').text(result.message || 'ສຳເລັດ');
            Swal.fire({ icon: 'success', text: result.message || 'ແກ້ໄຂສຳເລັດ' }).then(function () {
                window.location.href = 'select_products.php';
            });
        }).fail(function (xhr) {
            const result = xhr.responseJSON || {};
            const message = result.message || 'ແກ້ໄຂບໍ່ສຳເລັດ';
            $('.show').text(message);
            Swal.fire({ icon: 'error', text: message });
        }).always(function () {
            $button.prop('disabled', false);
        });
    });
});
</script>
</body>
</html>

