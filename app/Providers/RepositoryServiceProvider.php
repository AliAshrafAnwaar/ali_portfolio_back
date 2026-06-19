<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\Cached\CachedExperienceRepository;
use App\Repositories\Cached\CachedFontRepository;
use App\Repositories\Cached\CachedHobbyRepository;
use App\Repositories\Cached\CachedProfileRepository;
use App\Repositories\Cached\CachedProjectRepository;
use App\Repositories\Cached\CachedSkillRepository;
use App\Repositories\Contracts\ExperienceRepositoryInterface;
use App\Repositories\Contracts\FontRepositoryInterface;
use App\Repositories\Contracts\HobbyRepositoryInterface;
use App\Repositories\Contracts\ProfileRepositoryInterface;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Repositories\Contracts\SkillRepositoryInterface;
use App\Repositories\Eloquent\ExperienceRepository;
use App\Repositories\Eloquent\FontRepository;
use App\Repositories\Eloquent\HobbyRepository;
use App\Repositories\Eloquent\ProfileRepository;
use App\Repositories\Eloquent\ProjectRepository;
use App\Repositories\Eloquent\SkillRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(ProfileRepositoryInterface::class, fn () => new CachedProfileRepository(new ProfileRepository()));
        $this->app->bind(SkillRepositoryInterface::class, fn () => new CachedSkillRepository(new SkillRepository()));
        $this->app->bind(ProjectRepositoryInterface::class, fn () => new CachedProjectRepository(new ProjectRepository()));
        $this->app->bind(ExperienceRepositoryInterface::class, fn () => new CachedExperienceRepository(new ExperienceRepository()));
        $this->app->bind(HobbyRepositoryInterface::class, fn () => new CachedHobbyRepository(new HobbyRepository()));
        $this->app->bind(FontRepositoryInterface::class, fn () => new CachedFontRepository(new FontRepository()));
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
