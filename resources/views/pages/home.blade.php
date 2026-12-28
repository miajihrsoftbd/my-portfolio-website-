@extends('layouts.app')

@section('title', $settings['site_name'] ?? 'Miaji Portfolio')

@section('content')
@php
    $profile = $sections['profile']->first();
    $skillNamesByGroup = [
        'React.js / Next.js' => ['Next.js'],
        'Design & video tools' => ['Adobe Photoshop', 'Adobe Illustrator', 'Filmora'],
        'Digital marketing & office tools' => ['Facebook Marketing', 'Microsoft Office'],
    ];
    $skillLogos = [
        'Laravel' => 'devicon-laravel-original colored',
        'PHP' => 'devicon-php-plain colored',
        'C' => 'devicon-c-plain colored',
        'C++' => 'devicon-cplusplus-plain colored',
        'Java' => 'devicon-java-plain colored',
        'UI & UX' => 'bi bi-palette',
        'React.js' => 'devicon-react-original colored',
        'Next.js' => 'devicon-nextjs-plain',
        'Tailwind CSS' => 'devicon-tailwindcss-original colored',
        'DaisyUI' => 'bi bi-ui-checks',
        'Adobe Photoshop' => 'devicon-photoshop-plain colored',
        'Adobe Illustrator' => 'devicon-illustrator-plain colored',
        'Filmora' => 'bi bi-camera-reels',
        'Facebook Marketing' => 'devicon-facebook-plain colored',
        'Microsoft Office' => 'bi bi-file-earmark-richtext',
    ];
    $individualSkills = $sections['skills']->flatMap(function ($item) use ($skillNamesByGroup, $skillLogos) {
        $skillNames = $skillNamesByGroup[$item->title] ?? preg_split('/\s*\/\s*/', $item->title);

        return collect($skillNames)->map(fn ($name) => [
            'name' => $name,
            'level' => $item->meta['level'] ?? 80,
            'logo' => $skillLogos[$name] ?? 'bi bi-stars',
        ]);
    });
@endphp

<nav class="navbar navbar-expand-lg fixed-top site-nav">
    <div class="container">
        <a class="navbar-brand" href="#home">{{ $settings['site_name'] ?? 'MIAJI.' }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
        </button>
        <div id="mainNav" class="collapse navbar-collapse">
            <div class="navbar-nav ms-auto gap-lg-3">
                <a class="nav-link" href="#about">About</a>
                <a class="nav-link" href="#skills">Skills</a>
                <a class="nav-link" href="#education">Education</a>
                <a class="nav-link" href="#experience">Experience</a>
                <a class="nav-link" href="#projects">Projects</a>
                <a class="nav-link" href="#contact">Contact</a>
            </div>
        </div>
    </div>
</nav>

<main>
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="eyebrow">AVAILABLE FOR NEW OPPORTUNITIES</span>
                    <h1>{{ $profile?->title ?? 'Abu Bakar Miaji' }}</h1>
                    <h2>{{ $profile?->subtitle ?? 'Software Developer' }}</h2>
                    <p>{{ $profile?->description ?? 'I build thoughtful digital products and modern web experiences that turn ideas into impact.' }}</p>
                    <div class="hero-actions">
                        <a href="#projects" class="btn btn-brand">Explore my work <i class="bi bi-arrow-up-right"></i></a>
                        <a href="#contact" class="btn btn-ghost">Let's connect</a>
                    </div>
                    <div class="hero-meta">
                        <span><i class="bi bi-geo-alt"></i>{{ $settings['location'] ?? 'Bangladesh' }}</span>
                        <span><i class="bi bi-check-circle"></i>Open to work</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="portrait-wrap">
                        <div class="portrait-orbit"></div>
                        <img src="{{ $profile?->image ? asset($profile->image) : asset('images/19629.jpg') }}" alt="{{ $profile?->title ?? 'Profile' }}" class="portrait">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section-pad">
        <div class="container">
            <div class="section-head">
                <h2>Professional <em>summary.</em></h2>
            </div>
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <div class="about-card">
                        <i class="bi bi-quote"></i>
                        <p>{{ $profile?->subtitle ?? 'Computer Science Student · Software Developer' }}</p>
                        <span>— Professional identity</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <p class="lead-copy">{{ $profile?->description ?? 'Passionate about creating clean, accessible and useful software for people and businesses.' }}</p>
                    <div class="facts">
                        <div><strong>{{ $sections['projects']->count() }}+</strong><span>Projects</span></div>
                        <div><strong>{{ $sections['skills']->count() }}+</strong><span>Core skills</span></div>
                        <div><strong>100%</strong><span>Commitment</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="skills" class="section-pad soft-section">
        <div class="container">
            <div class="section-head">
                <h2>Technical <em>Skills.</em></h2>
            </div>
            <div class="row g-3">
                @forelse($individualSkills as $skill)
                    <div class="col-6 col-md-4 col-lg-3">
                        <article class="skill-card skill-logo-card">
                            <div class="skill-card-top">
                                <div class="item-icon"><i class="{{ $skill['logo'] }} {{ $skill['name'] === 'Microsoft Office' ? 'skill-logo-office' : '' }}"></i></div>
                                <h3>{{ $skill['name'] }}</h3>
                            </div>
                            <div class="skill-line"><span style="width: {{ $skill['level'] }}%"></span></div>
                        </article>
                    </div>
                @empty
                    <p class="empty-state">Add your technical skills from the admin panel.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="education" class="section-pad">
        <div class="container">
            <div class="section-head">
                <h2>Academic <em>background.</em></h2>
            </div>
            <div class="row g-4">
                @forelse($sections['education'] as $item)
                    <div class="col-lg-6">
                        <article class="info-card education-card">
                            <div class="card-topline">
                                @if($item->image || str_contains($item->subtitle ?? '', 'Bangladesh University'))
                                    <div class="organization-logo-wrap">
                                        <img src="{{ asset($item->image ?: 'images/bangladesh-university-logo.png') }}" alt="{{ $item->subtitle }} logo" class="organization-logo">
                                    </div>
                                @else
                                    <div class="item-icon"><i class="bi bi-mortarboard"></i></div>
                                @endif
                                <small>{{ $item->meta['period'] ?? '' }}</small>
                            </div>
                            <span class="eyebrow">{{ $item->subtitle }}</span>
                            <h3>{{ $item->title }}</h3>
                            <p>{{ $item->description }}</p>
                        </article>
                    </div>
                @empty
                    <p class="empty-state">Add education from the admin panel.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="experience" class="section-pad soft-section">
        <div class="container">
            <div class="section-head">
                <h2>Professional <em>experience.</em></h2>
            </div>
            <div class="row g-4">
                @forelse($sections['experience'] as $item)
                    <div class="col-lg-6">
                        <article class="info-card experience-card">
                            <div class="card-topline">
                                @if($item->image)
                                    <div class="organization-logo-wrap">
                                        <img src="{{ asset($item->image) }}" alt="{{ $item->subtitle }} logo" class="organization-logo">
                                    </div>
                                @else
                                    <div class="item-icon"><i class="bi bi-briefcase"></i></div>
                                @endif
                                <small>{{ $item->meta['period'] ?? '' }}</small>
                            </div>
                            <span class="eyebrow">{{ $item->subtitle }}</span>
                            <h3>{{ $item->title }}</h3>
                            <p>{{ $item->description }}</p>
                        </article>
                    </div>
                @empty
                    <p class="empty-state">Add work experience from the admin panel.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="training" class="section-pad">
        <div class="container">
            <div class="section-head">
                <h2>TRAINING &amp; <em>CERTIFICATIONS</em></h2>
            </div>
            <div class="row g-3">
                @forelse($sections['training']->sortByDesc(function ($item) {
                    preg_match('/(\d{4})(?:[—–-](\d{4}))?\s*$/u', (string) $item->subtitle, $dateMatch);

                    return isset($dateMatch[1]) ? (int) $dateMatch[1] : 0;
                })->values() as $item)
                    @php
                        $trainingSubtitle = trim((string) $item->subtitle);
                        $trainingDate = '';
                        $trainingProvider = '';
                        $trainingBatch = '';

                        if (preg_match('/(?:^|\s)[—–]\s*(\d{4}(?:[—–-]\d{4})?)\s*$/u', $trainingSubtitle, $dateMatch)) {
                            $trainingDate = $dateMatch[1];
                            $trainingSubtitle = trim(preg_replace('/\s*[—–]\s*\d{4}(?:[—–-]\d{4})?\s*$/u', '', $trainingSubtitle));
                        } elseif (preg_match('/^\d{4}(?:[—–-]\d{4})?$/u', $trainingSubtitle, $dateMatch)) {
                            $trainingDate = $dateMatch[0];
                            $trainingSubtitle = '';
                        }

                        if (preg_match('/^(.*?)(?:\s+[—–]\s*)?(Batch\s+\d+)\s*$/iu', $trainingSubtitle, $batchMatch)) {
                            $trainingProvider = trim(preg_replace('/\s+[—–]\s*$/u', '', $batchMatch[1]));
                            $trainingBatch = $batchMatch[2];
                            $trainingSubtitle = '';
                        }
                    @endphp
                    <div class="col-md-6 col-lg-3">
                        <article class="compact-card training-card">
                            <div class="training-card-topline">
                                @if($trainingDate)
                                    <small>{{ $trainingDate }}</small>
                                @endif
                            </div>
                            @if($item->image)
                                <div class="training-certificate">
                                    <button type="button" class="training-certificate-button" data-bs-toggle="modal" data-bs-target="#certificateModal{{ $item->id }}" aria-label="View {{ $item->title }} certificate">
                                        <img src="{{ asset($item->image) }}" alt="{{ $item->title }} certificate">
                                    </button>
                                </div>
                                <div class="modal fade certificate-modal" id="certificateModal{{ $item->id }}" tabindex="-1" aria-label="{{ $item->title }} certificate" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-xl">
                                        <div class="modal-content">
                                            <button type="button" class="btn-close certificate-modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            <div class="certificate-modal-body">
                                                <img src="{{ asset($item->image) }}" alt="{{ $item->title }} certificate">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="training-certificate training-certificate-placeholder">
                                    <i class="bi bi-award"></i>
                                </div>
                            @endif
                            <div class="training-card-heading">
                                <h3>{{ $item->title }}</h3>
                                @if($trainingProvider)
                                    <span class="eyebrow">{{ $trainingProvider }}</span>
                                @elseif($trainingSubtitle)
                                    <span class="eyebrow">{{ $trainingSubtitle }}</span>
                                @endif
                                @if($trainingBatch)
                                    <span class="training-batch">{{ $trainingBatch }}</span>
                                @endif
                            </div>
                        </article>
                    </div>
                @empty
                    <p class="empty-state">Add training and certification from the admin panel.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="volunteer" class="section-pad soft-section">
        <div class="container">
            <div class="section-head">
                <h2>VOLUNTEER &amp; <em>COMMUNITY CONTRIBUTIONS</em></h2>
            </div>
            <div class="row g-3">
                @forelse($sections['volunteer']->sortByDesc(function ($item) {
                    preg_match('/((?:19|20)\d{2}(?:[–—-](?:19|20)\d{2})?)\s*$/u', (string) $item->subtitle, $dateMatch);

                    if (! isset($dateMatch[1])) {
                        return 0;
                    }

                    preg_match('/((?:19|20)\d{2})/u', $dateMatch[1], $startYear);

                    return isset($startYear[1]) ? (int) $startYear[1] : 0;
                })->values() as $item)
                    @php
                        $volunteerSubtitle = trim((string) $item->subtitle);
                        $volunteerDate = '';
                        $volunteerLocation = $volunteerSubtitle;

                        if (preg_match('/(?:[·—–]\s*)?((?:19|20)\d{2}(?:[–—-](?:19|20)\d{2})?)\s*$/u', $volunteerSubtitle, $dateMatch)) {
                            $volunteerDate = $dateMatch[1];
                            $volunteerLocation = trim(preg_replace('/(?:\s*[·—–]\s*)?(?:19|20)\d{2}(?:[–—-](?:19|20)\d{2})?\s*$/u', '', $volunteerSubtitle));
                        }
                        $volunteerLocationName = '';
                        $volunteerLocationDetail = '';

                        if (str_contains($volunteerLocation, ',')) {
                            [$volunteerLocationName, $volunteerLocationDetail] = array_map(
                                'trim',
                                explode(',', $volunteerLocation, 2)
                            );
                        } else {
                            $volunteerLocationName = $volunteerLocation;
                        }
                    @endphp
                    <div class="col-md-6 col-lg-3">
                        <article class="compact-card volunteer-card">
                            @if($item->image)
                                <div class="volunteer-cover">
                                    <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                                </div>
                            @else
                                <div class="volunteer-cover volunteer-cover-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                            @if($volunteerDate)
                                <small class="volunteer-card-date">{{ $volunteerDate }}</small>
                            @endif
                            <div class="volunteer-card-topline">
                                <h3>{{ $item->title }}</h3>
                            </div>
                            @if($volunteerLocationName)
                                <span class="eyebrow volunteer-subtitle">{{ $volunteerLocationName }}</span>
                            @endif
                            @if($volunteerLocationDetail)
                                <span class="eyebrow volunteer-location">{{ $volunteerLocationDetail }}</span>
                            @endif
                        </article>
                    </div>
                @empty
                    <p class="empty-state">Add volunteer and community contributions from the admin panel.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="projects" class="section-pad">
        <div class="container">
            <div class="section-head">
                <h2>Things I've <em>built recently.</em></h2>
            </div>
            <div class="row g-4">
                @forelse($sections['projects'] as $item)
                    <div class="col-md-6 col-lg-3">
                        <article class="project-card">
                            @if($item->image)
                                <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                            @else
                                <div class="project-placeholder"><i class="bi bi-window-stack"></i></div>
                            @endif
                            <div class="project-body">
                                <span class="eyebrow">{{ $item->subtitle }}</span>
                                <h3>{{ $item->title }}</h3>
                                <p>{{ $item->description }}</p>
                                <div class="tag-list">
                                    @foreach(($item->meta['tags'] ?? []) as $tag)
                                        <span>{{ $tag }}</span>
                                    @endforeach
                                </div>
                                <div class="project-links">
                                    @if($item->url)<a href="{{ $item->url }}" target="_blank" rel="noopener">Live project <i class="bi bi-arrow-up-right"></i></a>@endif
                                    @if($item->secondary_url)<a href="{{ $item->secondary_url }}" target="_blank" rel="noopener">GitHub <i class="bi bi-github"></i></a>@endif
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <p class="empty-state">Add projects from the admin panel.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="communication" class="section-pad soft-section">
        <div class="container">
            <div class="section-head">
                <h2>Clear, confident <em>communication.</em></h2>
            </div>
            <div class="row g-3">
                @forelse($sections['communication'] as $item)
                    <div class="col-md-6">
                        <article class="communication-card">
                            <i class="bi bi-chat-square-text"></i>
                            <div>
                                <h3>{{ $item->title }}</h3>
                                <p>{{ $item->description }}</p>
                            </div>
                        </article>
                    </div>
                @empty
                    <p class="empty-state">Add communication skills from the admin panel.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="interests" class="section-pad">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="section-head">
                        <h2>Life beyond <em>the keyboard.</em></h2>
                    </div>
                    <div class="hobby-grid">
                        @forelse($sections['hobbies'] as $item)
                            <article class="hobby-card">
                                <i class="bi bi-stars"></i>
                                <div><h3>{{ $item->title }}</h3><p>{{ $item->description }}</p></div>
                            </article>
                        @empty
                            <p class="empty-state">Add hobbies and interests from the admin panel.</p>
                        @endforelse
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="section-head">
                        <h2>Personal <em>details.</em></h2>
                    </div>
                    <div class="personal-grid">
                        @forelse($sections['personal'] as $item)
                            <div><small>{{ $item->title }}</small><strong>{{ $item->description }}</strong></div>
                        @empty
                            <p class="empty-state">Add personal information from the admin panel.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <h2>Have an idea? <em>Let's talk.</em></h2>
                    <p>Have a project, collaboration or opportunity in mind? Send a message and I'll get back to you soon.</p>
                    <div class="contact-details">
                        <a href="mailto:{{ $settings['email'] ?? 'abu.bakar.miaji@gmail.com' }}"><i class="bi bi-envelope"></i>{{ $settings['email'] ?? 'abu.bakar.miaji@gmail.com' }}</a>
                        <a href="tel:{{ $settings['phone'] ?? '' }}"><i class="bi bi-telephone"></i>{{ $settings['phone'] ?? '+880 1611820481' }}</a>
                    </div>
                </div>
                <div class="col-lg-7">
                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    <form class="contact-form" action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6"><label>Name</label><input name="name" value="{{ old('name') }}" required></div>
                            <div class="col-md-6"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
                            <div class="col-12"><label>Subject</label><input name="subject" value="{{ old('subject') }}" required></div>
                            <div class="col-12"><label>Message</label><textarea name="message" rows="5" required>{{ old('message') }}</textarea></div>
                            <div class="col-12"><button class="btn btn-brand" type="submit">Send message <i class="bi bi-arrow-up-right"></i></button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container d-flex justify-content-between align-items-center gap-3">
        <span>{{ $settings['site_name'] ?? 'MIAJI.' }}</span>
        <span>© {{ date('Y') }} All rights reserved.</span>
    </div>
</footer>
@endsection
