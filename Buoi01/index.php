<?php
// ================================
// 1. DANH SÁCH 5 SINH VIÊN
// ================================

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

// ================================
// 2. HÀM TÍNH ĐIỂM TỔNG KẾT
// ================================

function tinhDiemTongKet($a11, $a12, $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}

// ================================
// 3. HÀM PHÂN LOẠI
// ================================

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

// ================================
// 4. XỬ LÝ FORM
// ================================

$ketQua = null;
$loi = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");

    $a11 = $_POST["A11"] ?? "";
    $a12 = $_POST["A12"] ?? "";
    $a2 = $_POST["A2"] ?? "";

    // Kiểm tra dữ liệu
    if (
        $name == "" ||
        $class == "" ||
        !is_numeric($a11) ||
        !is_numeric($a12) ||
        !is_numeric($a2)
    ) {
        $loi = "Vui lòng nhập đầy đủ thông tin hợp lệ!";
    } elseif (
        $a11 < 0 || $a11 > 10 ||
        $a12 < 0 || $a12 > 10 ||
        $a2 < 0 || $a2 > 10
    ) {
        $loi = "Điểm phải nằm trong khoảng từ 0 đến 10!";
    } else {

        $dtk = tinhDiemTongKet($a11, $a12, $a2);
        $loai = phanLoai($dtk);

        $ketQua = [
            "name" => $name,
            "class" => $class,
            "diem" => $dtk,
            "loai" => $loai
        ];
    }
}

// Hàm chọn màu theo phân loại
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

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý kết quả sinh viên</title>

    <style>
        /* GIAO DIỆN CHUNG */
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
            background: linear-gradient(135deg, #2563eb, #1e40af);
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

        .error {
            margin-top: 20px;
            background: #fee2e2;
            color: #b91c1c;
            padding: 15px;
            border-radius: 8px;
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
        <p>Bài tập PHP cơ bản - Tính điểm và phân loại học lực</p>
    </div>

    <!-- YÊU CẦU 1 -->
    <div class="card">

        <h2>📋 Danh sách sinh viên</h2>
        <p class="subtitle">
            Thông tin điểm thành phần, điểm tổng kết và phân loại của 5 sinh viên.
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
                            <?= htmlspecialchars($sv["name"]) ?>
                        </td>

                        <td><?= htmlspecialchars($sv["class"]) ?></td>

                        <td><?= $sv["A11"] ?></td>
                        <td><?= $sv["A12"] ?></td>
                        <td><?= $sv["A2"] ?></td>

                        <td class="diem">
                            <?= number_format($dtk, 2) ?>
                        </td>

                        <td>
                            <span class="badge <?= $mau ?>">
                                <?= $loai ?>
                            </span>
                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>
            </table>

        </div>
    </div>

    <!-- YÊU CẦU 2 -->
    <div class="card">

        <h2>📝 Nhập thông tin sinh viên</h2>

        <p class="subtitle">
            Nhập các thông tin bên dưới để tính điểm tổng kết và phân loại.
        </p>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>Họ và tên</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Ví dụ: Nguyễn Văn Nam"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Lớp</label>
                    <input
                        type="text"
                        name="class"
                        placeholder="Ví dụ: CNTT01"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Điểm A11 (30%)</label>
                    <input
                        type="number"
                        name="A11"
                        min="0"
                        max="10"
                        step="any"
                        placeholder="Nhập điểm từ 0 đến 10"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Điểm A12 (30%)</label>
                    <input
                        type="number"
                        name="A12"
                        min="0"
                        max="10"
                        step="any"
                        placeholder="Nhập điểm từ 0 đến 10"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Điểm A2 (40%)</label>
                    <input
                        type="number"
                        name="A2"
                        min="0"
                        max="10"
                        step="any"
                        placeholder="Nhập điểm từ 0 đến 10"
                        required
                    >
                </div>

            </div>

            <button class="btn" type="submit">
                Tính kết quả
            </button>

        </form>

        <!-- HIỂN THỊ LỖI -->
        <?php if ($loi != ""): ?>

            <div class="error">
                <?= htmlspecialchars($loi) ?>
            </div>

        <?php endif; ?>

        <!-- HIỂN THỊ KẾT QUẢ -->
        <?php if ($ketQua != null): ?>

            <div class="result">

                <h3>🎓 Kết quả sinh viên</h3>

                <p>
                    <strong>Họ tên:</strong>
                    <?= htmlspecialchars($ketQua["name"]) ?>
                </p>

                <p>
                    <strong>Lớp:</strong>
                    <?= htmlspecialchars($ketQua["class"]) ?>
                </p>

                <p>
                    <strong>Điểm tổng kết:</strong>
                    <span class="diem">
                        <?= number_format($ketQua["diem"], 2) ?>
                    </span>
                </p>

                <p>
                    <strong>Phân loại:</strong>

                    <span class="badge <?= mauPhanLoai($ketQua["loai"]) ?>">
                        <?= $ketQua["loai"] ?>
                    </span>
                </p>

            </div>

        <?php endif; ?>

    </div>

    <div class="footer">
        Bài tập lập trình Web - PHP cơ bản
    </div>

</div>

</body>
</html>