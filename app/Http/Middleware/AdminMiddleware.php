<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware

    /**
     * Handle an incoming request.
     */

    {
        /**
         * Handle an incoming request.
         */
        public function handle(Request $request, Closure $next)
        {
            $user = Auth::user();

            // Check if the authenticated user has the 'admin' role
            if (!$user || $user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'status_code' => 403,
                    'message' => 'Access denied. Admin privileges required.',
                ], 403);
            }

            return $next($request);
        }

}
