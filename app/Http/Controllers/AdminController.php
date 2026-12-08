<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\ContentItem;
use App\Models\SiteSetting;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $adminEmail = env('ADMIN_EMAIL');
        $adminPasswordHash = env('ADMIN_PASSWORD_HASH');

        if (
            $request->email === $adminEmail &&
            $adminPasswordHash &&
            Hash::check($request->password, $adminPasswordHash)
        ) {
            $request->session()->regenerate();

            $request->session()->put('admin_logged_in', true);

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid email or password.');
    }


    public function dashboard(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $totalMessages = \App\Models\ContactMessage::count();

        $recentMessages = \App\Models\ContactMessage::latest()
            ->take(5)
            ->get();

        $section = $request->query('section', 'profile');
        $allowedSections = ['profile', 'skills', 'education', 'experience', 'projects', 'services', 'training', 'communication', 'volunteer', 'hobbies', 'personal', 'address', 'declaration'];
        if (! in_array($section, $allowedSections, true)) $section = 'profile';
        $items = ContentItem::forSection($section)->get();
        $settings = SiteSetting::query()->pluck('value', 'key');

        return view('admin.dashboard', compact('totalMessages', 'recentMessages', 'items', 'section', 'settings'));
    }

    public function storeContent(Request $request)
    {
        if (! session('admin_logged_in')) return redirect()->route('admin.login');
        $data = $this->contentData($request);
        ContentItem::create($data);
        return redirect()->route('admin.dashboard', ['section' => $data['section']])->with('success', 'Content added successfully.');
    }

    public function updateContent(Request $request, ContentItem $content)
    {
        if (! session('admin_logged_in')) return redirect()->route('admin.login');
        $data = $this->contentData($request);
        $content->update($data);
        return redirect()->route('admin.dashboard', ['section' => $data['section']])->with('success', 'Content updated successfully.');
    }

    public function deleteContent(ContentItem $content)
    {
        if (! session('admin_logged_in')) return redirect()->route('admin.login');
        $section = $content->section;
        $content->delete();
        return redirect()->route('admin.dashboard', ['section' => $section])->with('success', 'Content deleted successfully.');
    }

    public function saveSettings(Request $request)
    {
        if (! session('admin_logged_in')) return redirect()->route('admin.login');
        $data = $request->validate([
            'site_name' => 'required|string|max:100', 'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50', 'location' => 'nullable|string|max:100',
            'social_github' => 'nullable|url|max:255', 'social_linkedin' => 'nullable|url|max:255',
            'social_facebook' => 'nullable|url|max:255', 'cv_url' => 'nullable|url|max:255',
        ]);
        foreach ($data as $key => $value) SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        return back()->with('success', 'Site settings saved successfully.');
    }

    private function contentData(Request $request): array
    {
        $validated = $request->validate([
            'section' => 'required|in:profile,skills,education,experience,projects,services,training,communication,volunteer,hobbies,personal,address,declaration',
            'title' => 'required|string|max:255', 'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:5000', 'icon' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:255', 'url' => 'nullable|url|max:255',
            'secondary_url' => 'nullable|url|max:255', 'sort_order' => 'nullable|integer|min:0',
            'is_visible' => 'nullable|boolean', 'meta' => 'nullable|json',
        ]);
        $validated['meta'] = filled($validated['meta'] ?? null) ? json_decode($validated['meta'], true) : null;
        $validated['is_visible'] = $request->boolean('is_visible');
        return $validated;
    }

    public function showMessage($id)
    {
        if (!session('admin_logged_in')) {
        return redirect()->route('admin.login');
        }

        $message = \App\Models\ContactMessage::findOrFail($id);

        return view('admin.message-details', compact('message'));
    }

    public function deleteMessage($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $message = \App\Models\ContactMessage::findOrFail($id);

        $message->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Message deleted successfully!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_logged_in');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'You have been logged out successfully.');
    }
    
 }
