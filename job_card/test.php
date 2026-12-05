<?php
// Check if Imagick is installed and available
if (!extension_loaded('imagick')) {
    echo 'Imagick extension is not installed';
    exit;
}

try {
    // Path to the PDF file
    $pdfFile = 'Card.pdf';
    
    // Path to save the output image
    $outputImagePath = 'card_pics/converted_image.jpg';

    // Create Imagick object and read the first page of the PDF
    $imagick = new Imagick();
    $imagick->setResolution(300, 300); // Set resolution to improve quality
    $imagick->readImage($pdfFile . '[0]');  // Read the first page (index 0)

    // Convert PDF page to image (JPG or PNG)
    $imagick->setImageFormat('jpg');
    //$imagick->writeImage($outputImagePath);

    // Manual Crop Parameters (You can change these values)
    $cropWidth = 2200;   // Width of the crop area
    $cropHeight = 670;  // Height of the crop area
    $cropX = 150;       // X coordinate for the crop start
    $cropY = 1300;       // Y coordinate for the crop start

    // Apply the manual crop
    $imagick->cropImage($cropWidth, $cropHeight, $cropX, $cropY);

    // Optionally, resize after cropping (you can skip this step)
    // $imagick->resizeImage(800, 0, Imagick::FILTER_LANCZOS, 1);

    // Save the cropped image
    $croppedImagePath = 'card_pics/cropped_image.jpg';
    $imagick->writeImage($croppedImagePath);

    // Output success message
    echo "Image cropped and saved successfully: " . $croppedImagePath;

    // Clean up Imagick object
    $imagick->clear();
    $imagick->destroy();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

