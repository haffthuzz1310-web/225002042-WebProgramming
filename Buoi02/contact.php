<?php
// Bài 3.8 - Form liên hệ
// Sinh viên: Mai Hà Thu
// MSSV: 225002042
// Lớp: CNTTD2025B

$errors = [];
$success = "";

$name = "";
$email = "";
$subject = "";
$message = "";

// Hàm mã hóa dữ liệu khi hiển thị
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Đọc dữ liệu dạng chuỗi một cách an toàn
function getPostText($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Hàm đếm ký tự Unicode
function textLength($value) {
    preg_match_all('/./us', $value, $matches);
    return count($matches[0]);
}

// Xử lý khi người dùng gửi form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = getPostText("name");
    $email = getPostText("email");
    $subject = getPostText("subject");
    $message = getPostText("message");

    // 1. Kiểm tra họ tên
    if ($name === "") {
        $errors["name"] = "Vui lòng nhập họ tên!";
    } elseif (textLength($name) < 2 || textLength($name) > 100) {
        $errors["name"] = "Họ tên phải từ 2 đến 100 ký tự!";
    }

    // 2. Kiểm tra email
    if ($email === "") {
        $errors["email"] = "Vui lòng nhập email!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email không đúng định dạng!";
    }

    // 3. Kiểm tra chủ đề
    $subjects = [
        "hotro",
        "gopy",
        "khac",
        "taikhoan",
        "tracnghiem",
        "ketqua",
        "loicauhoi",
        "thanhtoan",
        "denghi"
    ];

    if (!in_array($subject, $subjects, true)) {
        $errors["subject"] = "Vui lòng chọn chủ đề hợp lệ!";
    }

    // 4. Kiểm tra nội dung
    if ($message === "") {
        $errors["message"] = "Vui lòng nhập nội dung!";
    } elseif (
        textLength($message) < 10 ||
        textLength($message) > 200
    ) {
        $errors["message"] =
            "Nội dung phải từ 10 đến 200 ký tự!";
    }

    // 5. Kiểm tra ảnh đại diện
    if (
        !isset($_FILES["avatar"]) ||
        !is_array($_FILES["avatar"]) ||
        !isset($_FILES["avatar"]["error"]) ||
        !is_int($_FILES["avatar"]["error"])
    ) {
        $errors["avatar"] = "Vui lòng chọn ảnh đại diện!";
    } elseif ($_FILES["avatar"]["error"] !== UPLOAD_ERR_OK) {

        if ($_FILES["avatar"]["error"] === UPLOAD_ERR_NO_FILE) {
            $errors["avatar"] = "Vui lòng chọn ảnh đại diện!";
        } else {
            $errors["avatar"] = "Có lỗi khi tải ảnh lên!";
        }

    } else {

        $file = $_FILES["avatar"];

        // Kiểm tra 1: Kích thước tối đa 2MB
        if ($file["size"] <= 0 || $file["size"] > 2 * 1024 * 1024) {
            $errors["avatar"] = "Ảnh phải nhỏ hơn hoặc bằng 2MB!";
        }

        // Kiểm tra 2: Phần mở rộng
        $extension = strtolower(
            pathinfo($file["name"], PATHINFO_EXTENSION)
        );

        $allowedExtensions = ["jpg", "jpeg", "png"];

        if (!in_array($extension, $allowedExtensions, true)) {
            $errors["avatar"] = "Chỉ chấp nhận JPG, JPEG hoặc PNG!";
        }

        // Kiểm tra 3: MIME type thực tế
        if (!is_uploaded_file($file["tmp_name"])) {
            $errors["avatar"] = "File upload không hợp lệ!";
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file["tmp_name"]);

            $allowedMime = [
                "image/jpeg",
                "image/png"
            ];

            if (!in_array($mime, $allowedMime, true)) {
                $errors["avatar"] = "File không phải ảnh hợp lệ!";
            }
        }
    }

    // Nếu không có lỗi
    if (empty($errors)) {
        $success = "Gửi liên hệ thành công!";

        // Demo chưa lưu thông tin vào cơ sở dữ liệu
        // và chưa lưu ảnh lên máy chủ.
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Form liên hệ - Bài 3.8</title>

    <style>
        * {
            box-sizing: border-box;
        }
        /* Bộ đếm ký tự nội dung */
#charCount {
    text-align: right;
    color: #64748b;
    font-size: 13px;
    margin-top: 6px;
}

/* Khung xem trước ảnh */
#imagePreviewBox {
    margin-top: 15px;
    padding: 15px;
    background: #f8fafc;
    border: 1px dashed #94a3b8;
    border-radius: 10px;
    text-align: center;
}

/* Ảnh xem trước */
#imagePreview {
    width: 160px;
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #ddd;
    display: block;
    margin: 0 auto 12px;
}

/* Nút xóa ảnh */
#removeImage {
    width: auto;
    margin-top: 5px;
    background: #dc2626;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

#removeImage:hover {
    background: #b91c1c;
}
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #0066cc;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            font-family: Arial, sans-serif;
        }

        textarea {
            height: 130px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: 2px solid #90c2ff;
        }

        .error {
            color: #d62828;
            font-size: 14px;
            margin-top: 6px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 17px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #666;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>LIÊN HỆ</h1>

    <p class="subtitle">
        Vui lòng nhập đầy đủ thông tin bên dưới.
    </p>

    <?php if ($success !== ""): ?>
        <div class="success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST"
          enctype="multipart/form-data"
          novalidate>

        <!-- Họ tên -->
        <label for="name">Họ tên *</label>

        <input type="text"
               id="name"
               name="name"
               value="<?= e($name) ?>"
               placeholder="Nhập họ tên">

        <?php if (isset($errors["name"])): ?>
            <div class="error">
                <?= e($errors["name"]) ?>
            </div>
        <?php endif; ?>

        <!-- Email -->
        <label for="email">Email *</label>

        <input type="text"
               id="email"
               name="email"
               value="<?= e($email) ?>"
               placeholder="Nhập email">

        <?php if (isset($errors["email"])): ?>
            <div class="error">
                <?= e($errors["email"]) ?>
            </div>
        <?php endif; ?>

        <!-- Chủ đề -->
        <label for="subject">Chủ đề *</label>

        <select id="subject" name="subject">

            <option value="">
                -- Chọn chủ đề --
            </option>

            <?php
            $subjectLabels = [
                "hotro" => "Hỗ trợ kỹ thuật",
                "gopy" => "Góp ý",
                "khac" => "Khác",
                "taikhoan" => "Vấn dề tài khoản",
                "tracnghiem" => "Hỗ trợ làm bài trắc nghiệm",
                "ketqua" => "Thắc mắc kết quả bài thi",
                "loicauhoi" => "Báo lỗi câu hỏi",
                "thanhtoan" => "Vấn đề thanh toán",
                "denghi" => "Đề xuất tính năng mới"
            ];

            foreach ($subjectLabels as $value => $label):
            ?>

                <option
    value="<?= e($value) ?>"
    <?= $subject === $value ? "selected" : "" ?>
>
    <?= e($label) ?>
</option>

            <?php endforeach; ?>

        </select>

        <?php if (isset($errors["subject"])): ?>
            <div class="error">
                <?= e($errors["subject"]) ?>
            </div>
        <?php endif; ?>

        <!-- Nội dung -->
        <label for="message">Nội dung *</label>

        <textarea
            id="message"
            name="message"
            maxlength="200"
            placeholder="Nhập nội dung liên hệ..."
        ><?= e($message) ?></textarea>

        <p id="charCount">0/200 ký tự</p>
        <?php if (isset($errors["message"])): ?>
            <div class="error">
                <?= e($errors["message"]) ?>
            </div>
        <?php endif; ?>

        <!-- Upload ảnh -->
        <label for="avatar">Ảnh đại diện *</label>

        <input type="file"
               id="avatar"
               name="avatar"
               accept=".jpg,.jpeg,.png">

        <?php if (isset($errors["avatar"])): ?>
            <div class="error">
                <?= e($errors["avatar"]) ?>
            </div>
        <?php endif; ?>

        <button type="submit">
            GỬI LIÊN HỆ
        </button>

    </form>

    <div class="footer">
        Sinh viên: Mai Hà Thu <br>
        MSSV: 225002042 <br>
        Lớp: CNTTD2025B <br>
        Bài thực hành 3.8
    </div>

</div>

</body>
</html>