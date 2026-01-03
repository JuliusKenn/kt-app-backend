# How to Get Firebase Credentials File

## Step-by-Step Instructions

### 1. Go to Firebase Console

1. Open [Firebase Console](https://console.firebase.google.com/)
2. **Sign in** with your Google account
3. Select your project: **kintreeapp-51bb0**

### 2. Navigate to Service Accounts

1. Click the **gear icon** (⚙️) next to "Project Overview"
2. Select **Project Settings**
3. Click on the **Service Accounts** tab

### 3. Generate Private Key

1. Scroll down to the **"Generate new private key"** button
2. Click the button
3. A dialog will appear warning about keeping the key secure
4. Click **"Generate key"**
5. A JSON file will be downloaded automatically

### 4. Save the File

1. The file will be named something like: `kintreeapp-51bb0-xxxxx.json`
2. **Rename it** to: `firebase-credentials.json`
3. **Move it** to:
   ```
   /Applications/XAMPP/xamppfiles/htdocs/KT-App/backend/storage/app/firebase-credentials.json
   ```

### 5. Verify File Location

Run this command to verify:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/KT-App/backend
ls -la storage/app/firebase-credentials.json
```

You should see the file listed.

### 6. Set Proper Permissions (Optional but Recommended)

```bash
chmod 644 storage/app/firebase-credentials.json
```

### 7. Run the Seeder

Once the file is in place:

```bash
php artisan db:seed --class=CreateSuperAdminSeeder
```

## File Structure

The credentials file should look like this:

```json
{
  "type": "service_account",
  "project_id": "kintreeapp-51bb0",
  "private_key_id": "...",
  "private_key": "-----BEGIN PRIVATE KEY-----\n...\n-----END PRIVATE KEY-----\n",
  "client_email": "...",
  "client_id": "...",
  "auth_uri": "https://accounts.google.com/o/oauth2/auth",
  "token_uri": "https://oauth2.googleapis.com/token",
  "auth_provider_x509_cert_url": "https://www.googleapis.com/oauth2/v1/certs",
  "client_x509_cert_url": "..."
}
```

## Security Warning

⚠️ **IMPORTANT**: 
- **NEVER** commit this file to Git
- **NEVER** share this file publicly
- This file gives **full admin access** to your Firebase project
- Keep it secure and private

The file is already in `.gitignore`, so it won't be committed accidentally.

## Troubleshooting

### "File not found" error

**Check:**
1. File name is exactly: `firebase-credentials.json` (not `.json.json`)
2. File is in: `backend/storage/app/` directory
3. File permissions allow reading

### "Permission denied" error

**Fix:**
```bash
chmod 644 backend/storage/app/firebase-credentials.json
```

### "Invalid credentials" error

**Check:**
1. File is not corrupted
2. File is from the correct Firebase project
3. File hasn't been modified

## Quick Verification

After placing the file, verify it works:

```bash
cd backend
php artisan tinker
```

Then in tinker:
```php
$factory = \Kreait\Firebase\Factory::withServiceAccount(config('firebase.credentials_path'));
$auth = $factory->createAuth();
echo "Firebase initialized successfully!";
```

If you see "Firebase initialized successfully!", the credentials are working!

