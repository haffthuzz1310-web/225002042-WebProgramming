<?php
// =======================================
// BÀI 3.9 - FORM VALIDATION AN TOÀN
// Sinh viên: Mai Hà Thu
// MSSV: 225002042
// Lớp: CNTTD2025B
// =======================================

// 1. DANH SÁCH 5 SINH VIÊN
$sinhVien = [
    [
        "name" => "Nguyễn Minh Quân",
        "class" => "CNTT01",
        "A11" => 8,
        "A12" => 7,
        "A2" => 9
    ],
    [
        "name" => "Trần Ngọc Anh",
        "class" => "CNTT02",
        "A11" => 7,
        "A12" => 6,
        "A2" => 8
    ],
    [
        "name" => "Lê Hoàng Phúc",
        "class" => "CNTT01",
        "A11" => 5,
        "A12" => 6,
        "A2" => 5
    ],
    [
        "name" => "Phạm Thảo My",
        "class" => "CNTT03",
        "A11" => 9,
        "A12" => 8,
        "A2" => 9
    ],
    [
        "name" => "Đặng Quốc Bảo",
        "class" => "CNTT02",
        "A11" => 4,
        "A12" => 5,
        "A2" => 4
    ]
];

// 2. HÀM TÍNH ĐIỂM TỔNG KẾT
function tinhDiemTongKet($a11, $a12, $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}

// 3. HÀM PHÂN LOẠI
function phanLoai($diem) {
    if ($diem >= 8) {
        return "Giỏi";
    } elseif ($diem >= 6.5) {
        return "Khá";
    } elseif ($diem >= 5) {
        return "Trung bình";
    } else {
        return "Chưa đạt";
    }
}

// 4. HÀM CHỌN MÀU PHÂN LOẠI
function mauPhanLoai($loai) {
    switch ($loai) {
        case "Giỏi":
            return "gioi";
        case "Khá":
            return "kha";
        case "Trung bình":
            return "trungbinh";
        default:
            return "chuadat";
    }
}

// 5. MÃ HÓA DỮ LIỆU KHI HIỂN THỊ
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}

// 6. ĐỌC DỮ LIỆU POST
function getPostText($key) {
    $value = $_POST[$key] ?? "";

    return is_string($value) ? trim($value) : "";
}

// 7. ĐẾM KÝ TỰ TIẾNG VIỆT
function textLength($value) {
    $count = preg_match_all('/./us', $value);

    return $count === false ? 0 : $count;
}

// 8. KIỂM TRA ĐIỂM
function validateScore($value, $label) {

    if ($value === "") {
        return "Vui lòng nhập điểm $label!";
    }

    // Chỉ chấp nhận số nguyên hoặc số thập phân
    if (!preg_match('/^\d+(?:\.\d+)?$/D', $value)) {
        return "Điểm $label phải là số hợp lệ!";
    }

    if ((float)$value < 0 || (float)$value > 10) {
        return "Điểm $label phải nằm trong khoảng 0 đến 10!";
    }

    return "";
}

// 9. KHỞI TẠO DỮ LIỆU
$errors = [];
$ketQua = null;

$data = [
    "name" => "",
    "class" => "",
    "A11" => "",
    "A12" => "",
    "A2" => ""
];

// 10. XỬ LÝ FORM PHÍA SERVER
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data["name"] = getPostText("name");
    $data["class"] = getPostText("class");
    $data["A11"] = getPostText("A11");
    $data["A12"] = getPostText("A12");
    $data["A2"] = getPostText("A2");

    // Kiểm tra họ tên
if ($data["name"] === "") {

    $errors["name"] = "Vui lòng nhập họ tên!";

} elseif (
    textLength($data["name"]) < 2 ||
    textLength($data["name"]) > 100
) {

    $errors["name"] = "Họ tên phải từ 2 đến 100 ký tự!";

} elseif (!preg_match(
    '/^\p{Lu}\p{Ll}*(?:\s+\p{Lu}\p{Ll}*)+$/u',
    $data["name"]
)) {

    $errors["name"] =
        "Họ tên phải viết hoa chữ cái đầu mỗi từ!";

} elseif (!preg_match(
    '/[àáảãạăắằẳẵặâấầẩẫậèéẻẽẹêếềểễệìíỉĩịòóỏõọôốồổỗộơớờởỡợùúủũụưứừửữựỳýỷỹỵđ]/iu',
    $data["name"]
)) {

    $errors["name"] =
        "Vui lòng nhập họ tên có dấu tiếng Việt!";
}

    // Kiểm tra lớp
    if ($data["class"] === "") {

        $errors["class"] = "Vui lòng nhập lớp!";

    } elseif (
        !preg_match(
            '/^[\p{L}\p{N}_-]{2,30}$/u',
            $data["class"]
        )
    ) {

        $errors["class"] =
            "Lớp phải có từ 2 đến 30 ký tự, không chứa khoảng trắng!";
    }

    // Kiểm tra A11
    $errorA11 = validateScore($data["A11"], "A11");

    if ($errorA11 !== "") {
        $errors["A11"] = $errorA11;
    }

    // Kiểm tra A12
    $errorA12 = validateScore($data["A12"], "A12");

    if ($errorA12 !== "") {
        $errors["A12"] = $errorA12;
    }

    // Kiểm tra A2
    $errorA2 = validateScore($data["A2"], "A2");

    if ($errorA2 !== "") {
        $errors["A2"] = $errorA2;
    }

    // Tính điểm khi dữ liệu hợp lệ
    if (empty($errors)) {

        $dtk = tinhDiemTongKet(
            (float)$data["A11"],
            (float)$data["A12"],
            (float)$data["A2"]
        );

        $loai = phanLoai($dtk);

        $ketQua = [
            "name" => $data["name"],
            "class" => $data["class"],
            "diem" => $dtk,
            "loai" => $loai
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Bài 3.9 - Quản lý kết quả sinh viên</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
            background: #f0f5ff;
            color: #24324a;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        /* TIÊU ĐỀ */
        .header {
            text-align: center;
            background: linear-gradient(
                135deg,
                #2563eb,
                #1e40af
            );
            color: white;
            padding: 30px 20px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.2);
        }

        .header h1 {
            margin: 0 0 10px;
            font-size: 28px;
        }

        .header p {
            margin: 0;
            opacity: 0.9;
        }

        /* KHUNG NỘI DUNG */
        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        h2 {
            margin-top: 0;
            color: #1d4ed8;
            font-size: 22px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* BẢNG SINH VIÊN */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        th {
            background: #2563eb;
            color: white;
            padding: 14px 10px;
            font-size: 14px;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background: #f8faff;
        }

        tbody tr:hover {
            background: #eaf2ff;
        }

        .ten-sv {
            text-align: left;
            font-weight: bold;
            color: #334155;
        }

        .diem {
            font-weight: bold;
            color: #1d4ed8;
        }

        /* MÀU PHÂN LOẠI */
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .gioi {
            background: #dcfce7;
            color: #166534;
        }

        .kha {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .trungbinh {
            background: #fef3c7;
            color: #92400e;
        }

        .chuadat {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* FORM */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #dbeafe;
        }

        input.input-error {
            border-color: #dc2626;
            background: #fff7f7;
        }

        /* THÔNG BÁO LỖI TẠI TRƯỜNG */
        .field-error {
            display: block;
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
            font-weight: 500;
        }

        .btn {
            margin-top: 22px;
            background: #2563eb;
            border: none;
            color: white;
            padding: 13px 28px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        /* KẾT QUẢ */
        .result {
            margin-top: 25px;
            background: #eff6ff;
            border-left: 5px solid #2563eb;
            padding: 20px;
            border-radius: 8px;
        }

        .result h3 {
            margin-top: 0;
            color: #1d4ed8;
        }

        .result p {
            margin: 10px 0;
        }

        .footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            padding: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 650px) {
            body {
                padding: 12px;
            }

            .card {
                padding: 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- TIÊU ĐỀ -->
    <div class="header">

        <h1>QUẢN LÝ KẾT QUẢ SINH VIÊN</h1>

        <p>
            Bài 3.9 - Form Validation và xử lý dữ liệu an toàn
        </p>

    </div>

    <!-- DANH SÁCH SINH VIÊN -->
    <div class="card">

        <h2>Danh sách sinh viên</h2>

        <p class="subtitle">
            Thông tin điểm thành phần, điểm tổng kết
            và phân loại của 5 sinh viên.
        </p>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ và tên</th>
                        <th>Lớp</th>
                        <th>A11 (30%)</th>
                        <th>A12 (30%)</th>
                        <th>A2 (40%)</th>
                        <th>Điểm tổng kết</th>
                        <th>Phân loại</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($sinhVien as $index => $sv): ?>

                    <?php
                        $dtk = tinhDiemTongKet(
                            $sv["A11"],
                            $sv["A12"],
                            $sv["A2"]
                        );

                        $loai = phanLoai($dtk);
                        $mau = mauPhanLoai($loai);
                    ?>

                    <tr>

                        <td><?= $index + 1 ?></td>

                        <td class="ten-sv">
                            <?= e($sv["name"]) ?>
                        </td>

                        <td>
                            <?= e($sv["class"]) ?>
                        </td>

                        <td><?= e($sv["A11"]) ?></td>

                        <td><?= e($sv["A12"]) ?></td>

                        <td><?= e($sv["A2"]) ?></td>

                        <td class="diem">
                            <?= number_format($dtk, 2) ?>
                        </td>

                        <td>
                            <span class="badge <?= e($mau) ?>">
                                <?= e($loai) ?>
                            </span>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- FORM NHẬP THÔNG TIN -->
    <div class="card">

        <h2>Nhập thông tin sinh viên</h2>

        <p class="subtitle">
            Nhập thông tin để tính điểm tổng kết và phân loại.
            Các trường có dấu * là bắt buộc.
        </p>

        <form method="POST" novalidate>

            <div class="form-grid">

                <!-- HỌ TÊN -->
                <div class="form-group">

                    <label for="name">Họ và tên *</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= e($data["name"]) ?>"
                        placeholder="Ví dụ: Mai Hà Thu"
                        class="<?= isset($errors["name"]) ? "input-error" : "" ?>"
                        aria-invalid="<?= isset($errors["name"]) ? "true" : "false" ?>"
                    >

                    <?php if (isset($errors["name"])): ?>

                        <small class="field-error">
                            <?= e($errors["name"]) ?>
                        </small>

                    <?php endif; ?>

                </div>

                <!-- LỚP -->
                <div class="form-group">

                    <label for="class">Lớp *</label>

                    <input
                        type="text"
                        id="class"
                        name="class"
                        value="<?= e($data["class"]) ?>"
                        placeholder="Ví dụ: CNTTD2025B"
                        class="<?= isset($errors["class"]) ? "input-error" : "" ?>"
                        aria-invalid="<?= isset($errors["class"]) ? "true" : "false" ?>"
                    >

                    <?php if (isset($errors["class"])): ?>

                        <small class="field-error">
                            <?= e($errors["class"]) ?>
                        </small>

                    <?php endif; ?>

                </div>

                <!-- A11 -->
                <div class="form-group">

                    <label for="A11">Điểm A11 (30%) *</label>

                    <input
                        type="text"
                        inputmode="decimal"
                        id="A11"
                        name="A11"
                        value="<?= e($data["A11"]) ?>"
                        placeholder="Nhập điểm từ 0 đến 10"
                        class="<?= isset($errors["A11"]) ? "input-error" : "" ?>"
                        aria-invalid="<?= isset($errors["A11"]) ? "true" : "false" ?>"
                    >

                    <?php if (isset($errors["A11"])): ?>

                        <small class="field-error">
                            <?= e($errors["A11"]) ?>
                        </small>

                    <?php endif; ?>

                </div>

                <!-- A12 -->
                <div class="form-group">

                    <label for="A12">Điểm A12 (30%) *</label>

                    <input
                        type="text"
                        inputmode="decimal"
                        id="A12"
                        name="A12"
                        value="<?= e($data["A12"]) ?>"
                        placeholder="Nhập điểm từ 0 đến 10"
                        class="<?= isset($errors["A12"]) ? "input-error" : "" ?>"
                        aria-invalid="<?= isset($errors["A12"]) ? "true" : "false" ?>"
                    >

                    <?php if (isset($errors["A12"])): ?>

                        <small class="field-error">
                            <?= e($errors["A12"]) ?>
                        </small>

                    <?php endif; ?>

                </div>

                <!-- A2 -->
                <div class="form-group">

                    <label for="A2">Điểm A2 (40%) *</label>

                    <input
                        type="text"
                        inputmode="decimal"
                        id="A2"
                        name="A2"
                        value="<?= e($data["A2"]) ?>"
                        placeholder="Nhập điểm từ 0 đến 10"
                        class="<?= isset($errors["A2"]) ? "input-error" : "" ?>"
                        aria-invalid="<?= isset($errors["A2"]) ? "true" : "false" ?>"
                    >

                    <?php if (isset($errors["A2"])): ?>

                        <small class="field-error">
                            <?= e($errors["A2"]) ?>
                        </small>

                    <?php endif; ?>

                </div>

            </div>

            <button class="btn" type="submit">
                Tính kết quả
            </button>

        </form>

        <!-- HIỂN THỊ KẾT QUẢ -->
        <?php if ($ketQua !== null): ?>

            <div class="result">

                <h3>Kết quả sinh viên</h3>

                <p>
                    <strong>Họ tên:</strong>
                    <?= e($ketQua["name"]) ?>
                </p>

                <p>
                    <strong>Lớp:</strong>
                    <?= e($ketQua["class"]) ?>
                </p>

                <p>
                    <strong>Điểm tổng kết:</strong>

                    <span class="diem">
                        <?= number_format($ketQua["diem"], 2) ?>
                    </span>
                </p>

                <p>
                    <strong>Phân loại:</strong>

                    <span class="badge <?= e(mauPhanLoai($ketQua["loai"])) ?>">
                        <?= e($ketQua["loai"]) ?>
                    </span>
                </p>

                <p>
                    Dữ liệu đã được kiểm tra hợp lệ phía server.
                </p>

            </div>

        <?php endif; ?>

    </div>

    <!-- FOOTER -->
    <div class="footer">

        <p>
            Sinh viên: Mai Hà Thu
        </p>

        <p>
            MSSV: 225002042 | Lớp: CNTTD2025B
        </p>

        <p>
            Bài 3.9 - Lập trình Web
        </p>

    </div>

</div>

</body>
</html>