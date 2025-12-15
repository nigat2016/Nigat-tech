<?php
require_once 'config.php';

class DocumentUploader {
    private $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
    private $maxSize = 5 * 1024 * 1024; // 5MB
    private $uploadPath = 'assets/images/uploads/documents/';
    
    public function __construct() {
        // Create upload directory if it doesn't exist
        if (!file_exists($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }
    
    public function uploadDocuments($files, $orderId) {
        $uploadedFiles = [];
        
        foreach ($files['name'] as $key => $name) {
            if ($files['error'][$key] === UPLOAD_ERR_OK) {
                $tmpName = $files['tmp_name'][$key];
                $fileSize = $files['size'][$key];
                $fileType = $files['type'][$key];
                
                // Validate file
                if ($this->validateFile($tmpName, $fileType, $fileSize)) {
                    // Generate unique filename
                    $extension = pathinfo($name, PATHINFO_EXTENSION);
                    $newFilename = 'doc_' . $orderId . '_' . time() . '_' . uniqid() . '.' . $extension;
                    $destination = $this->uploadPath . $newFilename;
                    
                    if (move_uploaded_file($tmpName, $destination)) {
                        $uploadedFiles[] = [
                            'original_name' => $name,
                            'saved_name' => $newFilename,
                            'path' => $destination,
                            'type' => $this->getDocumentType($key),
                            'size' => $fileSize
                        ];
                        
                        // Save to database
                        $this->saveToDatabase($orderId, $newFilename, $name, $this->getDocumentType($key), $fileSize);
                    }
                }
            }
        }
        
        return $uploadedFiles;
    }
    
    private function validateFile($tmpName, $fileType, $fileSize) {
        // Check file type
        if (!in_array($fileType, $this->allowedTypes)) {
            return false;
        }
        
        // Check file size
        if ($fileSize > $this->maxSize) {
            return false;
        }
        
        // Additional security check
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmpName);
        finfo_close($finfo);
        
        return in_array($mime, $this->allowedTypes);
    }
    
    private function getDocumentType($key) {
        $types = [
            'national_id' => 'national_id',
            'birth_certificate' => 'birth_certificate',
            'other_document' => 'other'
        ];
        
        return $types[$key] ?? 'other';
    }
    
    private function saveToDatabase($orderId, $filename, $originalName, $type, $size) {
        $conn = getDB();
        $sql = "INSERT INTO order_documents (order_id, document_type, file_path, file_name, file_size) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssi", $orderId, $type, $filename, $originalName, $size);
        $stmt->execute();
        $stmt->close();
        $conn->close();
    }
}

// Helper function to handle uploads
function handleDocumentUpload($files, $orderId) {
    $uploader = new DocumentUploader();
    return $uploader->uploadDocuments($files, $orderId);
}
?>