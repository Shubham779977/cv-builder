<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $templateHtml1 = file_get_contents(database_path('seeders/templates/cv2pdf.blade.php'));
        // $templateHtml2 = file_get_contents(database_path('seederd/templates/cv3pdf.blade.php'));

        DB::table('templates')->insert([
            [
                'template_name' => 'CV Template 1',
                'country_id' => '1',
                'template_html' => '<div class="template">
    <!-- Personal Details -->
    <div style="text-align: center; margin-bottom: 20px;">
        <h3 style="font-size: 32px; color: #1C233A; margin: 0;">{{personal_details.name}}</h3>
        <p style="font-size: 15px; color: #545B73; margin: 0; font-weight: 600;">
            <a href="mailto:{{personal_details.email}}" style="color: #545B73; text-decoration: none; padding-top: 15px;">
                {{personal_details.email}}
            </a>
        </p>
        <p style="font-size: 15px; color: #545B73; margin: 0; font-weight: 600; padding-top: 5px;">
            <a href="tel:{{personal_details.phone}}" style="color: #545B73; text-decoration: none;">
                {{personal_details.phone}}
            </a>
        </p>
    </div>

    <!-- About Section -->
    <div style="margin-bottom: 20px;">
        <h4 style="font-size: 18px; color: #1C233A; margin: 0; border-bottom: 2px solid #1C233A;">About Me</h4>
        <p style="font-size: 14px; color: #545B73; margin: 0; padding-top: 10px;">
            {{about.description}}
        </p>
    </div>

    <!-- Experience Section -->
    <div style="margin-bottom: 20px;">
        <h4 style="font-size: 18px; color: #1C233A; margin: 0; border-bottom: 2px solid #1C233A;">Experience</h4>
        {{#each experience}}
        <div style="margin-top: 10px;">
            <h5 style="margin: 0; font-size: 16px; color: #1C233A;">{{job_title}} at {{company_name}}</h5>
            <p style="margin: 0; font-size: 14px; color: #545B73;">
                {{start_date}} - {{end_date}}
            </p>
            <p style="margin: 0; font-size: 14px; color: #545B73; padding-top: 5px;">
                {{description}}
            </p>
        </div>
        {{/each}}
    </div>

    <!-- Education Section -->
    <div style="margin-bottom: 20px;">
        <h4 style="font-size: 18px; color: #1C233A; margin: 0; border-bottom: 2px solid #1C233A;">Education</h4>
        {{#each education}}
        <div style="margin-top: 10px;">
            <h5 style="margin: 0; font-size: 16px; color: #1C233A;">{{degree}} - {{institution}}</h5>
            <p style="margin: 0; font-size: 14px; color: #545B73;">
                {{start_date}} - {{end_date}}
            </p>
        </div>
        {{/each}}
    </div>

    <!-- Skills Section -->
    <div style="margin-bottom: 20px;">
        <h4 style="font-size: 18px; color: #1C233A; margin: 0; border-bottom: 2px solid #1C233A;">Skills</h4>
        <ul style="padding-left: 20px; margin-top: 10px;">
            {{#each skills}}
            <li style="font-size: 14px; color: #545B73;">{{this}}</li>
            {{/each}}
        </ul>
    </div>
</div>
',
                'preview_image' => '/front/imgs/cv-imgs/India.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'template_name' => 'CV Template 2',
                'country_id' => '1',
                'template_html' => '<div class="template" style="padding: 20px; font-family: Arial, sans-serif; color: #333;">
    <!-- Header -->
    <div style="text-align: center; margin-bottom: 20px;">
        <h1 style="margin: 0; font-size: 36px;">{{personal_details.name}}</h1>
        <p style="margin: 5px 0; font-size: 16px;">
            <a href="mailto:{{personal_details.email}}" style="text-decoration: none; color: #333;">{{personal_details.email}}</a> | 
            <a href="tel:{{personal_details.phone}}" style="text-decoration: none; color: #333;">{{personal_details.phone}}</a>
        </p>
    </div>

    <!-- Profile -->
    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 22px; border-bottom: 2px solid #333;">Profile</h2>
        <p style="font-size: 14px; margin-top: 10px;">{{about.description}}</p>
    </div>

    <!-- Experience -->
    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 22px; border-bottom: 2px solid #333;">Work Experience</h2>
        {{#each experience}}
        <div style="margin-top: 10px;">
            <h3 style="margin: 0; font-size: 18px;">{{job_title}} - {{company_name}}</h3>
            <p style="margin: 0; font-size: 14px;">{{start_date}} - {{end_date}}</p>
            <p style="margin: 0; font-size: 14px; margin-top: 5px;">{{description}}</p>
        </div>
        {{/each}}
    </div>

    <!-- Education -->
    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 22px; border-bottom: 2px solid #333;">Education</h2>
        {{#each education}}
        <div style="margin-top: 10px;">
            <h3 style="margin: 0; font-size: 18px;">{{degree}} - {{institution}}</h3>
            <p style="margin: 0; font-size: 14px;">{{start_date}} - {{end_date}}</p>
        </div>
        {{/each}}
    </div>

    <!-- Skills -->
    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 22px; border-bottom: 2px solid #333;">Skills</h2>
        <ul style="margin-top: 10px; padding-left: 20px;">
            {{#each skills}}
            <li style="font-size: 14px;">{{this}}</li>
            {{/each}}
        </ul>
    </div>
</div>
',
                'preview_image' => '/front/imgs/cv-imgs/China.png',
                'created_at' => now(),
                'updated_at' => now(),
            ]
            
            ]);
    }
}
