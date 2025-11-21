<?php
//$filePath = '2025_DRAFT_NPC_Permitting_Report.pdf'; // Path to your PDF file
$filePath = 'permiting_draft_placeholder.pdf'; // Path to your PDF file

if (file_exists($filePath)) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
} else {
    echo "File not found.";
}
?>