<?php
/**
 * @param Request $request
 * @param Closure $next
 * @param int $minimumLevel
 * @return Response
 */
namespace App\Http\Middleware;

use Symfony\Component\HttpFoundation\Response;
use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class CheckAccessLevel
{
    /**
     * @param Request $request
     * @param Closure $next
     * @param int $minimumLevel
     * @return Response
     */
    public function handle(Request $request, Closure $next, $minimumLevel): Response
    {
        $user = User::with('role')->find(session('user_id'));

        if (!$user || !$user->role || $user->role->AccessLevel < $minimumLevel) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}
