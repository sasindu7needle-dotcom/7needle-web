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
        $rootUploadPath = base_path($uploadFolder);
        $publicUploadPath = public_path($uploadFolder);

        // Ensure directories exist
        if (!File::exists($rootUploadPath)) {
            File::makeDirectory($rootUploadPath, 0755, true);
        }
        if (!File::exists($publicUploadPath)) {
            File::makeDirectory($publicUploadPath, 0755, true);
        }

        if ($request->hasFile('hero_img_main')) {
            $file = $request->file('hero_img_main');
            $fileName = 'hero_main_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($publicUploadPath, $fileName);
            File::copy($publicUploadPath . '/' . $fileName, $rootUploadPath . '/' . $fileName);
            $settings['hero_img_main'] = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_hero_img_main') === '1') {
            if (!empty($settings['hero_img_main'])) {
                $oldPath = public_path($settings['hero_img_main']);
                $oldRootPath = base_path($settings['hero_img_main']);
                if (File::exists($oldPath)) File::delete($oldPath);
                if (File::exists($oldRootPath)) File::delete($oldRootPath);
            }
            unset($settings['hero_img_main']);
        }

        if ($request->hasFile('hero_img_small')) {
            $file = $request->file('hero_img_small');
            $fileName = 'hero_small_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($publicUploadPath, $fileName);
            File::copy($publicUploadPath . '/' . $fileName, $rootUploadPath . '/' . $fileName);
            $settings['hero_img_small'] = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_hero_img_small') === '1') {
            if (!empty($settings['hero_img_small'])) {
                $oldPath = public_path($settings['hero_img_small']);
                $oldRootPath = base_path($settings['hero_img_small']);
                if (File::exists($oldPath)) File::delete($oldPath);
                if (File::exists($oldRootPath)) File::delete($oldRootPath);
            }
            unset($settings['hero_img_small']);
        }

        if ($request->hasFile('about_img_left')) {
            $file = $request->file('about_img_left');
            $fileName = 'about_left_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($publicUploadPath, $fileName);
            File::copy($publicUploadPath . '/' . $fileName, $rootUploadPath . '/' . $fileName);
            $settings['about_img_left'] = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_about_img_left') === '1') {
            if (!empty($settings['about_img_left'])) {
                $oldPath = public_path($settings['about_img_left']);
                $oldRootPath = base_path($settings['about_img_left']);
                if (File::exists($oldPath)) File::delete($oldPath);
                if (File::exists($oldRootPath)) File::delete($oldRootPath);
            }
            unset($settings['about_img_left']);
        }

        if ($request->hasFile('about_img_right')) {
            $file = $request->file('about_img_right');
            $fileName = 'about_right_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($publicUploadPath, $fileName);
            File::copy($publicUploadPath . '/' . $fileName, $rootUploadPath . '/' . $fileName);
            $settings['about_img_right'] = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_about_img_right') === '1') {
            if (!empty($settings['about_img_right'])) {
                $oldPath = public_path($settings['about_img_right']);
                $oldRootPath = base_path($settings['about_img_right']);
                if (File::exists($oldPath)) File::delete($oldPath);
                if (File::exists($oldRootPath)) File::delete($oldRootPath);
            }
            unset($settings['about_img_right']);
        }

        // Process client logos array list
        $clientLogos = $request->input('existing_client_logos') ?: [];

        if ($request->hasFile('new_client_logos')) {
            foreach ($request->file('new_client_logos') as $file) {
                $fileName = 'client_logo_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move($publicUploadPath, $fileName);
                File::copy($publicUploadPath . '/' . $fileName, $rootUploadPath . '/' . $fileName);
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
            'service' => 'required|string',
            'budget' => 'required|string',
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
            'service' => $request->input('service'),
            'budget' => $request->input('budget'),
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
        return view('admin.client-feedback', compact('testimonials'));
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
                        'category_slug' => 'development',
                        'title' => 'SaaS Dashboard Redesign',
                        'description' => 'Redesigned the complex interface of an enterprise marketing intelligence platform to improve user activation metrics.',
                        'image_url' => 'https://images.unsplash.com/photo-1581291518633-83b4ebd1d83e?w=600&h=450&fit=crop',
                        'metric' => '78% Retention Uplift',
                        'tags' => ['Vue.js', 'TailwindCSS', 'Node.js', 'Figma'],
                        'link' => '/contact'
                    ]
                ],
                'testimonials' => $this->getDefaultClientFeedback(),
            ];
            File::put($path, json_encode($defaultData, JSON_PRETTY_PRINT));
            return $defaultData;
        }
        $data = json_decode(File::get($path), true) ?: ['categories' => [], 'case_studies' => []];
        if (!isset($data['testimonials']) || !is_array($data['testimonials'])) {
            $data['testimonials'] = $this->getDefaultClientFeedback();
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
            'metric' => 'nullable|string|max:255',
            'tags' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'image_url' => 'nullable|string',
            'remove_image' => 'nullable|string',
            'link' => 'nullable|string'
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
        $metric = $request->input('metric') ?: '';
        $categorySlug = $request->input('category_slug');
        $link = $request->input('link') ?: '';

        // Parse tags
        $tagsString = $request->input('tags');
        $tags = array_filter(array_map('trim', explode(',', $tagsString)));

        // Handle Image Upload or Removal
        $defaultCsImg = 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop';
        $imageUrl = $request->input('image_url') ?: $defaultCsImg;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadFolder = 'uploads/case-studies';
            $rootUploadPath = base_path($uploadFolder);
            $publicUploadPath = public_path($uploadFolder);

            if (!File::exists($rootUploadPath)) {
                File::makeDirectory($rootUploadPath, 0755, true);
            }
            if (!File::exists($publicUploadPath)) {
                File::makeDirectory($publicUploadPath, 0755, true);
            }

            $fileName = 'cs_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($publicUploadPath, $fileName);
            File::copy($publicUploadPath . '/' . $fileName, $rootUploadPath . '/' . $fileName);
            $imageUrl = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_image') === '1') {
            // Delete old uploaded file if it was custom local file
            if (!empty($imageUrl) && str_starts_with($imageUrl, '/uploads/')) {
                $oldPath = public_path($imageUrl);
                $oldRootPath = base_path($imageUrl);
                if (File::exists($oldPath)) File::delete($oldPath);
                if (File::exists($oldRootPath)) File::delete($oldRootPath);
            }
            $imageUrl = $defaultCsImg;
        }

        $updatedCS = [
            'id' => $id,
            'category_slug' => $categorySlug,
            'title' => $title,
            'description' => $description,
            'full_details' => $request->input('full_details') ?: '',
            'image_url' => $imageUrl,
            'metric' => $metric,
            'tags' => array_values($tags),
            'link' => $link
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

        $newCaseStudies = array_values(array_filter($caseStudies, function ($cs) use ($id) {
            return $cs['id'] !== $id;
        }));

        $data['case_studies'] = $newCaseStudies;
        File::put($this->getCaseStudiesPath(), json_encode($data, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Case study deleted successfully.']);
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
            $file = $request->file('avatar');
            $uploadFolder = 'uploads/client-feedback';
            $rootUploadPath = base_path($uploadFolder);
            $publicUploadPath = public_path($uploadFolder);

            if (!File::exists($rootUploadPath)) {
                File::makeDirectory($rootUploadPath, 0755, true);
            }
            if (!File::exists($publicUploadPath)) {
                File::makeDirectory($publicUploadPath, 0755, true);
            }

            $fileName = 'feedback_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($publicUploadPath, $fileName);
            File::copy($publicUploadPath . '/' . $fileName, $rootUploadPath . '/' . $fileName);
            $avatarUrl = '/' . $uploadFolder . '/' . $fileName;
        } elseif ($request->input('remove_avatar') === '1') {
            if (!empty($avatarUrl) && str_starts_with($avatarUrl, '/uploads/')) {
                $oldPath = public_path($avatarUrl);
                $oldRootPath = base_path($avatarUrl);
                if (File::exists($oldPath)) File::delete($oldPath);
                if (File::exists($oldRootPath)) File::delete($oldRootPath);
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

        $newTestimonials = array_values(array_filter($testimonials, function ($testimonial) use ($id) {
            return $testimonial['id'] !== $id;
        }));

        $data['testimonials'] = $newTestimonials;
        File::put($this->getCaseStudiesPath(), json_encode($data, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'message' => 'Client feedback deleted successfully.']);
    }

    public function showAbout()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        return view('admin.about');
    }

    public function showServices()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        return view('admin.services');
    }

    public function showCareers()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        return view('admin.careers');
    }

    public function showBlog()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        return view('admin.blog');
    }

    public function showContact()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Unauthorized access. Please login first.']);
        }
        return view('admin.contact');
    }
}
