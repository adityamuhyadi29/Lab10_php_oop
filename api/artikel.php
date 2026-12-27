
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pastikan session aktif dan user sudah login.
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['user'])) {
        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);

        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    $judul = trim($input['judul'] ?? '');
    $isi = trim($input['isi'] ?? '');

    if ($judul === '' || $isi === '') {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Judul dan isi wajib diisi'
        ]);

        exit;
    }

    $stmt = $db->conn->prepare(
        'INSERT INTO artikel (judul, isi) VALUES (?, ?)'
    );

    $stmt->bind_param('ss', $judul, $isi);

    if ($stmt->execute()) {
        http_response_code(201);

        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan',
            'id' => $stmt->insert_id
        ]);

    } else {
        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Gagal menyimpan artikel'
        ]);
    }

    exit;
}
