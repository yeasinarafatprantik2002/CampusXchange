<?php

require_once __DIR__ . '/../../lib/http.php';
require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/SellerModel.php';

function cleanup_listing_uploads(array $photoPaths): void
{
    $projectRoot = dirname(__DIR__, 2);
    foreach ($photoPaths as $photoPath) {
        $fullPath = $projectRoot . '/' . $photoPath;
        if (is_file($fullPath) && !unlink($fullPath)) {
            error_log('Could not remove failed listing upload: ' . basename($fullPath));
        }
    }
}

function is_valid_listing_image(string $path): bool
{
    set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
        throw new ErrorException($message, 0, $severity, $file, $line);
    });
    try {
        return getimagesize($path) !== false;
    } catch (ErrorException $exception) {
        return false;
    } finally {
        restore_error_handler();
    }
}

$user = require_role('seller');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_action_result(405, 'Submit a listing action to continue.', 'sellers/view/manage-listings.php');
    exit;
}

$action = post_string('action');
try {
    $model = new SellerModel();
} catch (PDOException $exception) {
    error_log('Seller listing database connection failed: ' . $exception->getCode());
    render_action_result(503, 'Listings are temporarily unavailable.', 'sellers/view/manage-listings.php');
    exit;
}

if ($action === 'remove') {
    $listingId = filter_var(post_string('listing_id'), FILTER_VALIDATE_INT);
    try {
        $removed = $listingId && $model->removeListing((int) $user['id'], (int) $listingId);
    } catch (PDOException $exception) {
        error_log('Seller listing removal failed: ' . $exception->getCode());
        render_action_result(503, 'The listing could not be removed right now.', 'sellers/view/manage-listings.php');
        exit;
    }
    if (!$removed) {
        render_action_result(404, 'The listing could not be removed.', 'sellers/view/manage-listings.php');
        exit;
    }
    header('Location: ' . app_url('sellers/view/manage-listings.php?notice=removed'));
    exit;
}

if ($action !== 'create') {
    render_action_result(400, 'Unknown listing action.', 'sellers/view/manage-listings.php');
    exit;
}

$title = post_string('title');
$category = post_string('category');
$condition = post_string('condition');
$price = post_string('price');
$description = post_string('description');
$pickupLocation = post_string('pickup_location');
$allowedCategories = array(
    'Laptops & Computers',
    'Calculators & Math',
    'Tablets & E-Readers',
    'Audio & Accessories',
    'Campus Transit',
    'Engineering & Lab Gear',
);
$allowedConditions = array(
    'Factory Sealed / Calibrated',
    'Field Tested',
    'Refurbished Core',
    'Surplus Salvage',
);

$errors = array();
$fieldErrors = array();
if (strlen($title) < 3 || strlen($title) > 120) {
    $errors[] = 'Title must be between 3 and 120 characters.';
    $fieldErrors['title'] = end($errors);
}
if (!in_array($category, $allowedCategories, true)) {
    $errors[] = 'Select a valid product category.';
    $fieldErrors['category'] = end($errors);
}
if (!in_array($condition, $allowedConditions, true)) {
    $errors[] = 'Select a valid product condition.';
    $fieldErrors['condition'] = end($errors);
}
if (!is_numeric($price) || (float) $price <= 0 || (float) $price > 10000000) {
    $errors[] = 'Enter a price greater than zero and no more than 10,000,000.';
    $fieldErrors['price'] = end($errors);
}
if (strlen($description) < 10 || strlen($description) > 5000) {
    $errors[] = 'Description must be between 10 and 5,000 characters.';
    $fieldErrors['description'] = end($errors);
}
if (strlen($pickupLocation) < 3 || strlen($pickupLocation) > 120) {
    $errors[] = 'Pickup location must be between 3 and 120 characters.';
    $fieldErrors['pickup_location'] = end($errors);
}

$photoPaths = array();
$files = $_FILES['photos'] ?? null;
if (is_array($files) && isset($files['name']) && is_array($files['name'])) {
    $fileCount = count($files['name']);
    if ($fileCount > 5) {
        $errors[] = 'Upload no more than five photos.';
        $fieldErrors['photos'] = end($errors);
    } else {
        $mimeTypes = array(
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        );
        $uploadDirectory = dirname(__DIR__, 2) . '/uploads';
        foreach ($files['name'] as $index => $originalName) {
            $uploadError = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;
            if ($uploadError === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($uploadError !== UPLOAD_ERR_OK || ($files['size'][$index] ?? 0) > 5 * 1024 * 1024) {
                $errors[] = 'Each photo must upload successfully and be no larger than 5 MB.';
                $fieldErrors['photos'] = end($errors);
                break;
            }

            $temporaryPath = $files['tmp_name'][$index] ?? '';
            if (!is_uploaded_file($temporaryPath)) {
                $errors[] = 'An uploaded photo could not be verified.';
                $fieldErrors['photos'] = end($errors);
                break;
            }
            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $fileInfo->file($temporaryPath);
            if (!isset($mimeTypes[$mimeType]) || !is_valid_listing_image($temporaryPath)) {
                $errors[] = 'Photos must be valid JPEG, PNG, or WebP images.';
                $fieldErrors['photos'] = end($errors);
                break;
            }
            $filename = bin2hex(random_bytes(16)) . '.' . $mimeTypes[$mimeType];
            $destination = $uploadDirectory . '/' . $filename;
            if (!move_uploaded_file($temporaryPath, $destination)) {
                $errors[] = 'A photo could not be saved. Please try again.';
                $fieldErrors['photos'] = end($errors);
                break;
            }
            $photoPaths[] = 'uploads/' . $filename;
        }
    }
}

if ($errors) {
    cleanup_listing_uploads($photoPaths);
    redirect_with_form_state(
        'listing-create',
        $fieldErrors,
        array(
            'title' => $title,
            'category' => $category,
            'condition' => $condition,
            'price' => $price,
            'description' => $description,
            'pickup_location' => $pickupLocation,
        ),
        'sellers/view/create-listing.php'
    );
}

try {
    $model->createListing((int) $user['id'], array(
        'title' => $title,
        'category' => $category,
        'condition' => $condition,
        'price' => (float) $price,
        'description' => $description,
        'pickup_location' => $pickupLocation,
    ), $photoPaths);
} catch (Throwable $exception) {
    cleanup_listing_uploads($photoPaths);
    if (!$exception instanceof PDOException) {
        throw $exception;
    }
    error_log('Listing creation database error: ' . $exception->getCode());
    redirect_with_form_state(
        'listing-create',
        array(),
        array(
            'title' => $title,
            'category' => $category,
            'condition' => $condition,
            'price' => $price,
            'description' => $description,
            'pickup_location' => $pickupLocation,
        ),
        'sellers/view/create-listing.php',
        'Listing could not be saved right now. Please try again.'
    );
}

header('Location: ' . app_url('sellers/view/manage-listings.php?notice=created'));
exit;
