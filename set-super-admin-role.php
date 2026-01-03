<?php

require __DIR__.'/vendor/autoload.php';

use Kreait\Firebase\Factory;

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "  Setting Super Admin Role\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$email = $argv[1] ?? null;

if (!$email) {
    echo "❌ Error: Please provide an email address as an argument.\n";
    echo "Usage: php set-super-admin-role.php <email>\n";
    echo "Example: php set-super-admin-role.php admin@kintree.com\n";
    exit(1);
}

try {
    $credentialsPath = config('firebase.credentials_path');
    
    // Resolve path if relative
    if ($credentialsPath && !str_starts_with($credentialsPath, '/')) {
        if (str_starts_with($credentialsPath, 'storage/')) {
            $credentialsPath = __DIR__ . '/' . $credentialsPath;
        } else {
            $credentialsPath = __DIR__ . '/storage/app/' . $credentialsPath;
        }
    }
    
    if (!file_exists($credentialsPath)) {
        echo "❌ Error: Firebase credentials file not found!\n";
        echo "Expected location: " . $credentialsPath . "\n\n";
        echo "To fix this:\n";
        echo "1. Go to Firebase Console → Project Settings → Service Accounts\n";
        echo "2. Click 'Generate new private key'\n";
        echo "3. Save as: backend/storage/app/firebase-credentials.json\n\n";
        exit(1);
    }

    $factory = (new Factory)->withServiceAccount($credentialsPath);
    $auth = $factory->createAuth();

    try {
        $user = $auth->getUserByEmail($email);
        $uid = $user->uid;
        echo "✅ Found user: {$email} (UID: {$uid})\n";
    } catch (\Kreait\Firebase\Auth\Exception\UserNotFound $e) {
        echo "❌ Error: User with email '{$email}' not found in Firebase.\n";
        echo "Please create the user in the Firebase Console first.\n";
        exit(1);
    }

    echo "Setting super_admin role for {$email}...\n";
    $auth->setCustomUserClaims($uid, ['role' => 'super_admin']);
    
    echo "✅ Super Admin role set successfully for {$email}!\n\n";
    echo "⚠️  IMPORTANT: The user must log out and log in again for the super_admin role to take effect.\n\n";

} catch (\Kreait\Firebase\Exception\Auth\AuthError $e) {
    echo '❌ Error: ' . $e->getMessage() . "\n";
    echo 'Error Type: ' . get_class($e) . "\n";
    echo 'This often means the Firebase Identity Toolkit API is not enabled.' . "\n";
    echo 'Please enable it here: https://console.cloud.google.com/apis/library/identitytoolkit.googleapis.com' . "\n";
    exit(1);
} catch (\Exception $e) {
    echo '❌ Error: ' . $e->getMessage() . "\n";
    exit(1);
}

function config($key, $default = null) {
    $config = [
        'firebase.credentials_path' => $_ENV['FIREBASE_CREDENTIALS_PATH'] ?? 'storage/app/firebase-credentials.json',
    ];
    return $config[$key] ?? $default;
}

