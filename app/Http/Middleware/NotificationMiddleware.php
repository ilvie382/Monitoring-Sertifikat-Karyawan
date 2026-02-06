<?php
// app/Http/Middleware/NotificationMiddleware.php
namespace App\Http\Middleware;

use Closure;
use App\Models\Sertifikat;

class NotificationMiddleware
{
    public function handle($request, Closure $next)
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            $query = Sertifikat::whereDate('tanggal_sertifikat_berakhir', '<=', now()->addDays(30))
                              ->whereDate('tanggal_sertifikat_berakhir', '>=', now());
            
            if ($user->role !== 'admin') {
                $query->where('user_id', $user->id);
            }
            
            view()->share('soonExpiring', $query->get());
        }
        
        return $next($request);
    }
}