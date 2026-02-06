<?php

namespace App\Providers;

use App\Models\Sertifikat;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    

     public function boot()
{
    // Menggunakan metode yang bekerja sebelumnya, tapi dengan filter role
    view()->share('soonExpiring', function() {
        if (auth()->check()) {
            $user = auth()->user();
            $query = Sertifikat::whereDate('tanggal_sertifikat_berakhir', '<=', now()->addDays(30))
                              ->whereDate('tanggal_sertifikat_berakhir', '>=', now());
            
            if ($user->role !== 'admin') {
                $query->where('user_id', $user->id);
            }
            
            return $query->get();
        }
        return collect(); // Kembalikan koleksi kosong jika user tidak login
    });
}
}