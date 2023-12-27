<?php 
// Helper method to store uploaded file and return the path

function storeUploadedFile($file, $uploadDir)
{
    // Check if the file is empty
    if (empty($file) || !$file->isValid() || $file->hasMoved()) {
        return null; // or throw an exception, or handle it in another way
    }

    // Could be video or image
    $fileType = $file->getClientMimeType();
    $fileExtension = $file->getClientExtension();
    $fileName = $file->getRandomName();
    $fileSize = $file->getSize();

    // Check if file is an image
    if (strpos($fileType, 'image') !== false) {
        $uploadDir = $uploadDir . '/images';
    } else {
        $uploadDir = $uploadDir . '/videos';
    }

    // Check if file size is less than 2MB
    if ($fileSize > 2000000) {
        throw new Exception('File size is too large. Max file size is 2MB.');
    }

    // Check if file extension is allowed
    if (!in_array($fileExtension, ['jpg', 'jpeg', 'png', 'mp4'])) {
        throw new Exception('File type is not allowed. Allowed file types are jpg, jpeg, png, mp4.');
    }

    // Move file to upload directory
    $file->move($uploadDir, $fileName);

    // Return file path
    return $uploadDir . '/' . $fileName;
}
