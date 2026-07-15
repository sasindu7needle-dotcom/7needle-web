<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    private function getContactSubmissionsPath()
    {
        return storage_path('app/contact_submissions.json');
    }

    private function getCareerApplicationsPath()
    {
        return storage_path('app/career_applications.json');
    }

    /**
     * Initialize mock data if files do not exist.
     */
    private function initializeMockData()
    {
        $contactPath = $this->getContactSubmissionsPath();
        $careerPath = $this->getCareerApplicationsPath();

        // Create storage/app directory if it doesn't exist
        if (!File::exists(storage_path('app'))) {
            File::makeDirectory(storage_path('app'), 0755, true);
        }

        if (!File::exists($contactPath)) {
            $mockContacts = [
                [
                    'id' => 1,
                    'name' => 'Sarah Jenkins',
                    'email' => 's.jenkins@vanguardtech.io',
                    'company' => 'Vanguard Technologies',
                    'service' => 'AI & Machine Learning Consulting',
                    'budget' => '$50,000+',
                    'message' => 'We are seeking an external team of AI specialists to audit our existing customer onboarding workflow and integrate a tailored LLM agentic solution to automate ticket sorting and reply drafting. Our timeline is 2 months.',
                    'status' => 'New',
                    'created_at' => '2026-07-02 14:32:00'
                ],
                [
                    'id' => 2,
                    'name' => 'Alexander Wright',
                    'email' => 'awright@quantumscale.com',
                    'company' => 'Quantum Scale Inc.',
                    'service' => 'Enterprise Custom Software',
                    'budget' => '$25,000 - $50,000',
                    'message' => 'Looking to build a custom real-time analytics portal tracking logistics data across 4 warehouses. Needs to interface with our custom Oracle database and present a high-performance web dashboard with WebSockets.',
                    'status' => 'In Progress',
                    'created_at' => '2026-07-01 09:15:00'
                ],
                [
                    'id' => 3,
                    'name' => 'Maya Patel',
                    'email' => 'maya.patel@creativeaura.studio',
                    'company' => 'Creative Aura Studio',
                    'service' => 'UI/UX Design & Branding',
                    'budget' => 'Under $10,000',
                    'message' => 'Need high-fidelity Figma prototypes for a luxury hotel booking web application. We have wireframes ready; we need top-tier branding assets, interactive transitions, and developer handoff support.',
                    'status' => 'Reviewed',
                    'created_at' => '2026-06-30 17:45:00'
                ]
            ];
            File::put($contactPath, json_encode($mockContacts, JSON_PRETTY_PRINT));
        }

        if (!File::exists($careerPath)) {
            $mockCareers = [
                [
                    'id' => 1,
                    'name' => 'David Miller',
                    'email' => 'david.miller@ai-researcher.com',
                    'role' => 'ai',
                    'role_label' => 'AI / Machine Learning Engineer',
                    'portfolio' => 'https://github.com/dmiller-ai-labs',
                    'message' => 'I have 4+ years of academic and professional experience implementing custom RAG applications and fine-tuning small language models (e.g., Llama-3, Phi-3). I am extremely motivated by 7Needles recent case studies and would love to contribute to client projects.',
                    'status' => 'New',
                    'created_at' => '2026-07-02 11:20:00'
                ],
                [
                    'id' => 2,
                    'name' => 'Elena Rostova',
                    'email' => 'elena.rostova@codespace.dev',
                    'role' => 'fullstack',
                    'role_label' => 'Senior Full-Stack Engineer (Laravel & React)',
                    'portfolio' => 'https://elena-dev.codes',
                    'message' => 'Senior Engineer with 7 years of Laravel background. I build modern, reactive UIs with React/Inertia.js and write extremely optimized, clean PHP code. Attached is my personal website detailing my past production projects.',
                    'status' => 'Interviewing',
                    'created_at' => '2026-07-01 16:40:00'
                ],
                [
                    'id' => 3,
                    'name' => 'Hiroshi Tanaka',
                    'email' => 'h.tanaka@unitydev.net',
                    'role' => 'unity',
                    'role_label' => 'AR / VR Unity Developer',
                    'portfolio' => 'https://github.com/hiroshi-vrar-dev',
                    'message' => 'Unity developer specialized in spatial computing. I have worked extensively with OpenXR, MRTK, and Apple VisionOS development. Built immersive spatial layouts for engineering training simulators.',
                    'status' => 'Rejected',
                    'created_at' => '2026-06-29 10:05:00'
                ]
            ];
            File::put($careerPath, json_encode($mockCareers, JSON_PRETTY_PRINT));
        }
    }

    /**
     * Show Admin Login form.
     */
    public function showLogin()
    {
        if (Session::has('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    /**
     * Process Admin Login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $configUsername = config('services.admin.username');
        $configPassword = config('services.admin.password');

        if ($request->input('username') === $configUsername && $request->input('password') === $configPassword) {
            Session::put('admin_logged_in', true);
            return redirect()->route('admin.dashboard')->with('success', 'Logged in successfully.');
        }

        return redirect()->route('admin.login')
            ->withInput($request->only('username'))
            ->withErrors(['login_error' => 'Invalid username or password credentials. Please try again.']);
    }

    /**
     * Process Admin Logout.
     */
    public function logout()
    {
        Session::forget('admin_logged_in');
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    public function showDashboard()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }

        // Load Homepage settings
        $homepageSettings = [];
        $settingsPath = storage_path('app/homepage_settings.json');
        if (File::exists($settingsPath)) {
            $homepageSettings = json_decode(File::get($settingsPath), true) ?: [];
        }

        return view('admin.dashboard', compact('homepageSettings'));
    }

    public function saveHomepageSettings(Request $request)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'hero_title' => 'required|string',
            'hero_desc' => 'required|string',
            'hero_btn_text' => 'required|string',
            'hero_btn_link' => 'required|string',
            'about_title' => 'required|string',
            'about_desc' => 'required|string',
            'about_badge_number' => 'required|string',
            'about_badge_label' => 'required|string',
            'client_logos_title' => 'required|string',
            'hero_img_main' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'hero_img_small' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'about_img_left' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'about_img_right' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'remove_hero_img_main' => 'nullable|string',
            'remove_hero_img_small' => 'nullable|string',
            'remove_about_img_left' => 'nullable|string',
            'remove_about_img_right' => 'nullable|string',
            'existing_client_logos' => 'nullable|array',
            'existing_client_logos.*' => 'required|string',
            'new_client_logos' => 'nullable|array',
            'new_client_logos.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096'
        ]);

        $settingsPath = storage_path('app/homepage_settings.json');
        $settings = [];
        if (File::exists($settingsPath)) {
            $settings = json_decode(File::get($settingsPath), true) ?: [];
        }

        $settings['hero_title'] = $request->input('hero_title');
        $settings['hero_desc'] = $request->input('hero_desc');
        $settings['hero_btn_text'] = $request->input('hero_btn_text');
        $settings['hero_btn_link'] = $request->input('hero_btn_link');
        $settings['about_title'] = $request->input('about_title');
        $settings['about_desc'] = $request->input('about_desc');
        $settings['about_badge_number'] = $request->input('about_badge_number');
        $settings['about_badge_label'] = $request->input('about_badge_label');
        $settings['client_logos_title'] = $request->input('client_logos_title');

        // Handle Image Uploads
        $uploadFolder = 'uploads/homepage';
        $uploadPath = base_path($uploadFolder);

        // Ensure directory exists
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        if ($request->hasFile('hero_img_main')) {
            $file = $request->file('hero_img_main');
            $fileName = 'hero_main_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $settings['hero_img_main'] = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_hero_img_main') === '1') {
            if (!empty($settings['hero_img_main'])) {
                $oldPath = base_path($settings['hero_img_main']);
                if (File::exists($oldPath)) File::delete($oldPath);
            }
            unset($settings['hero_img_main']);
        }

        if ($request->hasFile('hero_img_small')) {
            $file = $request->file('hero_img_small');
            $fileName = 'hero_small_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $settings['hero_img_small'] = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_hero_img_small') === '1') {
            if (!empty($settings['hero_img_small'])) {
                $oldPath = base_path($settings['hero_img_small']);
                if (File::exists($oldPath)) File::delete($oldPath);
            }
            unset($settings['hero_img_small']);
        }

        if ($request->hasFile('about_img_left')) {
            $file = $request->file('about_img_left');
            $fileName = 'about_left_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $settings['about_img_left'] = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_about_img_left') === '1') {
            if (!empty($settings['about_img_left'])) {
                $oldPath = base_path($settings['about_img_left']);
                if (File::exists($oldPath)) File::delete($oldPath);
            }
            unset($settings['about_img_left']);
        }

        if ($request->hasFile('about_img_right')) {
            $file = $request->file('about_img_right');
            $fileName = 'about_right_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $settings['about_img_right'] = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_about_img_right') === '1') {
            if (!empty($settings['about_img_right'])) {
                $oldPath = base_path($settings['about_img_right']);
                if (File::exists($oldPath)) File::delete($oldPath);
            }
            unset($settings['about_img_right']);
        }

        // Process client logos array list
        $clientLogos = $request->input('existing_client_logos') ?: [];

        if ($request->hasFile('new_client_logos')) {
            foreach ($request->file('new_client_logos') as $file) {
                $fileName = 'client_logo_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move($uploadPath, $fileName);
                $clientLogos[] = '/' . $uploadFolder . '/' . $fileName;
            }
        }

        $settings['client_logos'] = $clientLogos;

        File::put($settingsPath, json_encode($settings, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Homepage settings saved successfully.']);
    }

    /**
     * Submit Contact Form (API).
     */
    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'service' => 'nullable|string',
            'budget' => 'nullable|string',
            'company' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $this->initializeMockData();
        $path = $this->getContactSubmissionsPath();
        $contacts = json_decode(File::get($path), true) ?: [];

        $newId = count($contacts) > 0 ? max(array_column($contacts, 'id')) + 1 : 1;

        $newContact = [
            'id' => $newId,
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'company' => $request->input('company') ?: 'N/A',
            'service' => $request->input('service') ?: 'N/A',
            'budget' => $request->input('budget') ?: 'N/A',
            'message' => $request->input('message'),
            'status' => 'New',
            'created_at' => now()->format('Y-m-d H:i:s'),
        ];

        $contacts[] = $newContact;
        File::put($path, json_encode($contacts, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Project inquiry submitted successfully.']);
    }

    /**
     * Submit Careers Form (API).
     */
    public function submitCareers(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role' => 'required|string',
            'portfolio' => 'required|url|max:255',
            'message' => 'required|string',
        ]);

        $this->initializeMockData();
        $path = $this->getCareerApplicationsPath();
        $careers = json_decode(File::get($path), true) ?: [];

        $newId = count($careers) > 0 ? max(array_column($careers, 'id')) + 1 : 1;

        $roleLabels = [
            'ai' => 'AI / Machine Learning Engineer',
            'fullstack' => 'Senior Full-Stack Engineer (Laravel & React)',
            'unity' => 'AR / VR Unity Developer',
            'other' => 'Other / General Application'
        ];
        $roleKey = $request->input('role');
        $roleLabel = $roleLabels[$roleKey] ?? 'Other / General Application';

        $newCareer = [
            'id' => $newId,
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'role' => $roleKey,
            'role_label' => $roleLabel,
            'portfolio' => $request->input('portfolio'),
            'message' => $request->input('message'),
            'status' => 'New',
            'created_at' => now()->format('Y-m-d H:i:s'),
        ];

        $careers[] = $newCareer;
        File::put($path, json_encode($careers, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Job application submitted successfully.']);
    }

    /**
     * Update Submission Status (API).
     */
    public function updateStatus(Request $request, $type, $id)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'status' => 'required|string'
        ]);

        $status = $request->input('status');

        if ($type === 'contact') {
            $path = $this->getContactSubmissionsPath();
        } elseif ($type === 'career') {
            $path = $this->getCareerApplicationsPath();
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid type'], 400);
        }

        if (!File::exists($path)) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }

        $items = json_decode(File::get($path), true) ?: [];
        $found = false;

        foreach ($items as &$item) {
            if ((int)$item['id'] === (int)$id) {
                $item['status'] = $status;
                $found = true;
                break;
            }
        }

        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Item not found'], 404);
        }

        File::put($path, json_encode($items, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
    }

    /**
     * Delete Submission (API).
     */
    public function deleteSubmission($type, $id)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        if ($type === 'contact') {
            $path = $this->getContactSubmissionsPath();
        } elseif ($type === 'career') {
            $path = $this->getCareerApplicationsPath();
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid type'], 400);
        }

        if (!File::exists($path)) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }

        $items = json_decode(File::get($path), true) ?: [];
        $originalCount = count($items);

        $items = array_values(array_filter($items, function ($item) use ($id) {
            return (int)$item['id'] !== (int)$id;
        }));

        if (count($items) === $originalCount) {
            return response()->json(['success' => false, 'message' => 'Item not found'], 404);
        }

        File::put($path, json_encode($items, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Item deleted successfully.']);
    }

    public function bulkDeleteSubmissions(Request $request, $type)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer'
        ]);

        $ids = array_map('intval', $request->input('ids'));

        if ($type === 'contact') {
            $path = $this->getContactSubmissionsPath();
        } elseif ($type === 'career') {
            $path = $this->getCareerApplicationsPath();
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid type'], 400);
        }

        if (!File::exists($path)) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }

        $items = json_decode(File::get($path), true) ?: [];
        $originalCount = count($items);

        $items = array_values(array_filter($items, function ($item) use ($ids) {
            return !in_array((int)$item['id'], $ids, true);
        }));

        File::put($path, json_encode($items, JSON_PRETTY_PRINT));

        $deletedCount = $originalCount - count($items);

        return response()->json([
            'success' => true, 
            'message' => "Successfully deleted {$deletedCount} applications."
        ]);
    }

    public function showCategories()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $data = $this->getCaseStudiesData();
        $categories = $data['categories'] ?? [];
        return view('admin.categories', compact('categories'));
    }

    public function showCaseStudies()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $data = $this->getCaseStudiesData();
        $categories = $data['categories'] ?? [];
        $caseStudies = $data['case_studies'] ?? [];
        return view('admin.case-studies', compact('categories', 'caseStudies'));
    }

    public function createCaseStudy()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $data = $this->getCaseStudiesData();
        $categories = $data['categories'] ?? [];
        return view('admin.case-study-form', compact('categories'));
    }

    public function editCaseStudy($id)
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $data = $this->getCaseStudiesData();
        $categories = $data['categories'] ?? [];
        $caseStudy = null;
        if (!empty($data['case_studies'])) {
            foreach ($data['case_studies'] as $cs) {
                if ($cs['id'] === $id) {
                    $caseStudy = $cs;
                    break;
                }
            }
        }
        if (!$caseStudy) {
            abort(404);
        }
        return view('admin.case-study-form', compact('categories', 'caseStudy'));
    }

    public function showClientFeedback()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $data = $this->getCaseStudiesData();
        $testimonials = $data['testimonials'] ?? [];
        $showTestimonials = (bool) ($data['show_testimonials'] ?? true);
        return view('admin.client-feedback', compact('testimonials', 'showTestimonials'));
    }

    private function getCaseStudiesPath()
    {
        return storage_path('app/case_studies.json');
    }

    private function getDefaultClientFeedback()
    {
        return [
            [
                'id' => 'fb_1',
                'name' => 'Sarah Jenkins',
                'role' => 'CTO, PropXpert',
                'quote' => '7Needle was instrumental in helping us rewrite our entire backend stack. Their engineering discipline and strategic insight saved us months of delay.',
                'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=face',
                'rating' => 5,
            ],
            [
                'id' => 'fb_2',
                'name' => 'Nadeesha Karalage',
                'role' => 'Founder, Karalage E-Learning',
                'quote' => "They didn't just build the portal - they helped us architect the streaming and WebRTC server infrastructure that handles 10k active learners simultaneously.",
                'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face',
                'rating' => 5,
            ],
            [
                'id' => 'fb_3',
                'name' => 'David Chen',
                'role' => 'Director of Infrastructure, Retail Group',
                'quote' => 'Our cloud migration was zero-downtime, on-time, and has already reduced our database and infrastructure bills by 60%. Highly recommend them.',
                'avatar_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face',
                'rating' => 5,
            ],
        ];
    }

    public function getCaseStudiesData()
    {
        $path = $this->getCaseStudiesPath();
        if (!File::exists($path)) {
            $defaultData = [
                'categories' => [
                    [
                        'slug' => 'development',
                        'name' => 'Development',
                        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="19" x2="12" y2="12" /><line x1="12" y1="12" x2="7" y2="7" /><polyline points="11 7 7 7 7 11" /><line x1="12" y1="12" x2="17" y2="7" /><polyline points="13 7 17 7 17 11" /><line x1="12" y1="12" x2="17" y2="17" /><polyline points="17 13 17 17 13 17" /></svg>',
                        'description' => "Software development is a constantly evolving field, essential for shaping today's digital world."
                    ],
                    [
                        'slug' => 'ecommerce',
                        'name' => 'E-Commerce',
                        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1" /><circle cx="20" cy="21" r="1" /><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" /><path d="M12 9h4M14 7v4" /></svg>',
                        'description' => "Modern e-commerce solutions built for seamless user journeys, high performance, and maximized conversions."
                    ],
                    [
                        'slug' => 'seo',
                        'name' => 'SEO',
                        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2" /><line x1="3" y1="9" x2="21" y2="9" /><circle cx="16" cy="14" r="2.5" /><path d="M16 11.5a2.5 2.5 0 0 1 0 5M13.5 14a2.5 2.5 0 0 1 5 0" /></svg>',
                        'description' => "Data-driven optimization strategies to scale organic search traffic, search visibility, and domain authority."
                    ],
                    [
                        'slug' => 'ai-ml',
                        'name' => 'AI / ML',
                        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" /><path d="M9 3v3M15 3v3M9 18v3M15 18v3M3 9h3M3 15h3M18 9h3M18 15h3M9 9h6v6H9z" /></svg>',
                        'description' => "Intelligent analytics, automation algorithms, computer vision pipelines, and deep neural model integrations."
                    ],
                    [
                        'slug' => 'ar-vr',
                        'name' => 'AR / VR',
                        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" /><polyline points="3.27 6.96 12 12.01 20.73 6.96" /><line x1="12" y1="22.08" x2="12" y2="12" /></svg>',
                        'description' => "Immersive spatial computing, virtual training modules, augmented reality overlays, and real-time interactive 3D simulations."
                    ]
                ],
                'case_studies' => [
                    [
                        'id' => 'cs_1',
                        'post_order' => 1,
                        'category_slug' => 'development',
                        'title' => 'PropXpert – Simplifying Property Management',
                        'description' => 'A custom property management portal streamlining tenant communications, maintenance tracking, rent payments, and operational reporting.',
                        'image_url' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop',
                        'metric' => '4× Faster Deployment',
                        'tags' => ['Laravel', 'React', 'TailwindCSS', 'AWS'],
                        'link' => '/contact'
                    ],
                    [
                        'id' => 'cs_2',
                        'post_order' => 2,
                        'category_slug' => 'development',
                        'title' => 'Developing a Custom E-Learning Platform for Nadeesha Karalage',
                        'description' => 'High-scalability digital learning environment offering live interactive classroom sessions, on-demand video streaming, and detailed progress metrics.',
                        'image_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=450&fit=crop',
                        'metric' => '10k+ Active Learners',
                        'tags' => ['React', 'Node.js', 'PostgreSQL', 'WebRTC'],
                        'link' => '/contact'
                    ],
                    [
                        'id' => 'cs_3',
                        'post_order' => 3,
                        'category_slug' => 'ecommerce',
                        'title' => 'Cloud Migration for Retail Leader',
                        'description' => 'Transitioned a legacy on-premise online store to a cloud-native, auto-scaling AWS architecture to handle peak traffic during global sales events.',
                        'image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=450&fit=crop',
                        'metric' => '60% Cost Reduction',
                        'tags' => ['AWS', 'Kubernetes', 'Terraform', 'Magento'],
                        'link' => '/contact'
                    ],
                    [
                        'id' => 'cs_4',
                        'post_order' => 4,
                        'category_slug' => 'ecommerce',
                        'title' => 'Global Bank Digital Transformation',
                        'description' => 'Modernized internal customer portals, digital checkout systems, and transactional processing mechanisms for multinational banking operations.',
                        'image_url' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?w=600&h=450&fit=crop',
                        'metric' => '$2M Revenue Impact',
                        'tags' => ['Next.js', 'Spring Boot', 'PostgreSQL', 'Docker'],
                        'link' => '/contact'
                    ],
                    [
                        'id' => 'cs_5',
                        'post_order' => 5,
                        'category_slug' => 'ai-ml',
                        'title' => 'AI-Powered Diagnostic Platform',
                        'description' => 'Designed an intelligent healthtech computer vision model capable of detecting skeletal anomalies in X-rays and MRI scans.',
                        'image_url' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=450&fit=crop',
                        'metric' => '94% Accuracy',
                        'tags' => ['Python', 'PyTorch', 'FastAPI', 'MongoDB'],
                        'link' => '/contact'
                    ],
                    [
                        'id' => 'cs_6',
                        'post_order' => 6,
                        'category_slug' => 'ai-ml',
                        'title' => 'Smart Factory & IoT Integration',
                        'description' => 'Constructed an end-to-end industrial IoT telemetry stream to monitor assembly lines and run predictive maintenance analytics.',
                        'image_url' => 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=600&h=450&fit=crop',
                        'metric' => '40% Efficiency Gain',
                        'tags' => ['C++', 'Python', 'TensorFlow', 'Azure IoT'],
                        'link' => '/contact'
                    ],
                    [
                        'id' => 'cs_7',
                        'post_order' => 7,
                        'category_slug' => 'seo',
                        'title' => 'Organic Growth SEO Campaign',
                        'description' => 'Re-architected site hierarchies, enhanced core web vitals, and developed targeted keyword campaigns for a prominent travel portal.',
                        'image_url' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?w=600&h=450&fit=crop',
                        'metric' => '+320% Organic Traffic',
                        'tags' => ['Next.js', 'Semrush', 'Analytics', 'SSG'],
                        'link' => '/contact'
                    ],
                    [
                        'id' => 'cs_8',
                        'post_order' => 8,
                        'category_slug' => 'ar-vr',
                        'title' => 'AR Training Suite for Telecom',
                        'description' => 'Created immersive training manuals enabling on-site technicians to learn fiber optics assembly using interactive spatial headsets.',
                        'image_url' => 'https://images.unsplash.com/photo-1592478411213-6153e4ebc07d?w=600&h=450&fit=crop',
                        'metric' => '35% Faster Onboarding',
                        'tags' => ['Unity', 'C#', 'OpenXR', 'VisionOS'],
                        'link' => '/contact'
                    ],
                    [
                        'id' => 'cs_9',
                        'post_order' => 9,
                        'category_slug' => 'development',
                        'title' => 'SaaS Dashboard Redesign',
                        'description' => 'Redesigned the complex interface of an enterprise marketing intelligence platform to improve user activation metrics.',
                        'image_url' => 'https://images.unsplash.com/photo-1581291518633-83b4ebd1d83e?w=600&h=450&fit=crop',
                        'metric' => '78% Retention Uplift',
                        'tags' => ['Vue.js', 'TailwindCSS', 'Node.js', 'Figma'],
                        'link' => '/contact'
                    ]
                ],
                'show_testimonials' => true,
                'testimonials' => $this->getDefaultClientFeedback(),
            ];
            File::put($path, json_encode($defaultData, JSON_PRETTY_PRINT));
            return $defaultData;
        }
        $data = json_decode(File::get($path), true) ?: ['categories' => [], 'case_studies' => []];
        $shouldPersist = false;

        if (!isset($data['case_studies']) || !is_array($data['case_studies'])) {
            $data['case_studies'] = [];
            $shouldPersist = true;
        }

        foreach ($data['case_studies'] as $index => &$caseStudy) {
            if (!isset($caseStudy['post_order']) || !is_numeric($caseStudy['post_order'])) {
                $caseStudy['post_order'] = $index + 1;
                $shouldPersist = true;
            } else {
                $caseStudy['post_order'] = (int) $caseStudy['post_order'];
            }
        }
        unset($caseStudy);

        usort($data['case_studies'], function ($a, $b) {
            $orderCompare = ((int) ($b['post_order'] ?? 0)) <=> ((int) ($a['post_order'] ?? 0));
            if ($orderCompare !== 0) {
                return $orderCompare;
            }

            return strcmp((string) ($a['title'] ?? ''), (string) ($b['title'] ?? ''));
        });

        if (!isset($data['testimonials']) || !is_array($data['testimonials'])) {
            $data['testimonials'] = $this->getDefaultClientFeedback();
            $shouldPersist = true;
        }
        if (!array_key_exists('show_testimonials', $data)) {
            $data['show_testimonials'] = true;
            $shouldPersist = true;
        }

        if ($shouldPersist) {
            File::put($path, json_encode($data, JSON_PRETTY_PRINT));
        }

        return $data;
    }

    public function saveCategory(Request $request)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'slug' => 'nullable|string',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string',
        ]);

        $data = $this->getCaseStudiesData();
        $categories = $data['categories'] ?? [];

        $name = $request->input('name');
        $description = $request->input('description');
        $icon = $request->input('icon');
        
        $inputSlug = $request->input('slug');
        $isEdit = !empty($inputSlug);

        // Generate slug if new
        $slug = $isEdit ? $inputSlug : strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        // Clean slug
        $slug = trim($slug, '-');

        // Check uniqueness if new
        if (!$isEdit) {
            foreach ($categories as $cat) {
                if ($cat['slug'] === $slug) {
                    $slug .= '-' . time();
                    break;
                }
            }
        }

        $updatedCat = [
            'slug' => $slug,
            'name' => $name,
            'description' => $description,
            'icon' => $icon
        ];

        $found = false;
        if ($isEdit) {
            foreach ($categories as $index => $cat) {
                if ($cat['slug'] === $slug) {
                    $categories[$index] = $updatedCat;
                    $found = true;
                    break;
                }
            }
        }

        if (!$found) {
            $categories[] = $updatedCat;
        }

        $data['categories'] = $categories;
        File::put($this->getCaseStudiesPath(), json_encode($data, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Category saved successfully.']);
    }

    public function deleteCategory($slug)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $data = $this->getCaseStudiesData();
        $categories = $data['categories'] ?? [];
        $caseStudies = $data['case_studies'] ?? [];

        $newCategories = array_values(array_filter($categories, function ($cat) use ($slug) {
            return $cat['slug'] !== $slug;
        }));

        // Delete case studies images under this category first
        foreach ($caseStudies as $cs) {
            if ($cs['category_slug'] === $slug) {
                $img = $cs['image_url'] ?? '';
                if (!empty($img) && str_starts_with($img, '/uploads/')) {
                    $filePath = base_path($img);
                    if (File::exists($filePath)) {
                        File::delete($filePath);
                    }
                }
                // Delete sub-images
                $subImgs = $cs['sub_images'] ?? [];
                foreach ($subImgs as $subImg) {
                    if (!empty($subImg) && str_starts_with($subImg, '/uploads/')) {
                        $filePath = base_path($subImg);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                }
            }
        }

        $newCaseStudies = array_values(array_filter($caseStudies, function ($cs) use ($slug) {
            return $cs['category_slug'] !== $slug;
        }));

        $data['categories'] = $newCategories;
        $data['case_studies'] = $newCaseStudies;
        File::put($this->getCaseStudiesPath(), json_encode($data, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Category and its case studies deleted successfully.']);
    }

    public function saveCaseStudy(Request $request)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'id' => 'nullable|string',
            'category_slug' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'full_details' => 'nullable|string',
            'post_order' => 'nullable|integer|min:1',
            'metric' => 'nullable|string|max:255',
            'tags' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'image_url' => 'nullable|string',
            'remove_image' => 'nullable|string',
            'link' => 'nullable|string',
            'show_link' => 'nullable|string',
            'sub_image_configs' => 'nullable|string'
        ]);

        $data = $this->getCaseStudiesData();
        $caseStudies = $data['case_studies'] ?? [];

        $id = $request->input('id');
        $isEdit = !empty($id);
        if (!$isEdit) {
            $id = 'cs_' . uniqid() . '_' . time();
        }

        $title = $request->input('title');
        $description = $request->input('description');
        $postOrder = $request->filled('post_order')
            ? (int) $request->input('post_order')
            : count($caseStudies) + 1;
        $metric = $request->input('metric') ?: '';
        $categorySlug = $request->input('category_slug');
        $link = $request->input('link') ?: '';
        $showLink = $request->has('show_link') && $request->input('show_link') === '1';

        // Parse tags
        $tagsString = $request->input('tags');
        $tags = array_filter(array_map('trim', explode(',', $tagsString)));

        // Handle Image Upload or Removal
        $defaultCsImg = 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop';
        $imageUrl = $request->input('image_url') ?: $defaultCsImg;
        if ($request->hasFile('image')) {
            // Delete old image first if it is local
            if (!empty($imageUrl) && str_starts_with($imageUrl, '/uploads/')) {
                $oldPath = base_path($imageUrl);
                if (File::exists($oldPath)) File::delete($oldPath);
            }

            $file = $request->file('image');
            $uploadFolder = 'uploads/case-studies';
            $uploadPath = base_path($uploadFolder);

            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            $fileName = 'cs_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $imageUrl = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_image') === '1') {
            // Delete old uploaded file if it was custom local file
            if (!empty($imageUrl) && str_starts_with($imageUrl, '/uploads/')) {
                $oldPath = base_path($imageUrl);
                if (File::exists($oldPath)) File::delete($oldPath);
            }
            $imageUrl = $defaultCsImg;
        }

        // Handle Sub-images
        $oldSubImages = [];
        if ($isEdit) {
            foreach ($caseStudies as $cs) {
                if ($cs['id'] === $id) {
                    $oldSubImages = $cs['sub_images'] ?? [];
                    break;
                }
            }
        }

        $newSubImages = [];
        $configs = [];
        if ($request->filled('sub_image_configs')) {
            $configs = json_decode($request->input('sub_image_configs'), true) ?: [];
        }

        foreach ($configs as $cfg) {
            if ($cfg['type'] === 'existing') {
                $newSubImages[] = $cfg['url'];
            } elseif ($cfg['type'] === 'changed') {
                if ($request->hasFile($cfg['file_key'])) {
                    // Delete the old sub-image if it is local
                    $oldUrl = $cfg['url'] ?? '';
                    if (!empty($oldUrl) && str_starts_with($oldUrl, '/uploads/')) {
                        $oldPath = base_path($oldUrl);
                        if (File::exists($oldPath)) {
                            File::delete($oldPath);
                        }
                    }

                    $file = $request->file($cfg['file_key']);
                    $uploadFolder = 'uploads/case-studies';
                    $uploadPath = base_path($uploadFolder);

                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }

                    $fileName = 'cs_sub_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $file->move($uploadPath, $fileName);
                    $newSubImages[] = '/' . $uploadFolder . '/' . $fileName;
                } else {
                    $newSubImages[] = $cfg['url'] ?? '';
                }
            } elseif ($cfg['type'] === 'new') {
                if ($request->hasFile($cfg['file_key'])) {
                    $file = $request->file($cfg['file_key']);
                    $uploadFolder = 'uploads/case-studies';
                    $uploadPath = base_path($uploadFolder);

                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }

                    $fileName = 'cs_sub_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $file->move($uploadPath, $fileName);
                    $newSubImages[] = '/' . $uploadFolder . '/' . $fileName;
                }
            }
        }

        // Clean up any deleted sub-images from disk
        $deletedSubImages = array_diff($oldSubImages, $newSubImages);
        foreach ($deletedSubImages as $delImg) {
            if (!empty($delImg) && str_starts_with($delImg, '/uploads/')) {
                $delPath = base_path($delImg);
                if (File::exists($delPath)) {
                    File::delete($delPath);
                }
            }
        }

        $updatedCS = [
            'id' => $id,
            'post_order' => $postOrder,
            'category_slug' => $categorySlug,
            'title' => $title,
            'description' => $description,
            'full_details' => $request->input('full_details') ?: '',
            'image_url' => $imageUrl,
            'metric' => $metric,
            'tags' => array_values($tags),
            'link' => $link,
            'show_link' => $showLink,
            'sub_images' => $newSubImages
        ];

        $found = false;
        if ($isEdit) {
            foreach ($caseStudies as $index => $cs) {
                if ($cs['id'] === $id) {
                    $caseStudies[$index] = $updatedCS;
                    $found = true;
                    break;
                }
            }
        }

        if (!$found) {
            $caseStudies[] = $updatedCS;
        }

        usort($caseStudies, function ($a, $b) {
            $orderCompare = ((int) ($b['post_order'] ?? 0)) <=> ((int) ($a['post_order'] ?? 0));
            if ($orderCompare !== 0) {
                return $orderCompare;
            }

            return strcmp((string) ($a['title'] ?? ''), (string) ($b['title'] ?? ''));
        });

        $data['case_studies'] = $caseStudies;
        File::put($this->getCaseStudiesPath(), json_encode($data, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Case study saved successfully.']);
    }

    public function deleteCaseStudy($id)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $data = $this->getCaseStudiesData();
        $caseStudies = $data['case_studies'] ?? [];

        // Delete case study image file if it is local
        foreach ($caseStudies as $cs) {
            if ($cs['id'] === $id) {
                $img = $cs['image_url'] ?? '';
                if (!empty($img) && str_starts_with($img, '/uploads/')) {
                    $filePath = base_path($img);
                    if (File::exists($filePath)) {
                        File::delete($filePath);
                    }
                }
                // Delete sub-images
                $subImgs = $cs['sub_images'] ?? [];
                foreach ($subImgs as $subImg) {
                    if (!empty($subImg) && str_starts_with($subImg, '/uploads/')) {
                        $filePath = base_path($subImg);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                }
                break;
            }
        }

        $newCaseStudies = array_values(array_filter($caseStudies, function ($cs) use ($id) {
            return $cs['id'] !== $id;
        }));

        $data['case_studies'] = $newCaseStudies;
        File::put($this->getCaseStudiesPath(), json_encode($data, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Case study deleted successfully.']);
    }

    public function saveClientFeedbackSettings(Request $request)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'show_testimonials' => 'required|boolean',
        ]);

        $data = $this->getCaseStudiesData();
        $data['show_testimonials'] = $request->boolean('show_testimonials');
        File::put($this->getCaseStudiesPath(), json_encode($data, JSON_PRETTY_PRINT));

        return response()->json([
            'success' => true,
            'message' => $data['show_testimonials']
                ? 'Client feedback section is now visible.'
                : 'Client feedback section is now hidden.',
        ]);
    }

    public function saveClientFeedback(Request $request)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'id' => 'nullable|string',
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'quote' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'avatar_url' => 'nullable|string',
            'remove_avatar' => 'nullable|string',
        ]);

        $data = $this->getCaseStudiesData();
        $testimonials = $data['testimonials'] ?? [];

        $id = $request->input('id');
        $isEdit = !empty($id);
        if (!$isEdit) {
            $id = 'fb_' . uniqid() . '_' . time();
        }

        $defaultAvatar = 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=face';
        $avatarUrl = $request->input('avatar_url') ?: $defaultAvatar;

        if ($request->hasFile('avatar')) {
            // Delete old avatar first if it is local
            if (!empty($avatarUrl) && str_starts_with($avatarUrl, '/uploads/')) {
                $oldPath = base_path($avatarUrl);
                if (File::exists($oldPath)) File::delete($oldPath);
            }

            $file = $request->file('avatar');
            $uploadFolder = 'uploads/client-feedback';
            $uploadPath = base_path($uploadFolder);

            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            $fileName = 'feedback_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $avatarUrl = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_avatar') === '1') {
            if (!empty($avatarUrl) && str_starts_with($avatarUrl, '/uploads/')) {
                $oldPath = base_path($avatarUrl);
                if (File::exists($oldPath)) File::delete($oldPath);
            }
            $avatarUrl = $defaultAvatar;
        }

        $updatedFeedback = [
            'id' => $id,
            'name' => $request->input('name'),
            'role' => $request->input('role'),
            'quote' => $request->input('quote'),
            'avatar_url' => $avatarUrl,
            'rating' => (int) $request->input('rating'),
        ];

        $found = false;
        if ($isEdit) {
            foreach ($testimonials as $index => $testimonial) {
                if ($testimonial['id'] === $id) {
                    $testimonials[$index] = $updatedFeedback;
                    $found = true;
                    break;
                }
            }
        }

        if (!$found) {
            $testimonials[] = $updatedFeedback;
        }

        $data['testimonials'] = $testimonials;
        File::put($this->getCaseStudiesPath(), json_encode($data, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Client feedback saved successfully.']);
    }

    public function deleteClientFeedback($id)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $data = $this->getCaseStudiesData();
        $testimonials = $data['testimonials'] ?? [];

        // Delete testimonial avatar file if it is local
        foreach ($testimonials as $testimonial) {
            if ($testimonial['id'] === $id) {
                $avatar = $testimonial['avatar_url'] ?? '';
                if (!empty($avatar) && str_starts_with($avatar, '/uploads/')) {
                    $filePath = base_path($avatar);
                    if (File::exists($filePath)) {
                        File::delete($filePath);
                    }
                }
                break;
            }
        }

        $newTestimonials = array_values(array_filter($testimonials, function ($testimonial) use ($id) {
            return $testimonial['id'] !== $id;
        }));

        $data['testimonials'] = $newTestimonials;
        File::put($this->getCaseStudiesPath(), json_encode($data, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Client feedback deleted successfully.']);
    }

    private function getPageSettingsPath($page)
    {
        return storage_path('app/' . $page . '_settings.json');
    }

    public function getPageSettings($page)
    {
        $defaults = $this->getDefaultPageSettings($page);
        $path = $this->getPageSettingsPath($page);

        if (!File::exists($path)) {
            return $defaults;
        }

        $saved = json_decode(File::get($path), true) ?: [];
        
        foreach (['values', 'team', 'services', 'jobs', 'articles'] as $listField) {
            if (array_key_exists($listField, $saved)) {
                unset($defaults[$listField]);
            }
        }

        return array_replace_recursive($defaults, $saved);
    }

    private function getDefaultPageSettings($page)
    {
        $defaults = [
            'about' => [
                'hero_label' => 'WHO WE ARE',
                'hero_title' => 'We Are Builders, Thinkers & Innovators',
                'hero_desc' => 'At 7Needle, we design, engineer, and optimize high-tech business solutions that propel companies forward in a digital-first economy.',
                'stat_one_number' => '3+',
                'stat_one_label' => 'Years of Excellence',
                'stat_two_number' => '50+',
                'stat_two_label' => 'Projects Completed',
                'philosophy_label' => 'OUR PHILOSOPHY',
                'philosophy_title' => 'Fusing Strategy With Pure Technical Execution',
                'philosophy_body_one' => 'At 7Needle, we work differently. We partner directly with our clients to fuse marketing strategy, AI-assisted creative, and pixel-perfect engineering into one connected process, instead of three disconnected ones.',
                'philosophy_body_two' => "From AI-generated campaign visuals to custom Laravel built to convert, we've spent years helping brands launch faster, market smarter, and scale infrastructure that holds up under real traffic - not just demo traffic.",
                'cta_title' => 'Ready to Transform Your Operations?',
                'cta_desc' => 'Contact our consultants today. We will run an audit on your software stack and draft a custom development plan for your business.',
                'cta_button_text' => 'Schedule A Consultation',
                'cta_button_link' => '/contact',
                'values_label' => 'OUR FOUNDATION',
                'values_title' => 'Core Values We Hold Close',
                'values_desc' => 'These values define how we treat our clients, how we design software, and how we interact as a global team.',
                'values' => [
                    [
                        'title' => 'Integrity',
                        'desc' => 'We build secure systems, maintain transparent billing practices, and offer realistic scopes and deliverables.',
                        'icon' => 'dollar'
                    ],
                    [
                        'title' => 'Innovation',
                        'desc' => 'From advanced machine learning agents to immersive AR/VR spatial interfaces, we continuously integrate emerging tech.',
                        'icon' => 'bolt'
                    ],
                    [
                        'title' => 'Collaboration',
                        'desc' => 'We work in lockstep with internal teams, fostering transparent timelines and maintaining high communications standards.',
                        'icon' => 'users'
                    ],
                    [
                        'title' => 'Precision',
                        'desc' => 'We write clean, well-tested code and architect highly scalable, robust database systems that stand the test of time.',
                        'icon' => 'shield'
                    ]
                ],
                'team_label' => 'THE BRAINS',
                'team_title' => 'Our Leadership Team',
                'team_desc' => 'Driven by industry professionals with decades of cumulative experience in web engineering, AI strategy, and spatial systems design.',
                'team' => [
                    [
                        'name' => 'Nadeesha Karalage',
                        'role' => 'Founder & CEO',
                        'desc' => 'Visionary developer and tech strategist driving the company towards next-generation software development and learning ecosystems.',
                        'img' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=400&fit=crop&crop=face'
                    ],
                    [
                        'name' => 'Sarah Jenkins',
                        'role' => 'CTO & Co-Founder',
                        'desc' => 'Enterprise systems architect and scalability expert who designs robust high-throughput database systems and web server integrations.',
                        'img' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&h=400&fit=crop&crop=face'
                    ],
                    [
                        'name' => 'Marcus Rivera',
                        'role' => 'Head of AI & ML',
                        'desc' => 'Leading our smart solutions team, deploying neural architectures, machine learning inference pipelines, and generative agent frameworks.',
                        'img' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face'
                    ],
                    [
                        'name' => 'Emily Watson',
                        'role' => 'Head of UX & UI Design',
                        'desc' => 'Ensuring all applications, dashboards, and digital user portals offer beautiful interface aesthetics and smooth, intuitive client journeys.',
                        'img' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&h=400&fit=crop&crop=face'
                    ]
                ]
            ],
            'services' => [
                'hero_label' => 'WHAT WE DO',
                'hero_title' => 'End-to-End Digital Capabilities',
                'hero_desc' => 'We design, build, and optimize high-tech business applications and campaigns that convert visitors, scale traffic, and automate operations.',
                'stat_one_number' => '10+',
                'stat_one_label' => 'Specializations',
                'stat_two_number' => '100%',
                'stat_two_label' => 'Dedicated Execution',
                'services' => [
                    ['title' => 'AI Development', 'description' => 'Building smart solutions, machine learning models, and GenAI integrations.', 'icon' => 'cpu'],
                    ['title' => 'AR/VR Development', 'description' => 'Creating immersive AR and VR experiences for all industries.', 'icon' => 'box'],
                    ['title' => 'Website Development', 'description' => 'Comprehensive website development solutions for businesses of all sizes.', 'icon' => 'monitor'],
                    ['title' => 'UX & UI Design', 'description' => 'Crafting intuitive user experiences with expert design and consulting.', 'icon' => 'layout'],
                    ['title' => 'Software Development', 'description' => 'Custom software development to address your unique business needs.', 'icon' => 'code'],
                    ['title' => 'E-Commerce Development', 'description' => 'Comprehensive e-commerce development to boost your online sales.', 'icon' => 'shopping-cart'],
                    ['title' => 'Search Engine Optimization', 'description' => 'Boost your online visibility with expert search engine optimization (SEO).', 'icon' => 'search'],
                    ['title' => 'Maintenance and Support', 'description' => 'Consistent maintenance to ensure your website and software perform at their best.', 'icon' => 'settings'],
                    ['title' => 'Game Development', 'description' => 'Developing engaging, interactive games for multiple platforms.', 'icon' => 'gamepad'],
                    ['title' => 'Solution Consultancy', 'description' => 'Expert consultation for website development and digital strategy.', 'icon' => 'briefcase'],
                ],
                'cta_title' => 'Looking for a Customized Tech Solution?',
                'cta_desc' => 'Our consulting team can structure a custom development pipeline or SEO campaign suited to your business scale and budget.',
                'cta_button_text' => 'Get In Touch',
                'cta_button_link' => '/contact',
            ],
            'careers' => [
                'hero_label' => "WE'RE HIRING",
                'hero_title' => 'Shape the Future of Digital Innovation',
                'hero_desc' => 'We are a team of developers, designers, and creatives. We prioritize deep focus, clear ownership, and pixel-perfect technical execution.',
                'stat_one_number' => '3+',
                'stat_one_label' => 'Years of Excellence',
                'stat_two_number' => '50+',
                'stat_two_label' => 'Projects Completed',
                'culture_label' => 'OUR CULTURE',
                'culture_title' => 'Why Join the 7Needle Team?',
                'culture_desc' => 'We believe in high autonomy, clean engineering, and eliminating unnecessary overhead so you can focus on building outstanding products.',
                'jobs_label' => 'OPENINGS',
                'jobs_title' => 'Active Open Positions',
                'jobs_desc' => 'Explore our current opportunities and apply to join our global engineering and design team.',
                'jobs' => [
                    ['role' => 'ai', 'title' => 'AI / Machine Learning Engineer', 'type' => 'Full-time', 'location' => 'Colombo, Sri Lanka', 'salary' => '$90k - $130k / year', 'description' => 'Design and deploy high-performance LLM agents, implement custom GenAI integrations, and build scalable machine learning inference pipelines.', 'tags' => 'Python, PyTorch, LangChain, AWS'],
                    ['role' => 'fullstack', 'title' => 'Senior Full-Stack Engineer (Laravel & React)', 'type' => 'Full-time', 'location' => 'Colombo, Sri Lanka', 'salary' => '$85k - $120k / year', 'description' => 'Lead the development of scalable SaaS architectures, secure API integrations, and robust database systems while creating smooth reactive user interfaces.', 'tags' => 'Laravel, React, Vite, MySQL'],
                    ['role' => 'unity', 'title' => 'AR / VR Unity Developer', 'type' => 'Full-time', 'location' => 'Colombo, Sri Lanka', 'salary' => '$90k - $125k / year', 'description' => 'Create cutting-edge immersive spatial computing experiences, design virtual twins, and develop interactive training solutions on multiple platforms.', 'tags' => 'Unity, C#, OpenXR, VisionOS'],
                ],
                'application_label' => 'JOIN US',
                'application_title' => 'Apply Today',
                'application_desc' => 'Ready to move the needle with us? Fill out the form and submit your application. Our recruitment team reviews every single profile and will get back to you within 3 business days.',
            ],
            'news' => [
                'hero_label' => 'UPDATES & INSIGHTS',
                'hero_title' => 'Latest News',
                'hero_desc' => 'Practical advice, deep-dives into emerging tech, and architectural insights written by our engineering and digital consulting teams.',
                'stat_one_number' => '8+',
                'stat_one_label' => 'Articles Published',
                'stat_two_number' => '5+',
                'stat_two_label' => 'Contributors',
                'articles' => [
                    ['title' => "What We've Learned Running GenAI in Production for a Year", 'description' => 'A candid review of token latency, LLM routing strategies, fallback models, database vector performance, and the real costs of serving AI-assisted workflows at scale for enterprise clients.', 'author' => 'Sarah Chen', 'date' => 'Jun 12, 2026', 'read_time' => '5 min read', 'image_url' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop'],
                    ['title' => 'Why We Ditched Our Single Cloud Provider (And What We Learned)', 'description' => "How migrating to a multi-cloud system improved reliability, but introduced latency and complex data sync challenges we didn't expect.", 'author' => 'Marcus Rivera', 'date' => 'Jun 8, 2026', 'read_time' => '7 min read', 'image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=400&fit=crop'],
                    ['title' => 'Digital Transformation: A Realistic Guide for Mid-Sized Companies', 'description' => 'Ditch the consulting speak. Here is a practical roadmap to auditing legacy infrastructure and planning incremental software upgrades.', 'author' => 'James Okonkwo', 'date' => 'Jun 3, 2026', 'read_time' => '6 min read', 'image_url' => 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=600&h=400&fit=crop'],
                ],
            ],
            'contact' => [
                'hero_label' => 'GET IN TOUCH',
                'hero_title' => "Let's Build Something Great Together",
                'hero_desc' => "Have a project inquiry, a technical challenge, or looking for strategic tech guidance? Drop us a line and let's coordinate.",
                'stat_one_number' => '24h',
                'stat_one_label' => 'Average Response Time',
                'stat_two_number' => '100%',
                'stat_two_label' => 'Technical Integrity',
                'info_title' => 'Headquarters',
                'info_desc' => 'Visit our offices or connect with us directly via phone or email.',
                'address' => '93, Kinsey Rd, Colombo 08, Sri Lanka',
                'email' => 'info@7needle.com',
                'phone' => '+94 77 306 7773',
                'weekday_hours' => '9:00 AM - 5:00 PM',
                'weekend_hours' => 'Closed',
                'map_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.796328362677!2d79.8747704!3d6.9147565!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2593a55e07d3b%3A0xbc50b07725ecdfab!2s7+Needle+(Pvt)+Ltd!5e0!3m2!1sen!2slk!4v1710000000000!5m2!1sen!2slk',
                'form_title' => 'Project Inquiry Form',
                'form_desc' => 'Fill out this form and a consultant will review your query and provide a project overview.',
                'success_title' => 'Inquiry Submitted!',
                'success_desc' => 'Thank you for reaching out to 7Needle. We have received your project details and scheduled them for review. One of our technical directors will get in touch with you within 24 hours.',
            ],
        ];

        return $defaults[$page] ?? [];
    }

    private function requireAdmin()
    {
        return Session::has('admin_logged_in');
    }

    private function savePageSettings($page, array $settings)
    {
        if (!File::exists(storage_path('app'))) {
            File::makeDirectory(storage_path('app'), 0755, true);
        }

        File::put($this->getPageSettingsPath($page), json_encode($settings, JSON_PRETTY_PRINT));
    }

    private function parsePipeRows($rows, array $keys)
    {
        $items = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $rows) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $line));
            $item = [];
            foreach ($keys as $index => $key) {
                $item[$key] = $parts[$index] ?? '';
            }
            $items[] = $item;
        }

        return $items;
    }

    private function pipeRows(array $items, array $keys)
    {
        return implode("\n", array_map(function ($item) use ($keys) {
            return implode(' | ', array_map(function ($key) use ($item) {
                return $item[$key] ?? '';
            }, $keys));
        }, $items));
    }

    public function showAbout()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $settings = $this->getPageSettings('about');
        return view('admin.about', compact('settings'));
    }

    public function showServices()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $settings = $this->getPageSettings('services');
        return view('admin.services', compact('settings'));
    }

    public function showCareers()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $settings = $this->getPageSettings('careers');
        return view('admin.careers', compact('settings'));
    }

    public function showCareersApplications()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $this->initializeMockData();
        $settings = $this->getPageSettings('careers');
        
        $applicationsPath = $this->getCareerApplicationsPath();
        $applications = [];
        if (File::exists($applicationsPath)) {
            $applications = json_decode(File::get($applicationsPath), true) ?: [];
        }

        return view('admin.careers-applications', compact('settings', 'applications'));
    }

    public function showNews()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $settings = $this->getPageSettings('news');
        return view('admin.news', compact('settings'));
    }

    public function showContact()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $settings = $this->getPageSettings('contact');
        return view('admin.contact', compact('settings'));
    }

    public function saveAboutSettings(Request $request)
    {
        if (!$this->requireAdmin()) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }

        $request->validate([
            'hero_label' => 'required|string',
            'hero_title' => 'required|string',
            'hero_desc' => 'required|string',
            'stat_one_number' => 'required|string',
            'stat_one_label' => 'required|string',
            'stat_two_number' => 'required|string',
            'stat_two_label' => 'required|string',
            'philosophy_label' => 'required|string',
            'philosophy_title' => 'required|string',
            'philosophy_body_one' => 'required|string',
            'philosophy_body_two' => 'required|string',
            'cta_title' => 'required|string',
            'cta_desc' => 'required|string',
            'cta_button_text' => 'required|string',
            'cta_button_link' => 'required|string',
            'about_img_left' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'about_img_right' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'remove_about_img_left' => 'nullable|string',
            'remove_about_img_right' => 'nullable|string',
            
            'values_label' => 'required|string',
            'values_title' => 'required|string',
            'values_desc' => 'required|string',
            'values' => 'nullable|array',
            'values.*.title' => 'required|string',
            'values.*.desc' => 'required|string',
            'values.*.icon' => 'required|string',
            
            'team_label' => 'required|string',
            'team_title' => 'required|string',
            'team_desc' => 'required|string',
            'team' => 'nullable|array',
            'team.*.name' => 'required|string',
            'team.*.role' => 'required|string',
            'team.*.desc' => 'required|string',
            'team.*.linkedin' => 'nullable|string',
            'team_photos' => 'nullable|array',
            'team_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
        ]);

        $settings = $this->getPageSettings('about');

        // Update text fields
        $settings['hero_label'] = $request->input('hero_label');
        $settings['hero_title'] = $request->input('hero_title');
        $settings['hero_desc'] = $request->input('hero_desc');
        $settings['stat_one_number'] = $request->input('stat_one_number');
        $settings['stat_one_label'] = $request->input('stat_one_label');
        $settings['stat_two_number'] = $request->input('stat_two_number');
        $settings['stat_two_label'] = $request->input('stat_two_label');
        $settings['philosophy_label'] = $request->input('philosophy_label');
        $settings['philosophy_title'] = $request->input('philosophy_title');
        $settings['philosophy_body_one'] = $request->input('philosophy_body_one');
        $settings['philosophy_body_two'] = $request->input('philosophy_body_two');
        $settings['cta_title'] = $request->input('cta_title');
        $settings['cta_desc'] = $request->input('cta_desc');
        $settings['cta_button_text'] = $request->input('cta_button_text');
        $settings['cta_button_link'] = $request->input('cta_button_link');

        $settings['values_label'] = $request->input('values_label');
        $settings['values_title'] = $request->input('values_title');
        $settings['values_desc'] = $request->input('values_desc');

        // Process values
        $settings['values'] = [];
        if ($request->has('values') && is_array($request->input('values'))) {
            foreach ($request->input('values') as $valueData) {
                $settings['values'][] = [
                    'title' => $valueData['title'],
                    'desc' => $valueData['desc'],
                    'icon' => $valueData['icon'] ?? 'shield'
                ];
            }
        }

        $settings['team_label'] = $request->input('team_label');
        $settings['team_title'] = $request->input('team_title');
        $settings['team_desc'] = $request->input('team_desc');

        // Handle Image Uploads
        $uploadFolder = 'uploads/about';
        $uploadPath = base_path($uploadFolder);

        // Ensure directory exists
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        if ($request->hasFile('about_img_left')) {
            $file = $request->file('about_img_left');
            $fileName = 'about_left_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $settings['about_img_left'] = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_about_img_left') === '1') {
            if (!empty($settings['about_img_left'])) {
                $oldPath = base_path($settings['about_img_left']);
                if (File::exists($oldPath)) File::delete($oldPath);
            }
            unset($settings['about_img_left']);
        }

        if ($request->hasFile('about_img_right')) {
            $file = $request->file('about_img_right');
            $fileName = 'about_right_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $settings['about_img_right'] = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_about_img_right') === '1') {
            if (!empty($settings['about_img_right'])) {
                $oldPath = base_path($settings['about_img_right']);
                if (File::exists($oldPath)) File::delete($oldPath);
            }
            unset($settings['about_img_right']);
        }

        // Process team
        $oldTeamMembers = $settings['team'] ?? [];
        $settings['team'] = [];

        if ($request->has('team') && is_array($request->input('team'))) {
            foreach ($request->input('team') as $index => $memberData) {
                $memberImg = $memberData['saved_img'] ?? '';

                if ($request->hasFile("team_photos.{$index}")) {
                    if (!empty($memberImg) && str_starts_with($memberImg, '/' . $uploadFolder)) {
                        $oldPath = base_path($memberImg);
                        if (File::exists($oldPath)) File::delete($oldPath);
                    }

                    $file = $request->file("team_photos.{$index}");
                    $fileName = 'member_' . time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                    $file->move($uploadPath, $fileName);
                    $memberImg = '/' . $uploadFolder . '/' . $fileName;
                } elseif (($memberData['remove_img'] ?? '0') === '1') {
                    if (!empty($memberImg) && str_starts_with($memberImg, '/' . $uploadFolder)) {
                        $oldPath = base_path($memberImg);
                        if (File::exists($oldPath)) File::delete($oldPath);
                    }
                    $memberImg = '';
                }

                $settings['team'][] = [
                    'name' => $memberData['name'],
                    'role' => $memberData['role'],
                    'desc' => $memberData['desc'],
                    'img' => $memberImg,
                    'linkedin' => $memberData['linkedin'] ?? ''
                ];
            }
        }

        // Clean up deleted custom team photos
        $newImages = array_filter(array_column($settings['team'], 'img'));
        foreach ($oldTeamMembers as $oldMember) {
            $oldImg = $oldMember['img'] ?? '';
            if (!empty($oldImg) && str_starts_with($oldImg, '/' . $uploadFolder) && !in_array($oldImg, $newImages)) {
                $oldPath = base_path($oldImg);
                if (File::exists($oldPath)) File::delete($oldPath);
            }
        }

        $this->savePageSettings('about', $settings);
        return redirect()->route('admin.about')->with('success', 'About page settings saved successfully.');
    }

    public function saveServicesSettings(Request $request)
    {
        if (!$this->requireAdmin()) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }

        $settings = $request->only([
            'hero_label', 'hero_title', 'hero_desc', 'stat_one_number', 'stat_one_label',
            'stat_two_number', 'stat_two_label', 'cta_title', 'cta_desc',
            'cta_button_text', 'cta_button_link',
        ]);

        $services = [];
        if ($request->has('services') && is_array($request->input('services'))) {
            foreach ($request->input('services') as $serviceData) {
                if (!empty($serviceData['title']) && !empty($serviceData['description'])) {
                    $services[] = [
                        'title' => $serviceData['title'],
                        'description' => $serviceData['description'],
                        'icon' => $serviceData['icon'] ?? 'monitor',
                    ];
                }
            }
        }
        $settings['services'] = $services;

        $this->savePageSettings('services', $settings);
        return redirect()->route('admin.services')->with('success', 'Services page settings saved successfully.');
    }

    public function saveCareersSettings(Request $request)
    {
        if (!$this->requireAdmin()) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }

        $settings = $request->only([
            'hero_label', 'hero_title', 'hero_desc', 'stat_one_number', 'stat_one_label',
            'stat_two_number', 'stat_two_label', 'jobs_label', 'jobs_title', 'jobs_desc',
            'application_label', 'application_title', 'application_desc',
        ]);

        $jobs = [];
        if ($request->has('jobs') && is_array($request->input('jobs'))) {
            foreach ($request->input('jobs') as $jobData) {
                if (!empty($jobData['role']) && !empty($jobData['title']) && !empty($jobData['description'])) {
                    $jobs[] = [
                        'role' => $jobData['role'],
                        'title' => $jobData['title'],
                        'type' => $jobData['type'] ?? 'Full-time',
                        'location' => $jobData['location'] ?? 'Colombo, Sri Lanka',
                        'salary' => $jobData['salary'] ?? '',
                        'description' => $jobData['description'],
                        'tags' => $jobData['tags'] ?? '',
                    ];
                }
            }
        }
        $settings['jobs'] = $jobs;

        $this->savePageSettings('careers', $settings);
        return redirect()->route('admin.careers')->with('success', 'Careers page settings saved successfully.');
    }

    public function saveNewsSettings(Request $request)
    {
        if (!$this->requireAdmin()) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }

        $settings = $this->getPageSettings('news');
        $settings['hero_label'] = $request->input('hero_label');
        $settings['hero_title'] = $request->input('hero_title');
        $settings['hero_desc'] = $request->input('hero_desc');

        $this->savePageSettings('news', $settings);
        return redirect()->route('admin.news')->with('success', 'News page settings saved successfully.');
    }

    public function showArticles()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $articles = $this->getArticlesWithIds();
        return view('admin.news-articles', compact('articles'));
    }

    public function createArticle()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        return view('admin.news-article-form');
    }

    public function editArticle($id)
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        $articles = $this->getArticlesWithIds();
        $article = null;
        foreach ($articles as $art) {
            if ($art['id'] === $id) {
                $article = $art;
                break;
            }
        }
        if (!$article) {
            abort(404);
        }
        return view('admin.news-article-form', compact('article'));
    }

    private function getArticlesWithIds()
    {
        $settings = $this->getPageSettings('news');
        $articles = $settings['articles'] ?? [];
        $modified = false;
        foreach ($articles as $index => &$article) {
            if (empty($article['id'])) {
                $article['id'] = 'art_' . md5($article['title'] ?? $index) . '_' . $index;
                $modified = true;
            }
        }
        if ($modified) {
            $settings['articles'] = $articles;
            $this->savePageSettings('news', $settings);
        }
        return $articles;
    }

    public function saveArticle(Request $request)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'id' => 'nullable|string',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'author' => 'required|string|max:255',
            'date' => 'required|string|max:255',
            'read_time' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'image_url' => 'nullable|string',
            'remove_image' => 'nullable|string',
            'full_details' => 'nullable|string',
        ]);

        $settings = $this->getPageSettings('news');
        $articles = $this->getArticlesWithIds();

        $id = $request->input('id');
        $isEdit = !empty($id);
        if (!$isEdit) {
            $id = 'art_' . uniqid() . '_' . time();
        }

        // Handle Image Upload or Removal
        $defaultImg = 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop';
        $imageUrl = $request->input('image_url') ?: $defaultImg;
        if ($request->hasFile('image')) {
            // Delete old image first if it is local
            if (!empty($imageUrl) && str_starts_with($imageUrl, '/uploads/')) {
                $oldPath = base_path($imageUrl);
                if (File::exists($oldPath)) File::delete($oldPath);
            }

            $file = $request->file('image');
            $uploadFolder = 'uploads/news';
            $uploadPath = base_path($uploadFolder);

            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            $fileName = 'news_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $imageUrl = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_image') === '1') {
            // Delete old uploaded file if it was custom local file
            if (!empty($imageUrl) && str_starts_with($imageUrl, '/uploads/')) {
                $oldPath = base_path($imageUrl);
                if (File::exists($oldPath)) File::delete($oldPath);
            }
            $imageUrl = $defaultImg;
        }

        $newArticle = [
            'id' => $id,
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'author' => $request->input('author'),
            'date' => $request->input('date'),
            'read_time' => $request->input('read_time'),
            'image_url' => $imageUrl,
            'full_details' => $request->input('full_details') ?: '',
        ];

        if ($isEdit) {
            foreach ($articles as $key => $art) {
                if ($art['id'] === $id) {
                    $articles[$key] = $newArticle;
                    break;
                }
            }
        } else {
            $articles[] = $newArticle;
        }

        $settings['articles'] = $articles;
        $this->savePageSettings('news', $settings);

        return response()->json([
            'success' => true,
            'message' => $isEdit ? 'Article updated successfully!' : 'Article created successfully!'
        ]);
    }

    public function deleteArticle($id)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $settings = $this->getPageSettings('news');
        $articles = $this->getArticlesWithIds();
        $updatedArticles = [];

        foreach ($articles as $art) {
            if ($art['id'] !== $id) {
                $updatedArticles[] = $art;
            } else {
                $img = $art['image_url'] ?? '';
                if (!empty($img) && str_starts_with($img, '/uploads/')) {
                    $filePath = base_path($img);
                    if (File::exists($filePath)) File::delete($filePath);
                }
            }
        }

        $settings['articles'] = $updatedArticles;
        $this->savePageSettings('news', $settings);

        return response()->json([
            'success' => true,
            'message' => 'Article deleted successfully!'
        ]);
    }

    public function showSingleArticle($id)
    {
        $articles = $this->getArticlesWithIds();
        $article = null;
        foreach ($articles as $art) {
            if ($art['id'] === $id) {
                $article = $art;
                break;
            }
        }
        if (!$article) {
            abort(404);
        }
        return view('news-single', compact('article'));
    }

    public function saveContactSettings(Request $request)
    {
        if (!$this->requireAdmin()) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }

        $settings = $request->only([
            'hero_label', 'hero_title', 'hero_desc', 'stat_one_number', 'stat_one_label',
            'stat_two_number', 'stat_two_label', 'info_title', 'info_desc', 'address',
            'email', 'phone', 'weekday_hours', 'weekend_hours', 'map_url',
            'form_title', 'form_desc',
        ]);
        $this->savePageSettings('contact', $settings);
        return redirect()->route('admin.contact')->with('success', 'Contact page settings saved successfully.');
    }

    public function showHeaderFooterSettings()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }

        $headerPath = storage_path('app/header_settings.json');
        $footerPath = storage_path('app/footer_settings.json');

        $headerSettings = file_exists($headerPath) ? json_decode(file_get_contents($headerPath), true) : [];
        $footerSettings = file_exists($footerPath) ? json_decode(file_get_contents($footerPath), true) : [];

        // Defaults
        $headerSettings = array_merge([
            'logo_url' => '/logo/logo.png',
            'nav_home' => 'Home',
            'nav_case_studies' => 'Case Studies',
            'nav_about' => 'About',
            'nav_services' => 'Services',
            'nav_careers' => 'Careers',
            'nav_news' => 'News',
            'nav_contact' => 'Contact Us',
            'facebook_url' => '#',
            'linkedin_url' => '#',
        ], $headerSettings);

        $footerSettings = array_merge([
            'logo_url' => '/logo/logo.png',
            'about_text' => "We're a team of consultants, engineers, and designers who help businesses make better decisions with technology. No buzzwords. No fluff. Just practical expertise from people who've been in the trenches.",
            'company_heading' => 'Company',
            'services_heading' => 'Services',
            'connect_heading' => 'Connect',
            'email' => 'info@7needle.com',
            'phone' => '+94 77 306 7773',
            'facebook_url' => '#',
            'linkedin_url' => '#',
        ], $footerSettings);

        return view('admin.header-footer', compact('headerSettings', 'footerSettings'));
    }

    public function saveHeaderFooterSettings(Request $request)
    {
        if (!$this->requireAdmin()) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }

        $headerPath = storage_path('app/header_settings.json');
        $footerPath = storage_path('app/footer_settings.json');

        $headerSettings = file_exists($headerPath) ? json_decode(file_get_contents($headerPath), true) : [];
        $footerSettings = file_exists($footerPath) ? json_decode(file_get_contents($footerPath), true) : [];

        // Handle uploads
        $uploadFolder = 'uploads';
        $uploadPath = base_path($uploadFolder);

        // Ensure directory exists
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        // Header logo
        if ($request->hasFile('header_logo')) {
            $file = $request->file('header_logo');
            $fileName = 'header_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $headerSettings['logo_url'] = '/' . $uploadFolder . '/' . $fileName;
        }

        // Footer logo
        if ($request->hasFile('footer_logo')) {
            $file = $request->file('footer_logo');
            $fileName = 'footer_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $footerSettings['logo_url'] = '/' . $uploadFolder . '/' . $fileName;
        }

        // Save header navigation links text changes and social links
        $headerSettings['nav_home'] = $request->input('nav_home', 'Home');
        $headerSettings['nav_case_studies'] = $request->input('nav_case_studies', 'Case Studies');
        $headerSettings['nav_about'] = $request->input('nav_about', 'About');
        $headerSettings['nav_services'] = $request->input('nav_services', 'Services');
        $headerSettings['nav_careers'] = $request->input('nav_careers', 'Careers');
        $headerSettings['nav_news'] = $request->input('nav_news', 'News');
        $headerSettings['nav_contact'] = $request->input('nav_contact', 'Contact Us');
        $headerSettings['facebook_url'] = $request->input('header_facebook_url', '#');
        $headerSettings['linkedin_url'] = $request->input('header_linkedin_url', '#');

        // Save footer description and social links
        $footerSettings['about_text'] = $request->input('footer_about_text');
        $footerSettings['company_heading'] = $request->input('footer_company_heading', 'Company');
        $footerSettings['services_heading'] = $request->input('footer_services_heading', 'Services');
        $footerSettings['connect_heading'] = $request->input('footer_connect_heading', 'Connect');
        $footerSettings['email'] = $request->input('footer_email', 'info@7needle.com');
        $footerSettings['phone'] = $request->input('footer_phone', '+94 77 306 7773');
        $footerSettings['facebook_url'] = $request->input('footer_facebook_url', '#');
        $footerSettings['linkedin_url'] = $request->input('footer_linkedin_url', '#');

        File::put($headerPath, json_encode($headerSettings, JSON_PRETTY_PRINT));
        File::put($footerPath, json_encode($footerSettings, JSON_PRETTY_PRINT));

        return redirect()->route('admin.header-footer')->with('success', 'Header and Footer settings saved successfully.');
    }
}
