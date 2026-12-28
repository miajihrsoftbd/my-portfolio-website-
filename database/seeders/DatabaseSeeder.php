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
            ['section' => 'experience', 'title' => 'Support Engineer', 'subtitle' => 'HR Soft BD', 'description' => 'Working with web development technologies and practical software solutions using PHP and Laravel.', 'image' => 'images/HR SOFT BD 2026.png', 'sort_order' => 1, 'meta' => ['period' => '2026 - Present']],
            ['section' => 'experience', 'title' => 'Customer Care Executive', 'subtitle' => 'Steadfast Courier Ltd. · Dhaka', 'description' => 'Handled inbound customer calls, resolved issues promptly and provided accurate product and service information while maintaining a positive customer experience.', 'image' => 'images/steadfast_courier_logo.jpg', 'sort_order' => 2, 'meta' => ['period' => 'October 2025 – November 2025']],
            ['section' => 'experience', 'title' => 'Customer Support Executive', 'subtitle' => 'Pushpo Homes Ltd. · Dhaka', 'description' => 'Handled inbound and outbound inquiries, resolved complaints, maintained interaction records and coordinated with internal teams for timely resolution.', 'image' => 'images/Pushpo Homes Ltd..jpg', 'sort_order' => 3, 'meta' => ['period' => 'March 2025 – August 2025']],
            ['section' => 'experience', 'title' => 'Manager & Coordinator', 'subtitle' => 'Blast Base · Dhaka', 'description' => 'Managed day-to-day operations, coordinated team activities, oversaw project timelines and ensured deliverables were met on schedule.', 'image' => 'images/Blast Base.jpg', 'sort_order' => 4, 'meta' => ['period' => 'May 2023 – February 2024']],
            ['section' => 'experience', 'title' => 'Manager', 'subtitle' => 'Hello Bangladesh · Dhaka', 'description' => 'Led team coordination, managed daily business operations and developed strategies to improve organizational efficiency and output.', 'image' => 'images/hello bangladesh .jpg', 'sort_order' => 5, 'meta' => ['period' => 'June 2022 – April 2023']],
            ['section' => 'education', 'title' => 'BSc in Computer Science & Engineering', 'subtitle' => 'Bangladesh University', 'description' => 'Completed a four-year undergraduate degree in Computer Science and Engineering.', 'sort_order' => 1, 'meta' => ['period' => '2022 - 2026']],
            ['section' => 'education', 'title' => 'Secondary School Certificate (SSC)', 'subtitle' => 'Govt. Mohammadpur Model School & College', 'description' => 'Science Group', 'image' => 'images/govt-mohammadpur-model-school-college-logo.png', 'sort_order' => 3, 'meta' => ['period' => '2019']],
            ['section' => 'education', 'title' => 'Higher Secondary Certificate (HSC)', 'subtitle' => 'Govt. Mohammadpur Model School & College', 'description' => 'Science Group', 'image' => 'images/govt-mohammadpur-model-school-college-logo.png', 'sort_order' => 2, 'meta' => ['period' => '2021']],
            ['section' => 'projects', 'title' => 'Event Management System', 'subtitle' => 'Laravel / PHP', 'description' => 'A web-based application to manage events, records and attendees.', 'image' => 'images/event.jpg', 'meta' => ['tags' => ['Laravel', 'PHP', 'MySQL']]],
            ['section' => 'projects', 'title' => 'Student Management System', 'subtitle' => 'Laravel / Bootstrap', 'description' => 'A practical system to organize student information and records.', 'image' => 'images/student.jpg', 'meta' => ['tags' => ['Laravel', 'Blade', 'Bootstrap']]],
            ['section' => 'services', 'title' => 'Web Development', 'description' => 'Modern, responsive and user-friendly websites.', 'icon' => 'code-slash'],
            ['section' => 'services', 'title' => 'Web Applications', 'description' => 'Dynamic applications with database integration.', 'icon' => 'window-stack'],
            ['section' => 'services', 'title' => 'API Integration', 'description' => 'Connecting systems to extend functionality.', 'icon' => 'lightning-charge'],
            ['section' => 'training', 'title' => 'Web Development Course', 'subtitle' => 'Programming Hero — Batch 13 — 2026', 'description' => 'Completed practical web development training focused on modern frontend and backend fundamentals.', 'image' => 'images/certificate demo logo .jpg'],
            ['section' => 'training', 'title' => 'Programming & Problem Solving Training', 'subtitle' => 'Bangladesh University Problem Solving Club — 2023', 'description' => 'Training in programming fundamentals, algorithms and problem solving.', 'image' => 'images/certificate demo logo .jpg'],
            ['section' => 'training', 'title' => 'Graphics Designing Course', 'subtitle' => 'Dushra Soft — 2019', 'description' => 'Foundations of visual design and graphics tools.', 'image' => 'images/Graphics Design.jpg'],
            ['section' => 'training', 'title' => 'Career Development Training', 'subtitle' => 'Engineering Summit — 2023', 'description' => 'Professional career development and workplace readiness training.', 'image' => 'images/3rd Engineering Summit.jpg'],
            ['section' => 'training', 'title' => 'Military & Firing Training', 'subtitle' => 'BNCC / Bangladesh Army — 2019–2021', 'description' => 'Military training and firing training.', 'image' => 'images/(BNCC).jpg'],
            ['section' => 'training', 'title' => 'Data Entry', 'subtitle' => 'Master IT — 2023', 'description' => 'Professional data entry training.', 'image' => 'images/data entry.jpg'],
            ['section' => 'training', 'title' => 'Spoken English', 'subtitle' => 'Saifurs, Lalmatia — 2019', 'description' => 'Spoken English communication training.', 'image' => 'images/English Course.jpg'],
            ['section' => 'training', 'title' => 'Cyber Security Seminar', 'subtitle' => '2024', 'description' => 'Participation in cybersecurity awareness and best practices seminar.', 'image' => 'images/Cyber Security Seminar 2024.jpg'],
            ['section' => 'training', 'title' => 'Driving Training', 'subtitle' => 'Muslim Aid TVET Center — 2025', 'description' => 'NTVQF Level-II driving training and road safety certification.', 'image' => 'images/Driving, NTVQF Level-II.jpg'],
            ['section' => 'training', 'title' => 'CV Writing & Professional Skills', 'subtitle' => 'Bangladesh University — 2025', 'description' => 'Workshop on CV writing, professional communication and career readiness.', 'image' => 'images/CV Writing & Professional Skills.jpg'],
            ['section' => 'communication', 'title' => 'Professional communication', 'description' => 'Strong networking and professional presentation skills.'],
            ['section' => 'communication', 'title' => 'Languages', 'description' => 'Conversational proficiency in English; native speaker of Bangla.'],
            ['section' => 'volunteer', 'title' => 'Co-convener', 'subtitle' => 'BASIS Students’ Forum, Bangladesh University Chapter · 2025–2026', 'image' => 'images/BASIS Students’ Forum.jpg'],
            ['section' => 'volunteer', 'title' => 'Volunteer', 'subtitle' => 'Bangladesh University 3rd Convocation · 2026', 'image' => 'images/Bangladesh University 3rd Convocation.jpg'],
            ['section' => 'volunteer', 'title' => 'Coordinator', 'subtitle' => 'Blood Donation Campaign, Bangladesh University · 2025', 'image' => 'images/Blood Donation Campaign.jpg'],
            ['section' => 'volunteer', 'title' => 'Organizer', 'subtitle' => 'CSE Winter Festivals, Bangladesh University · 2025', 'image' => 'images/CSE Winter Festivals.jpg'],
            ['section' => 'volunteer', 'title' => 'Organizer', 'subtitle' => 'Quazi Azher Ali Memorial Sports Tournament · 2023', 'image' => 'images/Quazi Azher Ali Memorial Sports Tournament.jpg'],
            ['section' => 'volunteer', 'title' => 'Volunteer', 'subtitle' => 'Youth For Better Future Society · 2023', 'image' => 'images/Youth For Better Future Society.jpg'],
            ['section' => 'volunteer', 'title' => 'Volunteer', 'subtitle' => 'Project Showcase on Intelligent Perception · 2023', 'image' => 'images/Project Showcase on Intelligent Perception.jpg'],
            ['section' => 'volunteer', 'title' => 'Voluntary Campaign', 'subtitle' => 'Dhaka University · 2021', 'image' => 'images/University-of-Dhaka-Logo-Small.png'],
            ['section' => 'volunteer', 'title' => 'Social Awareness Campaign on COVID-19 pandemic', 'subtitle' => '2021', 'image' => 'images/Campaign on COVID-19 pandemic.jpg'],
            ['section' => 'volunteer', 'title' => 'Social Awareness Campaign on Tree Plantation', 'subtitle' => '2021', 'image' => 'images/Tree Plantation.jpg'],
            ['section' => 'volunteer', 'title' => 'Organizer', 'subtitle' => 'GMMSC Podium · 2019', 'image' => 'images/GMMSC Podium.jpg'],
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
                [
                    'section' => $item['section'],
                    'title' => $item['title'],
                    'subtitle' => $item['subtitle'] ?? null,
                ],
                $item
            );
        }
        foreach (['site_name' => 'MIAJI.', 'email' => 'abu.bakar.miaji@gmail.com', 'phone' => '01611820481 / 01838796365', 'location' => '15/C, 21/C, Tikkapara, Mohammadpur, Dhaka-1207', 'social_linkedin' => 'https://linkedin.com/in/abu-bakar-miaji-203665277', 'social_github' => 'https://github.com/AbuBakarMiaji'] as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
