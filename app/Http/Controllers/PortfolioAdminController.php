<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Profile;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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
                $storedPath = $request->file($imageField)->store('profile-photos', 'public');
                if ($storedPath === false) {
                    throw new \RuntimeException('Gagal menyimpan foto profil ke public/storage.');
                }

                $oldPaths[] = $profile->{$imageField};
                $data[$imageField] = 'storage/uploads/'.$storedPath;
            }
        }

        $profile->update($data);
        $this->deleteUploadedFiles($oldPaths);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function updateContent(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'education_text' => ['nullable', 'string', 'max:20000'],
            'skills_text' => ['nullable', 'string', 'max:10000'],
            'experiences_text' => ['nullable', 'string', 'max:20000'],
            'achievements_text' => ['nullable', 'string', 'max:20000'],
        ]);

        $education = $this->parseRows($data['education_text'] ?? '', 2, 3, 'education_text');
        $skills = array_values(array_filter(array_map('trim', preg_split('/\R/', $data['skills_text'] ?? '') ?: [])));
        $experiences = $this->parseRows($data['experiences_text'] ?? '', 2, 4, 'experiences_text');
        $achievements = $this->parseRows($data['achievements_text'] ?? '', 1, 3, 'achievements_text');
        $profile = Profile::firstOrFail();
        DB::transaction(function () use ($profile, $education, $skills, $experiences, $achievements): void {
            $profile->education()->delete();
            foreach ($education as $index => $row) {
                $profile->education()->create([
                    'level' => $row[0],
                    'institution' => $row[1],
                    'period' => $row[2] ?? null,
                    'sort_order' => $index,
                ]);
            }

            $profile->skills()->delete();
            foreach ($skills as $index => $skill) {
                $profile->skills()->create(['name' => $skill, 'sort_order' => $index]);
            }

            $profile->experiences()->delete();
            foreach ($experiences as $index => $row) {
                $profile->experiences()->create([
                    'organization' => $row[0],
                    'title' => $row[1],
                    'period' => $row[2] ?? null,
                    'description' => $row[3] ?? null,
                    'sort_order' => $index,
                ]);
            }

            $profile->achievements()->delete();
            foreach ($achievements as $index => $row) {
                $profile->achievements()->create([
                    'title' => $row[0],
                    'issuer' => $row[1] ?? null,
                    'period' => $row[2] ?? null,
                    'sort_order' => $index,
                ]);
            }

        });

        return back()->with('status', 'Pendidikan, keahlian, pengalaman, dan prestasi berhasil diperbarui.');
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
            $storedPath = $request->file('image')->store('project-photos', 'public');
            if ($storedPath === false) {
                throw new \RuntimeException('Gagal menyimpan foto proyek ke public/storage.');
            }

            $attributes['image'] = 'storage/uploads/'.$storedPath;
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
     * @return array<int, array<int, string>>
     */
    private function parseRows(string $text, int $minimumColumns, int $maximumColumns, string $field): array
    {
        $rows = [];
        foreach (preg_split('/\R/', $text) ?: [] as $line) {
            if (trim($line) === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $line, $maximumColumns));
            if (count($parts) < $minimumColumns || in_array('', array_slice($parts, 0, $minimumColumns), true)) {
                throw ValidationException::withMessages([
                    $field => 'Setiap baris harus berisi minimal '.$minimumColumns.' kolom dipisahkan dengan tanda |.',
                ]);
            }

            $rows[] = $parts;
        }

        return $rows;
    }

    /**
     * @param  array<int, string|null>  $paths
     */
    private function deleteUploadedFiles(array $paths): void
    {
        foreach ($paths as $path) {
            if (is_string($path) && str_starts_with($path, 'storage/uploads/')) {
                Storage::disk('public')->delete(substr($path, strlen('storage/uploads/')));
            }
        }
    }
}
