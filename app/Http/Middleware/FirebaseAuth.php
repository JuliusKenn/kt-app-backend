<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;

class FirebaseAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Allow OPTIONS requests (CORS preflight) to pass through without authentication
        if ($request->getMethod() === 'OPTIONS') {
            return response('', 200)
                ->header('Access-Control-Allow-Origin', 'http://localhost:4200')
                ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS, PATCH')
                ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept')
                ->header('Access-Control-Allow-Credentials', 'true')
                ->header('Access-Control-Max-Age', '3600');
        }

        $token = $request->bearerToken() ?? $request->header('Authorization');

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: No token provided'
            ], 401)
                ->header('Access-Control-Allow-Origin', 'http://localhost:4200')
                ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS, PATCH')
                ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept')
                ->header('Access-Control-Allow-Credentials', 'true');
        }

        // Remove 'Bearer ' prefix if present
        $token = str_replace('Bearer ', '', $token);

        try {
            $verifiedToken = $this->verifyFirebaseToken($token);
            
            // Get claims from the verified token
            $claims = $verifiedToken->claims();

            // Check for super_admin role in custom claims
            $role = $claims->get('role') ?? null;

            if ($role !== 'super_admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden: Super Admin access required'
                ], 403)
                    ->header('Access-Control-Allow-Origin', 'http://localhost:4200')
                    ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS, PATCH')
                    ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept')
                    ->header('Access-Control-Allow-Credentials', 'true');
            }

            // Attach user info to request for potential use
            $request->merge([
                'firebase_uid' => $claims->get('sub'),
                'firebase_email' => $claims->get('email'),
                'firebase_role' => $role,
            ]);

            $response = $next($request);
            
            // Add CORS headers to response
            return $response
                ->header('Access-Control-Allow-Origin', 'http://localhost:4200')
                ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS, PATCH')
                ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept')
                ->header('Access-Control-Allow-Credentials', 'true');
        } catch (\Exception $e) {
            Log::error('Firebase authentication error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Invalid token'
            ], 401)
                ->header('Access-Control-Allow-Origin', 'http://localhost:4200')
                ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS, PATCH')
                ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept')
                ->header('Access-Control-Allow-Credentials', 'true');
        }
    }

    private function verifyFirebaseToken(string $token)
    {
        $credentialsPath = config('firebase.credentials_path');
        
        // Resolve path - if it's relative, make it absolute
        if ($credentialsPath && !str_starts_with($credentialsPath, '/')) {
            // It's a relative path, resolve it relative to storage/app
            if (str_starts_with($credentialsPath, 'storage/')) {
                $credentialsPath = base_path($credentialsPath);
            } else {
                $credentialsPath = storage_path('app/' . $credentialsPath);
            }
        }

        if (!$credentialsPath) {
            Log::error('Firebase credentials path not configured');
            throw new \Exception('Firebase credentials path not configured');
        }
        
        if (!file_exists($credentialsPath)) {
            $expectedPath = storage_path('app/firebase-credentials.json');
            Log::error('Firebase credentials file not found at: ' . $credentialsPath);
            throw new \Exception('Firebase credentials file not found. Please download it from Firebase Console → Project Settings → Service Accounts and place it at: ' . $expectedPath);
        }

        try {
            // Use Firebase Admin SDK to verify token
            $factory = (new Factory)->withServiceAccount($credentialsPath);
            $auth = $factory->createAuth();
            $verifiedToken = $auth->verifyIdToken($token);
            
            $claims = $verifiedToken->claims();
            
            // Return the verified token directly - it has a claims() method
            return $verifiedToken;
        } catch (\Exception $e) {
            throw new \Exception('Token verification failed: ' . $e->getMessage());
        }
    }
}

