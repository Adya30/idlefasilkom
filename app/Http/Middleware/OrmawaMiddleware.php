<?php

namespace App\Http\Middleware;

use App\Kategori;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrmawaMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        $param = (string) $request->route()->parameter('kategori');

        if ($user->isSuperadmin()) {
            return $next($request);
        }

        $kategoris = Kategori::select('id', 'kategori')
            ->where('id_ormawa', $user->id_ormawa)
            ->get();

        foreach ($kategoris as $kategori) {
            if ((string) $kategori->kategori === $param || (string) $kategori->id === $param) {
                return $next($request);
            }
        }

        abort(403, 'Anda tidak memiliki akses ke kategori ini.');
    }
}
