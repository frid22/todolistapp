<?php
include 'database.php';

// Update status overdue
$today = date('Y-m-d');
$conn->query("UPDATE tasks SET status='overdue' WHERE due_date < '$today' AND status='pending'");

// Ambil data tugas, urut berdasarkan prioritas lalu tanggal
$result = $conn->query("
    SELECT * FROM tasks 
    ORDER BY FIELD(priority, 'Mendesak','Penting','Santai'), due_date ASC
");

$output = '';

while ($row = $result->fetch_assoc()) {
    // Pastikan priority tidak kosong
    $priority = !empty($row["priority"]) ? strtolower($row["priority"]) : 'Santai';

    // Badge status
    $statusBadge = '';
    switch ($row["status"]) {
        case "pending":
            $statusBadge = '<span class="badge bg-warning">Menunggu</span>';
            break;
        case "in progress":
            $statusBadge = '<span class="badge bg-primary">Sedang dikerjakan</span>';
            break;
        case "completed":
            $statusBadge = '<span class="badge bg-success">Selesai</span>';
            break;
        case "overdue":
            $statusBadge = '<span class="badge bg-danger">Terlambat</span>';
            break;
    }

    // Badge priority
    $priorityBadge = '';
    switch (strtolower($priority)) {
        case "mendesak":
            $priorityBadge = '<span class="badge bg-danger">Mendesak</span>';
            break;
        case "penting":
            $priorityBadge = '<span class="badge bg-warning text-dark">Penting</span>';
            break;
        case "santai":
        default:
            $priorityBadge = '<span class="badge bg-secondary">Santai</span>';
            break;
    }

    // Tombol aksi
    $progressButton = ($row["status"] == "pending") ? 
        '<button class="btn btn-info btn-sm progress-task" data-id="'.$row["id"].'">⏳ Mulai</button>' : '';

    $completeButton = ($row["status"] == "in progress") ? 
        '<button class="btn btn-success btn-sm complete-task" data-id="'.$row["id"].'">✅ Selesai</button>' : '';

    // Format tanggal untuk input type=date
    $due_date_formatted = date('Y-m-d', strtotime($row["due_date"]));

    // Item tampilan
    $output .= '
    <li class="list-group-item d-flex justify-content-between align-items-center">
        <div>
            <strong>'.$row["task"].'</strong> '.$priorityBadge.'<br>
            <small class="text-muted">Batas: '.$due_date_formatted.'</small> '.$statusBadge.'
        </div>
        <div>
            '.$progressButton.'
            '.$completeButton.'
            <button class="btn btn-warning btn-sm edit-task" 
                data-id="'.$row["id"].'" 
                data-task="'.$row["task"].'" 
                data-due="'.$due_date_formatted.'" 
                data-priority="'.$priority.'">✏️ Edit</button>
            <button class="btn btn-danger btn-sm delete-task" data-id="'.$row["id"].'">🗑 Hapus</button>
        </div>
    </li>';
}

echo $output;
?>
