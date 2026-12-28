<?php

namespace App\Providers;

use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use App\Policies\AdminOnlyPolicy;
use App\Policies\PostPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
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
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Post::class, PostPolicy::class);

        foreach ([
            HeroSlide::class,
            Page::class,
            StudyProgram::class,
            Facility::class,
            Testimonial::class,
            SiteLink::class,
            CommunityService::class,
        ] as $model) {
            Gate::policy($model, AdminOnlyPolicy::class);
        }

        // Tautan footer diambil dari tabel site_links berstatus published.
        View::composer('components.footer', function ($view): void {
            $tautan = SiteLink::published()->urut()->get();

            $view->with([
                'tautanAkademik' => $tautan->where('kategori', 'Layanan Akademik')->values(),
                'tautanSosial' => $tautan->where('kategori', 'Media Sosial')->keyBy('label'),
                'tautanLain' => $tautan->whereNotIn('kategori', ['Layanan Akademik', 'Media Sosial'])->values(),
            ]);
        });
    }
}
