<?php

namespace Database\Seeders;

use App\Models\ContentItem;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(['email' => 'test@example.com'], [
            'name' => 'Test User',
        ]);

        $items = [
            ['section' => 'profile', 'title' => 'Abu Bakar Miaji', 'subtitle' => 'Computer Science Student · Software Developer', 'description' => 'Dedicated and results-driven Computer Science student with hands-on experience in programming, web development, online marketing and customer support. Proficient in C, C++, Java, HTML, CSS, PHP, JavaScript, React.js, Next.js, Tailwind CSS and DaisyUI with a strong foundation in object-oriented programming and problem-solving. Skilled in graphic design, video editing and digital marketing tools. Passionate about writing clean, reusable code and staying updated with modern technologies.', 'image' => 'images/19629.jpg'],
            ['section' => 'skills', 'title' => 'Laravel', 'description' => 'Robust backend applications and clean APIs.', 'icon' => 'code-slash', 'meta' => ['level' => 90]],
            ['section' => 'skills', 'title' => 'PHP', 'description' => 'Practical, maintainable and secure PHP development.', 'icon' => 'braces', 'meta' => ['level' => 85]],
            ['section' => 'skills', 'title' => 'UI & UX', 'description' => 'Responsive interfaces with attention to the details.', 'icon' => 'palette', 'meta' => ['level' => 80]],
            ['section' => 'skills', 'title' => 'C / C++ / Java', 'description' => 'Programming languages and object-oriented problem solving.', 'icon' => 'braces', 'meta' => ['level' => 80]],
            ['section' => 'skills', 'title' => 'React.js / Next.js', 'description' => 'Modern component-based frontend development.', 'icon' => 'layers', 'meta' => ['level' => 75]],
            ['section' => 'skills', 'title' => 'Tailwind CSS / DaisyUI', 'description' => 'Fast, consistent and responsive interface systems.', 'icon' => 'window', 'meta' => ['level' => 80]],
            ['section' => 'skills', 'title' => 'Design & video tools', 'description' => 'Adobe Photoshop, Illustrator and Filmora.', 'icon' => 'camera-reels', 'meta' => ['level' => 70]],
            ['section' => 'skills', 'title' => 'Digital marketing & office tools', 'description' => 'Facebook Marketing, Microsoft Word, Excel and PowerPoint.', 'icon' => 'megaphone', 'meta' => ['level' => 80]],
            ['section' => 'experience', 'title' => 'Software Development Intern', 'subtitle' => 'HR Soft BD', 'description' => 'Working with web development technologies and practical software solutions using PHP and Laravel.', 'meta' => ['period' => '2026 - Present']],
            ['section' => 'experience', 'title' => 'Customer Care Executive', 'subtitle' => 'Steadfast Courier Ltd. · Dhaka', 'description' => 'Handled inbound customer calls, resolved issues promptly and provided accurate product and service information while maintaining a positive customer experience.', 'meta' => ['period' => 'October 2025 – November 2025']],
            ['section' => 'experience', 'title' => 'Customer Support Executive', 'subtitle' => 'Pushpo Homes Ltd. · Dhaka', 'description' => 'Handled inbound and outbound inquiries, resolved complaints, maintained interaction records and coordinated with internal teams for timely resolution.', 'meta' => ['period' => 'March 2025 – August 2025']],
            ['section' => 'experience', 'title' => 'Manager & Coordinator', 'subtitle' => 'Blast Base · Dhaka', 'description' => 'Managed day-to-day operations, coordinated team activities, oversaw project timelines and ensured deliverables were met on schedule.', 'meta' => ['period' => 'May 2023 – February 2024']],
            ['section' => 'experience', 'title' => 'Telemarketer', 'subtitle' => 'Q-Multimedia & BD Caller Tune · Dhaka', 'description' => 'Conducted outbound calls to promote products and services, maintained call logs and tracked customer responses.', 'meta' => ['period' => 'May 2023 – February 2024']],
            ['section' => 'experience', 'title' => 'Manager', 'subtitle' => 'Hello Bangladesh · Dhaka', 'description' => 'Led team coordination, managed daily business operations and developed strategies to improve organizational efficiency and output.', 'meta' => ['period' => 'June 2022 – April 2023']],
            ['section' => 'education', 'title' => 'BSc in Computer Science & Engineering', 'subtitle' => 'Bangladesh University', 'description' => 'Completed a four-year undergraduate degree in Computer Science and Engineering.', 'sort_order' => 1, 'meta' => ['period' => '2022 - 2026']],
            ['section' => 'education', 'title' => 'Secondary School Certificate (SSC)', 'subtitle' => 'Govt. Mohammadpur Model School & College', 'description' => 'Science Group', 'image' => 'images/govt-mohammadpur-model-school-college-logo.png', 'sort_order' => 3, 'meta' => ['period' => '2019']],
            ['section' => 'education', 'title' => 'Higher Secondary Certificate (HSC)', 'subtitle' => 'Govt. Mohammadpur Model School & College', 'description' => 'Science Group', 'image' => 'images/govt-mohammadpur-model-school-college-logo.png', 'sort_order' => 2, 'meta' => ['period' => '2021']],
            ['section' => 'projects', 'title' => 'Event Management System', 'subtitle' => 'Laravel / PHP', 'description' => 'A web-based application to manage events, records and attendees.', 'image' => 'images/event.jpg', 'meta' => ['tags' => ['Laravel', 'PHP', 'MySQL']]],
            ['section' => 'projects', 'title' => 'Student Management System', 'subtitle' => 'Laravel / Bootstrap', 'description' => 'A practical system to organize student information and records.', 'image' => 'images/student.jpg', 'meta' => ['tags' => ['Laravel', 'Blade', 'Bootstrap']]],
            ['section' => 'services', 'title' => 'Web Development', 'description' => 'Modern, responsive and user-friendly websites.', 'icon' => 'code-slash'],
            ['section' => 'services', 'title' => 'Web Applications', 'description' => 'Dynamic applications with database integration.', 'icon' => 'window-stack'],
            ['section' => 'services', 'title' => 'API Integration', 'description' => 'Connecting systems to extend functionality.', 'icon' => 'lightning-charge'],
            ['section' => 'training', 'title' => 'Web Development Course', 'subtitle' => 'Programming Hero — Batch 13', 'description' => 'Completed practical web development training focused on modern frontend and backend fundamentals.'],
            ['section' => 'training', 'title' => 'Programming & Problem Solving Training', 'subtitle' => 'Bangladesh University Problem Solving Club — 2023', 'description' => 'Training in programming fundamentals, algorithms and problem solving.'],
            ['section' => 'training', 'title' => 'Graphics Designing Course', 'subtitle' => 'Dushra Soft — 2019', 'description' => 'Foundations of visual design and graphics tools.'],
            ['section' => 'training', 'title' => 'Career Development Training', 'subtitle' => 'Engineering Summit — 2023', 'description' => 'Professional career development and workplace readiness training.'],
            ['section' => 'training', 'title' => 'Military & Firing Training', 'subtitle' => 'BNCC / Bangladesh Army — 2019–2021', 'description' => 'Military training and firing training.'],
            ['section' => 'training', 'title' => 'Data Entry', 'subtitle' => 'Master IT — 2023', 'description' => 'Professional data entry training.'],
            ['section' => 'training', 'title' => 'Spoken English', 'subtitle' => 'Saifurs, Lalmatia — 2019', 'description' => 'Spoken English communication training.'],
            ['section' => 'training', 'title' => 'Cyber Security Seminar', 'subtitle' => '2024', 'description' => 'Participation in cybersecurity awareness and best practices seminar.'],
            ['section' => 'communication', 'title' => 'Professional communication', 'description' => 'Strong networking and professional presentation skills.'],
            ['section' => 'communication', 'title' => 'Languages', 'description' => 'Conversational proficiency in English; native speaker of Bangla.'],
            ['section' => 'volunteer', 'title' => 'Co-convener — BASIS Students’ Forum', 'subtitle' => 'Bangladesh University — 2025–2026', 'description' => 'Contributed to student community leadership and coordination.'],
            ['section' => 'volunteer', 'title' => 'Volunteer — 3rd Convocation', 'subtitle' => 'Bangladesh University — 2026', 'description' => 'Supported event coordination and operations.'],
            ['section' => 'volunteer', 'title' => 'Coordinator — Blood Donation Campaign', 'subtitle' => 'Bangladesh University — 2025', 'description' => 'Coordinated a campus blood donation campaign.'],
            ['section' => 'volunteer', 'title' => 'Organizer — CSE Winter Festival', 'subtitle' => 'Bangladesh University — 2025', 'description' => 'Helped organize student cultural and community activities.'],
            ['section' => 'volunteer', 'title' => 'Organizer — Memorial Sports Tournament', 'subtitle' => 'Quazi Azher Ali — 2023', 'description' => 'Supported tournament planning and coordination.'],
            ['section' => 'volunteer', 'title' => 'Volunteer — Youth For Better Future Society', 'subtitle' => '2023', 'description' => 'Participated in youth-focused community initiatives.'],
            ['section' => 'volunteer', 'title' => 'Social awareness & regimental campaigns', 'subtitle' => '2020–2021', 'description' => 'Participated in COVID-19, tree plantation, voluntary and regimental campaigns.'],
            ['section' => 'volunteer', 'title' => 'Organizer — GMMSC Podium', 'subtitle' => '2019', 'description' => 'Helped organize a school public speaking event.'],
            ['section' => 'hobbies', 'title' => 'Competitive programming', 'description' => 'Competitive Programming & Problem Solving'],
            ['section' => 'hobbies', 'title' => 'Exploring', 'description' => 'Travelling and exploring new places'],
            ['section' => 'hobbies', 'title' => 'Learning', 'description' => 'Learning new technologies and tools'],
            ['section' => 'personal', 'title' => 'Father’s Name', 'description' => 'Md. Aminul Islam'],
            ['section' => 'personal', 'title' => 'Date of Birth', 'description' => '08 November 2001'],
            ['section' => 'personal', 'title' => 'Nationality', 'description' => 'Bangladeshi'],
            ['section' => 'personal', 'title' => 'Religion', 'description' => 'Islam'],
            ['section' => 'personal', 'title' => 'Gender', 'description' => 'Male'],
            ['section' => 'personal', 'title' => 'Blood Group', 'description' => 'A+'],
            ['section' => 'personal', 'title' => 'Height', 'description' => '5 ft 10 in'],
            ['section' => 'personal', 'title' => 'Marital Status', 'description' => 'Single'],
            ['section' => 'address', 'title' => 'Present Address', 'description' => '15/C, 21/C, Tikkapara, Mohammadpur, Dhaka-1207'],
            ['section' => 'address', 'title' => 'Permanent Address', 'description' => 'Nurpur, Pak Nurpur, Kachua, Chandpur-3632'],
            ['section' => 'declaration', 'title' => 'Declaration', 'description' => 'I hereby declare that all the information provided above is true and correct to the best of my knowledge and belief.'],
        ];
        foreach ($items as $item) {
            ContentItem::updateOrCreate(
                ['section' => $item['section'], 'title' => $item['title']],
                $item
            );
        }
        foreach (['site_name' => 'MIAJI.', 'email' => 'abu.bakar.miaji@gmail.com', 'phone' => '01611820481 / 01838796365', 'location' => '15/C, 21/C, Tikkapara, Mohammadpur, Dhaka-1207', 'social_linkedin' => 'https://linkedin.com/in/abu-bakar-miaji-203665277', 'social_github' => 'https://github.com/AbuBakarMiaji'] as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
