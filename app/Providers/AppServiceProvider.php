<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Experience;
use App\Models\Font;
use App\Models\Hobby;
use App\Models\HobbyType;
use App\Models\Profile;
use App\Models\ProfileTag;
use App\Models\Project;
use App\Models\ProjectTechnology;
use App\Models\SkillCategory;
use App\Models\SkillTag;
use App\Models\Stat;
use App\Observers\ExperienceObserver;
use App\Observers\FontObserver;
use App\Observers\HobbyObserver;
use App\Observers\HobbyTypeObserver;
use App\Observers\ProfileObserver;
use App\Observers\ProfileTagObserver;
use App\Observers\ProjectObserver;
use App\Observers\ProjectTechnologyObserver;
use App\Observers\SkillCategoryObserver;
use App\Observers\SkillTagObserver;
use App\Observers\StatObserver;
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
        Profile::observe(ProfileObserver::class);
        Stat::observe(StatObserver::class);
        ProfileTag::observe(ProfileTagObserver::class);
        SkillCategory::observe(SkillCategoryObserver::class);
        SkillTag::observe(SkillTagObserver::class);
        Project::observe(ProjectObserver::class);
        ProjectTechnology::observe(ProjectTechnologyObserver::class);
        Experience::observe(ExperienceObserver::class);
        HobbyType::observe(HobbyTypeObserver::class);
        Hobby::observe(HobbyObserver::class);
        Font::observe(FontObserver::class);
    }
}
