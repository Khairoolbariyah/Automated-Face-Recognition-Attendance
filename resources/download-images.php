<?php
$label = isset($_GET['label']) ? basename($_GET['label']) : '';
if (!$label) {
    die("❌ Error: Label is missing.");
}

$baseDir = __DIR__ . "/labels";
$dirPath = "$baseDir/$label";

// Debug output (optional)
// echo "Label: $label<br>BaseDir: $baseDir<br>DirPath: $dirPath<br>";

if (!is_dir($dirPath)) {
    die("❌ Error: Label folder not found at: $dirPath");
}

$images = glob($dirPath . '/*.png');
if (!$images || count($images) === 0) {
    die("❌ Error: No PNG files found in the label folder.");
}

$zipName = $label . '-images.zip';
$zipPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $zipName;

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("❌ Error: Could not create ZIP archive.");
}

foreach ($images as $imageFile) {
    $zip->addFile($imageFile, basename($imageFile)); // Add just the filename
}

$zip->close();

// Set headers and send the ZIP file
header('Content-Type: application/zip');
header("Content-Disposition: attachment; filename=\"$zipName\"");
header('Content-Length: ' . filesize($zipPath));
readfile($zipPath);

// Clean up the temp file
unlink($zipPath);
exit;
?>
