<?php

namespace App\Http\Middleware;

use App\Models\UserApi;
use Closure;
use Illuminate\Http\Request;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $key = $request->header('api-key');
        $secret = $request->header('secret-key');

        if (!$key || !$secret) {
            return response()->json([
                'success' => false,
                'error'   => 'The api-key and secret headers are required.'
            ], 401);
        }

        $apiKeyRecord = UserApi::where('key', $key)
            ->where('secret', $secret)
            ->first();
        if (!$apiKeyRecord) {
            return response()->json([
                'success' => false,
                'error'   => 'Invalid api-key or secret.'
            ], 401);
        }

        $apiKeyRecord->update(['last_used_at' => now()]);
        // Increment the hit count for the API key
        $apiKeyRecord->increment('hit');

        // Get the tenant associated with this API key
        $tenant = $apiKeyRecord->tenant;

        if (!$tenant) {
            return response()->json([
                'success' => false,
                'error'   => 'Tenant associated with this API Key not found.'
            ], 401);
        }

        // Add tenant to request for use in controllers
        $request->merge(['tenant' => $tenant]);

        return $next($request);
    }
}
