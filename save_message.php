<?php
include 'db_conn.php';

session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: m_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $content = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $content === '') {
        echo "<script>alert('請完整填寫姓名、電子信箱與留言內容。'); history.back();</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('請輸入有效的電子信箱。'); history.back();</script>";
        exit;
    }

    $stmt = $conn_SQL->prepare("INSERT INTO message (name, email, content, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $name, $email, $content);

    if ($stmt->execute()) {
        echo "<script>
            alert('留言成功，謝謝您的回饋！');
            window.location.href='m_member_dashboard.php';
        </script>";
    } else {
        echo "<script>alert('留言失敗，請稍後再試。'); history.back();</script>";
    }

    $stmt->close();
    $conn_SQL->close();
} else {
    header("Location: m_member_dashboard.php");
    exit;
}
