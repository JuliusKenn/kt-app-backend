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
        $token = $request->bearerToken() ?? $request->header('Authorization');

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: No token provided'
            ], 401);
        }

        // Remove 'Bearer ' prefix if present
        $token = str_replace('Bearer ', '', $token);

        try {
            $decodedToken = $this->verifyFirebaseToken($token);

            // Check for super_admin role in custom claims
            $role = $decodedToken->claims->get('role') ?? null;

            if ($role !== 'super_admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden: Super Admin access required'
                ], 403);
            }

            // Attach user info to request for potential use
            $request->merge([
                'firebase_uid' => $decodedToken->claims->get('sub'),
                'firebase_email' => $decodedToken->claims->get('email'),
                'firebase_role' => $role,
            ]);

            return $next($request);
        } catch (\Exception $e) {
            Log::error('Firebase authentication error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Invalid token'
            ], 401);
        }
    }

    private function verifyFirebaseToken(string $token): object
    {
        $credentialsPath = config('firebase.credentials_path');

        if (!$credentialsPath || !file_exists($credentialsPath)) {
            throw new \Exception('Firebase credentials file not found');
        }

        try {
            // Use Firebase Admin SDK to verify token
            $factory = Factory::withServiceAccount($credentialsPath);
            $auth = $factory->createAuth();
            $verifiedToken = $auth->verifyIdToken($token);
            
            $claims = $verifiedToken->claims();
            
            return (object) [
                'claims' => (object) [
                    'sub' => $claims->get('sub'),
                    'email' => $claims->get('email'),
                    'role' => $claims->get('role'),
                    'get' => function($key) use ($claims) {
                        return $claims->get($key);
                    }
                ]
            ];
        } catch (\Exception $e) {
            throw new \Exception('Token verification failed: ' . $e->getMessage());
        }
    }
}

