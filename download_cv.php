<?php
include 'includes/config.php';

try {
    // Get the CV path from database
    $stmt = $pdo->query("SELECT cv_path FROM about LIMIT 1");
    $about = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($about && !empty($about['cv_path'])) {
        $filePath = $about['cv_path'];
        $fullPath = __DIR__ . '/' . $filePath;
        
        // Check if file exists
        if (file_exists($fullPath) && is_readable($fullPath)) {
            // Set headers for download
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="Malik_Khan_Resume.pdf"');
            header('Content-Length: ' . filesize($fullPath));
            header('Cache-Control: private, max-age=0, must-revalidate');
            header('Pragma: public');
            
            // Clear any previous output
            if (ob_get_level()) {
                ob_end_clean();
            }
            
            // Read and output file
            readfile($fullPath);
            exit;
        } else {
            http_response_code(404);
            echo "Resume file not found or not accessible.";
        }
    } else {
        http_response_code(404);
        echo "No resume file configured.";
    }
} catch (Exception $e) {
    http_response_code(500);
    echo "Error downloading resume: " . $e->getMessage();
}
?>