<?php

if (isset($_GET['file'])) {
    $file = basename($_GET['file']);
    $file_path = "uploads/" . $file;

    if (file_exists($file_path)) {
        if (unlink($file_path)) {
            echo "✅ File <strong>'$file'</strong> has been deleted successfully.";
        } else {
            echo "❌ Failed to delete file <strong>'$file'</strong>.";
        }
    } else {
        echo "❌ File <strong>'$file'</strong> does not exist.";
    }
} else {
    echo "❌ No file specified.";
}

?>