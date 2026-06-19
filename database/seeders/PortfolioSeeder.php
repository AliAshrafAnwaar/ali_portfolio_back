<?php

namespace Database\Seeders;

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
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedProfile();
        $this->seedSkills();
        $this->seedProjects();
        $this->seedExperience();
        $this->seedHobbyTypes();
        $this->seedFonts();
    }

    private function seedProfile(): void
    {
        $profile = Profile::create([
            'name' => 'Ali Ashraf Anwar',
            'role' => 'Software Engineer — Flutter · React · Laravel',
            'location' => 'Alexandria, Egypt',
            'email' => 'aliashrafanwaar@gmail.com',
            'phone' => '+201025591901',
            'linked_in' => 'https://www.linkedin.com/in/aliashraf899/',
            'github' => 'https://github.com/AliAshrafAnwaar',
            'whatsapp' => 'https://wa.me/201025591901',
            'resume_url' => 'https://drive.google.com/file/d/1PEeUn-aSc4sLOD--OEKtAx0ln39Bdtv5/view?usp=sharing',
            'id_card_subtitle' => 'Software Engineer · BSc CS & AI',
            'is_active' => true,
        ]);

        Stat::insert([
            ['profile_id' => $profile->id, 'value' => '10+', 'label_key' => 'stat1Label', 'sort_order' => 0],
            ['profile_id' => $profile->id, 'value' => '2+', 'label_key' => 'stat2Label', 'sort_order' => 1],
            ['profile_id' => $profile->id, 'value' => '2y+', 'label_key' => 'stat3Label', 'sort_order' => 2],
        ]);

        ProfileTag::insert([
            ['profile_id' => $profile->id, 'tag_name' => 'React', 'sort_order' => 0],
            ['profile_id' => $profile->id, 'tag_name' => 'Laravel', 'sort_order' => 1],
            ['profile_id' => $profile->id, 'tag_name' => 'AI integration', 'sort_order' => 2],
            ['profile_id' => $profile->id, 'tag_name' => 'Flutter', 'sort_order' => 3],
        ]);
    }

    private function seedSkills(): void
    {
        $mobile = SkillCategory::create([
            'category_key' => 'skillCategoryMobile',
            'name_en' => 'Mobile',
            'name_ar' => 'موبايل',
            'sort_order' => 0,
        ]);
        SkillTag::insert([
            ['skill_category_id' => $mobile->id, 'label' => 'Flutter', 'warm' => true, 'sort_order' => 0],
            ['skill_category_id' => $mobile->id, 'label' => 'Dart', 'warm' => true, 'sort_order' => 1],
            ['skill_category_id' => $mobile->id, 'label' => 'Riverpod', 'warm' => false, 'sort_order' => 2],
            ['skill_category_id' => $mobile->id, 'label' => 'BLoC', 'warm' => false, 'sort_order' => 3],
            ['skill_category_id' => $mobile->id, 'label' => 'Provider', 'warm' => false, 'sort_order' => 4],
        ]);

        $web = SkillCategory::create([
            'category_key' => 'skillCategoryWeb',
            'name_en' => 'Web',
            'name_ar' => 'ويب',
            'sort_order' => 1,
        ]);
        SkillTag::insert([
            ['skill_category_id' => $web->id, 'label' => 'React', 'warm' => true, 'sort_order' => 0],
            ['skill_category_id' => $web->id, 'label' => 'Laravel', 'warm' => true, 'sort_order' => 1],
            ['skill_category_id' => $web->id, 'label' => 'Node.js', 'warm' => false, 'sort_order' => 2],
            ['skill_category_id' => $web->id, 'label' => 'RESTful APIs', 'warm' => false, 'sort_order' => 3],
        ]);

        $backend = SkillCategory::create([
            'category_key' => 'skillCategoryBackend',
            'name_en' => 'Backend',
            'name_ar' => 'خادم',
            'sort_order' => 2,
        ]);
        SkillTag::insert([
            ['skill_category_id' => $backend->id, 'label' => 'Firebase', 'warm' => false, 'sort_order' => 0],
            ['skill_category_id' => $backend->id, 'label' => 'Google Cloud', 'warm' => false, 'sort_order' => 1],
            ['skill_category_id' => $backend->id, 'label' => 'PHP', 'warm' => false, 'sort_order' => 2],
            ['skill_category_id' => $backend->id, 'label' => 'n8n', 'warm' => false, 'sort_order' => 3],
        ]);

        $architecture = SkillCategory::create([
            'category_key' => 'skillCategoryArchitecture',
            'name_en' => 'Architecture',
            'name_ar' => 'بنية',
            'sort_order' => 3,
        ]);
        SkillTag::insert([
            ['skill_category_id' => $architecture->id, 'label' => 'MVVM', 'warm' => false, 'sort_order' => 0],
            ['skill_category_id' => $architecture->id, 'label' => 'MVP', 'warm' => false, 'sort_order' => 1],
            ['skill_category_id' => $architecture->id, 'label' => 'MVC', 'warm' => false, 'sort_order' => 2],
            ['skill_category_id' => $architecture->id, 'label' => 'Clean Arch', 'warm' => false, 'sort_order' => 3],
        ]);

        $ai = SkillCategory::create([
            'category_key' => 'skillCategoryAi',
            'name_en' => 'AI & ML',
            'name_ar' => 'ذكاء اصطناعي',
            'sort_order' => 4,
        ]);
        SkillTag::insert([
            ['skill_category_id' => $ai->id, 'label' => 'TFLite', 'warm' => false, 'sort_order' => 0],
            ['skill_category_id' => $ai->id, 'label' => 'TensorFlow', 'warm' => false, 'sort_order' => 1],
            ['skill_category_id' => $ai->id, 'label' => 'Scikit-learn', 'warm' => false, 'sort_order' => 2],
            ['skill_category_id' => $ai->id, 'label' => 'OCR', 'warm' => false, 'sort_order' => 3],
        ]);
    }

    private function seedProjects(): void
    {
        $projects = [
            ['slug' => 'ali_portfolio', 'index' => '01', 'name' => 'ali_portfolio', 'description' => 'My Flutter portfolio website.', 'url' => 'https://github.com/AliAshrafAnwaar/ali_portfolio', 'sort_order' => 0, 'tech' => ['Flutter', 'Dart']],
            ['slug' => 'aliVerse', 'index' => '02', 'name' => 'aliVerse', 'description' => 'Public JavaScript project.', 'url' => 'https://github.com/AliAshrafAnwaar/aliVerse', 'sort_order' => 1, 'tech' => ['JavaScript']],
            ['slug' => 'course-exam-project', 'index' => '03', 'name' => 'course-exam-project', 'description' => 'JavaScript course exam project.', 'url' => 'https://github.com/AliAshrafAnwaar/course-exam-project', 'sort_order' => 2, 'tech' => ['JavaScript']],
            ['slug' => 'cv-builder', 'index' => '04', 'name' => 'cv-builder', 'description' => 'JavaScript CV builder project.', 'url' => 'https://github.com/AliAshrafAnwaar/cv-builder', 'sort_order' => 3, 'tech' => ['JavaScript']],
            ['slug' => 'promptic', 'index' => '05', 'name' => 'promptic', 'description' => 'Public JavaScript project.', 'url' => 'https://github.com/AliAshrafAnwaar/promptic', 'sort_order' => 4, 'tech' => ['JavaScript']],
            ['slug' => 'flash-sale-checkout', 'index' => '06', 'name' => 'flash-sale-checkout', 'description' => 'PHP flash sale checkout project.', 'url' => 'https://github.com/AliAshrafAnwaar/flash-sale-checkout', 'sort_order' => 5, 'tech' => ['PHP']],
            ['slug' => 'AliAshrafAnwaar', 'index' => '07', 'name' => 'AliAshrafAnwaar', 'description' => 'Public GitHub profile repository.', 'url' => 'https://github.com/AliAshrafAnwaar/AliAshrafAnwaar', 'sort_order' => 6, 'tech' => ['GitHub']],
            ['slug' => 'recipe_app', 'index' => '08', 'name' => 'recipe_app', 'description' => 'Flutter recipe app.', 'url' => 'https://github.com/AliAshrafAnwaar/recipe_app', 'sort_order' => 7, 'tech' => ['Flutter', 'Dart']],
            ['slug' => 'transaction_app', 'index' => '09', 'name' => 'transaction_app', 'description' => 'Flutter transaction app.', 'url' => 'https://github.com/AliAshrafAnwaar/transaction_app', 'sort_order' => 8, 'tech' => ['Flutter', 'Dart']],
            ['slug' => 'card_game_app', 'index' => '10', 'name' => 'card_game_app', 'description' => 'Flutter card game app.', 'url' => 'https://github.com/AliAshrafAnwaar/card_game_app', 'sort_order' => 9, 'tech' => ['Flutter', 'Dart']],
            ['slug' => 'Job_Finder_App', 'index' => '11', 'name' => 'Job_Finder_App', 'description' => 'Flutter job finder app.', 'url' => 'https://github.com/AliAshrafAnwaar/Job_Finder_App', 'sort_order' => 10, 'tech' => ['Flutter', 'Dart']],
            ['slug' => 'object-detection-using-yolo-v5', 'index' => '12', 'name' => 'object-detection-using-yolo-v5', 'description' => 'Object detection using YOLO v5.', 'url' => 'https://github.com/AliAshrafAnwaar/object-detection-using-yolo-v5', 'sort_order' => 11, 'tech' => ['Jupyter Notebook', 'Python']],
            ['slug' => 'Hemo', 'index' => '13', 'name' => 'Hemo', 'description' => 'Python project.', 'url' => 'https://github.com/AliAshrafAnwaar/Hemo', 'sort_order' => 12, 'tech' => ['Python']],
            ['slug' => 'Face_Mask_Detection', 'index' => '14', 'name' => 'Face_Mask_Detection', 'description' => 'Face mask detection using CNN and Haar Cascade.', 'url' => 'https://github.com/AliAshrafAnwaar/Face_Mask_Detection', 'sort_order' => 13, 'tech' => ['Jupyter Notebook', 'Python']],
        ];

        foreach ($projects as $p) {
            $tech = $p['tech'];
            unset($p['tech']);
            $project = Project::create($p);
            foreach ($tech as $i => $t) {
                ProjectTechnology::create([
                    'project_id' => $project->id,
                    'tech_name' => $t,
                    'sort_order' => $i,
                ]);
            }
        }
    }

    private function seedExperience(): void
    {
        Experience::create([
            'company' => 'Devoida',
            'period' => 'Feb 2025 — Present',
            'role' => 'Software Developer',
            'description' => 'Building cross-platform mobile apps with Flutter, React web interfaces, and Laravel backends. Integrating AI, chatbots, and n8n automation workflows to streamline business operations at scale.',
            'type' => 'full_time',
            'sort_order' => 0,
        ]);

        Experience::create([
            'company' => 'Freelance',
            'period' => 'Jun 2024 — Feb 2025',
            'role' => 'Flutter Developer',
            'description' => 'Built cross-platform apps for early-stage startups, improving user engagement and app usability. Delivered full-stack Firebase solutions with secure authentication and custom error handling, enhancing data security by 20%.',
            'type' => 'freelance',
            'sort_order' => 1,
        ]);
    }

    private function seedHobbyTypes(): void
    {
        $hunt = HobbyType::create([
            'slug' => 'hunt',
            'name_en' => 'Hunting',
            'name_ar' => 'الصيد',
            'icon' => 'crosshair',
            'color' => '#8B4513',
            'sort_order' => 0,
        ]);
        Hobby::create([
            'hobby_type_id' => $hunt->id,
            'title' => 'Air Rifle Shooting',
            'description' => 'Target practice and precision shooting with air rifles.',
            'details' => ['gear' => ['Air Rifle', 'Scopes', 'Targets'], 'frequency' => 'Weekly'],
        ]);

        $hardware = HobbyType::create([
            'slug' => 'hardware',
            'name_en' => 'Hardware',
            'name_ar' => 'الأجهزة',
            'icon' => 'cpu',
            'color' => '#2563EB',
            'sort_order' => 1,
        ]);
        Hobby::create([
            'hobby_type_id' => $hardware->id,
            'title' => 'Raspberry Pi Projects',
            'description' => 'Building IoT devices and home automation with Raspberry Pi.',
            'details' => ['devices' => ['Raspberry Pi 4', 'Arduino', 'ESP32'], 'projects' => ['Home Server', 'AI Camera']],
        ]);

        $plant = HobbyType::create([
            'slug' => 'plant',
            'name_en' => 'Plants',
            'name_ar' => 'النباتات',
            'icon' => 'leaf',
            'color' => '#16A34A',
            'sort_order' => 2,
        ]);
        Hobby::create([
            'hobby_type_id' => $plant->id,
            'title' => 'Indoor Gardening',
            'description' => 'Growing succulents and herbs indoors.',
            'details' => ['plants' => ['Succulents', 'Basil', 'Mint'], 'setup' => 'Hydroponic'],
        ]);

        $gaming = HobbyType::create([
            'slug' => 'gaming',
            'name_en' => 'Gaming',
            'name_ar' => 'الألعاب',
            'icon' => 'gamepad-2',
            'color' => '#9333EA',
            'sort_order' => 3,
        ]);
        Hobby::create([
            'hobby_type_id' => $gaming->id,
            'title' => 'Strategy & FPS',
            'description' => 'Competitive gaming and strategy titles.',
            'details' => ['games' => ['CS2', 'Age of Empires IV', 'Dota 2'], 'platform' => 'PC'],
        ]);
    }

    private function seedFonts(): void
    {
        Font::insert([
            [
                'family' => 'DM Sans',
                'display_name' => 'DM Sans',
                'is_active' => true,
                'is_heading_font' => false,
                'is_body_font' => true,
                'is_mono_font' => false,
                'google_fonts_family' => 'DM Sans',
                'sort_order' => 0,
            ],
            [
                'family' => 'Inter',
                'display_name' => 'Inter',
                'is_active' => true,
                'is_heading_font' => false,
                'is_body_font' => true,
                'is_mono_font' => false,
                'google_fonts_family' => 'Inter',
                'sort_order' => 1,
            ],
            [
                'family' => 'Sora',
                'display_name' => 'Sora',
                'is_active' => true,
                'is_heading_font' => false,
                'is_body_font' => true,
                'is_mono_font' => false,
                'google_fonts_family' => 'Sora',
                'sort_order' => 2,
            ],
            [
                'family' => 'Plus Jakarta Sans',
                'display_name' => 'Plus Jakarta Sans',
                'is_active' => true,
                'is_heading_font' => false,
                'is_body_font' => true,
                'is_mono_font' => false,
                'google_fonts_family' => 'Plus Jakarta Sans',
                'sort_order' => 3,
            ],
            [
                'family' => 'DM Serif Display',
                'display_name' => 'DM Serif Display',
                'is_active' => true,
                'is_heading_font' => true,
                'is_body_font' => false,
                'is_mono_font' => false,
                'google_fonts_family' => 'DM Serif Display',
                'sort_order' => 4,
            ],
            [
                'family' => 'DM Mono',
                'display_name' => 'DM Mono',
                'is_active' => true,
                'is_heading_font' => false,
                'is_body_font' => false,
                'is_mono_font' => true,
                'google_fonts_family' => 'DM Mono',
                'sort_order' => 5,
            ],
        ]);
    }
}
