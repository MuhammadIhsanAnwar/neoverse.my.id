<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Profile;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PortfolioAdminController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        return $this->showPage($request, 'dashboard');
    }

    public function profile(Request $request): View|RedirectResponse
    {
        return $this->showPage($request, 'profile');
    }

    public function content(Request $request): View|RedirectResponse
    {
        return $this->showPage($request, 'content');
    }

    public function contact(Request $request): View|RedirectResponse
    {
        return $this->showPage($request, 'contact');
    }

    public function projects(Request $request): View|RedirectResponse
    {
        return $this->showPage($request, 'projects');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate(['pin' => ['required', 'string']]);
        $pin = (string) config('app.admin_panel_pin', '');

        if ($pin !== '' && hash_equals($pin, $validated['pin'])) {
            $request->session()->put('portfolio_admin_authenticated', true);
            $request->session()->regenerate();

            return redirect()->route('admin.index')->with('status', 'Berhasil masuk ke panel admin.');
        }

        return back()->withErrors(['pin' => 'PIN admin tidak valid atau belum dikonfigurasi.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('portfolio_admin_authenticated');
        $request->session()->regenerate();

        return redirect()->route('admin.index');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'job' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'bio' => ['required', 'string', 'max:3000'],
            'about' => ['required', 'string', 'max:10000'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $profile = Profile::firstOrFail();
        $oldPaths = [];

        foreach (['avatar', 'photo'] as $imageField) {
            if ($request->hasFile($imageField)) {
                $storedPath = $this->storeNamedImage(
                    $request->file($imageField),
                    'profile-photos',
                    'profile-'.$imageField.'-'.$data['name'],
                );
                $oldPaths[] = $profile->{$imageField};
                $data[$imageField] = 'storage/'.$storedPath;
            }
        }

        $profile->update($data);
        $this->deleteUploadedFiles($oldPaths);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function updateContent(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $sections = [
            'education' => [
                'rules' => [
                    'education' => ['nullable', 'array', 'max:100'],
                    'education.*' => ['array'],
                    'education.*.level' => ['nullable', 'string', 'max:255'],
                    'education.*.institution' => ['nullable', 'string', 'max:255'],
                    'education.*.period' => ['nullable', 'string', 'max:255'],
                ],
                'fields' => ['level', 'institution', 'period'],
                'required' => ['level', 'institution'],
                'status' => 'Pendidikan berhasil disimpan.',
            ],
            'skills' => [
                'rules' => [
                    'skills' => ['nullable', 'array', 'max:100'],
                    'skills.*' => ['array'],
                    'skills.*.name' => ['nullable', 'string', 'max:255'],
                ],
                'fields' => ['name'],
                'required' => ['name'],
                'status' => 'Keahlian berhasil disimpan.',
            ],
            'experiences' => [
                'rules' => [
                    'experiences' => ['nullable', 'array', 'max:100'],
                    'experiences.*' => ['array'],
                    'experiences.*.organization' => ['nullable', 'string', 'max:255'],
                    'experiences.*.is_visible' => ['nullable', 'boolean'],
                    'experiences.*.roles' => ['nullable', 'array', 'max:100'],
                    'experiences.*.roles.*' => ['array'],
                    'experiences.*.roles.*.title' => ['nullable', 'string', 'max:255'],
                    'experiences.*.roles.*.period' => ['nullable', 'string', 'max:255'],
                ],
                'status' => 'Pengalaman berhasil disimpan.',
            ],
            'achievements' => [
                'rules' => [
                    'achievements' => ['nullable', 'array', 'max:100'],
                    'achievements.*' => ['array'],
                    'achievements.*.title' => ['nullable', 'string', 'max:255'],
                    'achievements.*.issuer' => ['nullable', 'string', 'max:255'],
                    'achievements.*.period' => ['nullable', 'string', 'max:255'],
                ],
                'fields' => ['title', 'issuer', 'period'],
                'required' => ['title'],
                'status' => 'Prestasi berhasil disimpan.',
            ],
        ];
        $activeTab = $request->validate([
            'active_tab' => ['required', 'string', 'in:'.implode(',', array_keys($sections))],
        ])['active_tab'];
        $section = $sections[$activeTab];
        $data = $request->validate($section['rules']);
        $rows = $activeTab === 'experiences'
            ? $this->normalizeExperienceOrganizations($data['experiences'] ?? [])
            : $this->normalizeContentRows(
                $data[$activeTab] ?? [],
                $section['fields'],
                $section['required'],
                $activeTab,
            );

        $profile = Profile::firstOrFail();
        DB::transaction(function () use ($profile, $activeTab, $rows): void {
            switch ($activeTab) {
                case 'education':
                    $profile->education()->delete();
                    foreach ($rows as $index => $row) {
                        $profile->education()->create([
                            'level' => $row['level'],
                            'institution' => $row['institution'],
                            'period' => $row['period'] ?: null,
                            'sort_order' => count($rows) - $index - 1,
                        ]);
                    }
                    break;
                case 'skills':
                    $profile->skills()->delete();
                    foreach ($rows as $index => $row) {
                        $profile->skills()->create([
                            'name' => $row['name'],
                            'sort_order' => count($rows) - $index - 1,
                        ]);
                    }
                    break;
                case 'experiences':
                    $profile->organizations()->delete();
                    foreach ($rows as $organizationIndex => $row) {
                        $organization = $profile->organizations()->create([
                            'name' => $row['organization'],
                            'sort_order' => count($rows) - $organizationIndex - 1,
                            'is_visible' => $row['is_visible'],
                        ]);
                        foreach ($row['roles'] as $roleIndex => $role) {
                            $organization->roles()->create([
                                'title' => $role['title'],
                                'period' => $role['period'] ?: null,
                                'sort_order' => count($row['roles']) - $roleIndex - 1,
                            ]);
                        }
                    }
                    break;
                case 'achievements':
                    $profile->achievements()->delete();
                    foreach ($rows as $index => $row) {
                        $profile->achievements()->create([
                            'title' => $row['title'],
                            'issuer' => $row['issuer'] ?: null,
                            'period' => $row['period'] ?: null,
                            'sort_order' => count($rows) - $index - 1,
                        ]);
                    }
                    break;
            }
        });

        return back()->with('active_tab', $activeTab)->with('status', $section['status']);
    }

    public function updateContact(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'contact.email' => ['nullable', 'email', 'max:255'],
            'contact.phone' => ['nullable', 'string', 'max:100'],
            'contact.website' => ['nullable', 'url', 'max:255'],
            'contact.address' => ['nullable', 'string', 'max:1000'],
            'contact.city' => ['nullable', 'string', 'max:255'],
            'contact.whatsapp' => ['nullable', 'string', 'max:100'],
            'contact.linkedin' => ['nullable', 'string', 'max:255'],
            'contact.github' => ['nullable', 'string', 'max:255'],
            'contact.twitter' => ['nullable', 'string', 'max:255'],
            'contact.instagram' => ['nullable', 'string', 'max:255'],
            'contact.facebook' => ['nullable', 'string', 'max:255'],
            'contact.tiktok' => ['nullable', 'string', 'max:255'],
            'contact.youtube' => ['nullable', 'string', 'max:255'],
        ]);

        $profile = Profile::firstOrFail();
        Contact::updateOrCreate(['profile_id' => $profile->id], $data['contact'] ?? []);

        return back()->with('status', 'Informasi kontak berhasil diperbarui.');
    }

    public function saveProject(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'tech_stack' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_featured' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $project = isset($data['project_id'])
            ? Project::findOrFail($data['project_id'])
            : new Project;
        $oldImage = $project->image;
        $attributes = [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'demo_url' => $data['demo_url'] ?? null,
            'github_url' => $data['github_url'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('image')) {
            $storedPath = $this->storeNamedImage(
                $request->file('image'),
                'project-photos',
                'project-'.$data['title'],
            );
            $attributes['image'] = 'storage/'.$storedPath;
        }

        DB::transaction(function () use ($project, $attributes, $data): void {
            $project->fill($attributes);
            $project->save();
            $project->techStacks()->delete();

            $stack = preg_split('/[,;\r\n]+/', $data['tech_stack'] ?? '') ?: [];
            foreach (array_unique(array_filter(array_map('trim', $stack))) as $technology) {
                $project->techStacks()->create(['name' => $technology]);
            }
        });

        if ($request->hasFile('image')) {
            $this->deleteUploadedFiles([$oldImage]);
        }

        return redirect()->route('admin.projects')->with('status', 'Proyek berhasil disimpan.');
    }

    public function deleteProject(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $image = $project->image;
        $project->delete();
        $this->deleteUploadedFiles([$image]);

        return back()->with('status', 'Proyek berhasil dihapus.');
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->session()->get('portfolio_admin_authenticated') === true, 403);
    }

    private function showPage(Request $request, string $page): View|RedirectResponse
    {
        $authenticated = $request->session()->get('portfolio_admin_authenticated') === true;
        if (! $authenticated) {
            if ($page !== 'dashboard') {
                return redirect()->route('admin.index');
            }

            return view('admin.index', ['authenticated' => false]);
        }

        $profile = Profile::with(['education', 'skills', 'experiences', 'achievements', 'contact'])
            ->firstOrFail();
        $projects = $page === 'projects'
            ? Project::with('techStacks')->orderBy('sort_order')->get()
            : new Collection;
        $editingProject = $page === 'projects' && $request->filled('project')
            ? Project::with('techStacks')->findOrFail($request->integer('project'))
            : null;

        return view('admin.page', [
            'page' => $page,
            'profile' => $profile,
            'projects' => $projects,
            'editingProject' => $editingProject,
            'projectCount' => $page === 'dashboard' ? Project::count() : null,
        ]);
    }

    /**
     * @param  array<int|string, array<string, mixed>>  $organizations
     * @return list<array{organization: string, is_visible: bool, roles: list<array{title: string, period: string}>}>
     */
    private function normalizeExperienceOrganizations(array $organizations): array
    {
        $rows = [];
        $organizationNames = [];
        foreach ($organizations as $index => $organization) {
            $name = trim((string) ($organization['organization'] ?? ''));
            $roles = \is_array($organization['roles'] ?? null) ? $organization['roles'] : [];
            $normalizedRoles = $this->normalizeContentRows(
                $roles,
                ['title', 'period'],
                ['title'],
                "experiences.{$index}.roles",
            );

            if ($name === '' && $normalizedRoles === []) {
                continue;
            }
            if ($name === '') {
                throw ValidationException::withMessages([
                    "experiences.{$index}.organization" => 'Masukkan nama organisasi untuk peran atau kegiatan ini.',
                ]);
            }
            if ($normalizedRoles === []) {
                throw ValidationException::withMessages([
                    "experiences.{$index}.roles" => 'Tambahkan minimal satu peran atau kegiatan untuk organisasi ini.',
                ]);
            }

            $nameKey = mb_strtolower($name);
            if (isset($organizationNames[$nameKey])) {
                throw ValidationException::withMessages([
                    "experiences.{$index}.organization" => 'Organisasi ini sudah ada. Tambahkan peran di organisasi yang sudah terdaftar.',
                ]);
            }
            $organizationNames[$nameKey] = true;

            $rows[] = [
                'organization' => $name,
                'is_visible' => filter_var($organization['is_visible'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'roles' => $normalizedRoles,
            ];
        }

        return $rows;
    }

    /**
     * @param  array<int|string, array<string, mixed>>  $rows
     * @param  list<string>  $fields
     * @param  list<string>  $requiredFields
     * @return list<array<string, string>>
     */
    private function normalizeContentRows(array $rows, array $fields, array $requiredFields, string $field): array
    {
        $normalized = [];
        foreach ($rows as $index => $row) {
            $values = [];
            foreach ($fields as $name) {
                $values[$name] = trim((string) ($row[$name] ?? ''));
            }

            if (array_filter($values, fn (string $value): bool => $value !== '') === []) {
                continue;
            }

            foreach ($requiredFields as $requiredField) {
                if ($values[$requiredField] === '') {
                    throw ValidationException::withMessages([
                        "{$field}.{$index}.{$requiredField}" => 'Kolom ini wajib diisi jika item digunakan.',
                    ]);
                }
            }

            $normalized[] = $values;
        }

        return $normalized;
    }

    /**
     * @param  array<int, string|null>  $paths
     */
    private function deleteUploadedFiles(array $paths): void
    {
        foreach ($paths as $path) {
            if (! \is_string($path)) {
                continue;
            }

            $relativePath = match (true) {
                str_starts_with($path, 'storage/profile-photos/') => substr($path, \strlen('storage/')),
                str_starts_with($path, 'storage/project-photos/') => substr($path, \strlen('storage/')),
                str_starts_with($path, 'storage/uploads/profile-photos/') => substr($path, \strlen('storage/uploads/')),
                str_starts_with($path, 'storage/uploads/project-photos/') => substr($path, \strlen('storage/uploads/')),
                default => null,
            };

            if ($relativePath !== null) {
                Storage::disk('public')->delete($relativePath);
            }
        }
    }

    private function storeNamedImage(UploadedFile $image, string $directory, string $label): string
    {
        $slug = rtrim(substr(Str::slug($label), 0, 120), '-');
        $filename = $slug.'-'.Str::uuid().'.'.$image->extension();
        $storedPath = $image->storeAs($directory, $filename, 'public');

        if ($storedPath === false) {
            throw new \RuntimeException("Gagal menyimpan foto {$label} ke public/storage.");
        }

        return $storedPath;
    }
}
