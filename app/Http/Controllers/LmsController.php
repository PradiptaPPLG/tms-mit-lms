<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LmsController extends Controller
{
    private function getSessionKey(Request $request): string
    {
        if (!$request->session()->has('lms_participant_key')) {
            $request->session()->put('lms_participant_key', 'participant_' . Str::random(12));
        }
        return $request->session()->get('lms_participant_key');
    }

    public function index(Request $request)
    {
        $sessionKey = $this->getSessionKey($request);
        $category = $request->get('category', 'all');
        $search = trim((string) $request->get('q', ''));

        $coursesQuery = Course::with(['topics.materials'])->where('is_published', true);

        if ($category !== 'all' && $category !== '') {
            $coursesQuery->where('category', $category);
        }

        if ($search !== '') {
            $coursesQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('instructor_name', 'like', "%{$search}%");
            });
        }

        $courses = $coursesQuery->latest()->get();

        $completedIds = MaterialProgress::where('session_key', $sessionKey)
            ->where('is_completed', true)
            ->pluck('material_id')
            ->toArray();

        $totalMaterialsAll = 0;
        $totalCompletedAll = 0;

        foreach ($courses as $course) {
            $materialIds = $course->topics->flatMap->materials->pluck('id')->toArray();
            $course->total_materials = count($materialIds);
            $course->completed_materials = count(array_intersect($materialIds, $completedIds));
            $course->progress_percent = $course->total_materials > 0
                ? (int) round(($course->completed_materials / $course->total_materials) * 100)
                : 0;

            $totalMaterialsAll += $course->total_materials;
            $totalCompletedAll += $course->completed_materials;
        }

        $categories = Course::where('is_published', true)->distinct()->pluck('category');

        return view('lms.index', compact(
            'courses',
            'categories',
            'category',
            'search',
            'totalMaterialsAll',
            'totalCompletedAll'
        ));
    }

    public function showCourse(Request $request, string $slug)
    {
        $sessionKey = $this->getSessionKey($request);
        $course = Course::with(['topics.materials'])->where('slug', $slug)->firstOrFail();

        $completedIds = MaterialProgress::where('session_key', $sessionKey)
            ->where('is_completed', true)
            ->pluck('material_id')
            ->toArray();

        $allMaterials = $course->topics->flatMap->materials;
        $totalMaterials = $allMaterials->count();
        $completedCount = $allMaterials->whereIn('id', $completedIds)->count();
        $progressPercent = $totalMaterials > 0 ? (int) round(($completedCount / $totalMaterials) * 100) : 0;

        $firstMaterial = $allMaterials->first();

        return view('lms.course', compact(
            'course',
            'completedIds',
            'totalMaterials',
            'completedCount',
            'progressPercent',
            'firstMaterial'
        ));
    }

    public function showMaterial(Request $request, string $slug, Material $material)
    {
        $sessionKey = $this->getSessionKey($request);
        $course = Course::with(['topics.materials'])->where('slug', $slug)->firstOrFail();

        if ($material->topic->course_id !== $course->id) {
            abort(404);
        }

        $completedIds = MaterialProgress::where('session_key', $sessionKey)
            ->where('is_completed', true)
            ->pluck('material_id')
            ->toArray();

        $flatMaterials = $course->topics->flatMap->materials->values();
        $currentIndex = $flatMaterials->search(fn ($m) => $m->id === $material->id);
        $prevMaterial = ($currentIndex !== false && $currentIndex > 0) ? $flatMaterials[$currentIndex - 1] : null;
        $nextMaterial = ($currentIndex !== false && $currentIndex < $flatMaterials->count() - 1) ? $flatMaterials[$currentIndex + 1] : null;

        $isCompleted = in_array($material->id, $completedIds, true);

        return view('lms.material', compact(
            'course',
            'material',
            'completedIds',
            'prevMaterial',
            'nextMaterial',
            'isCompleted'
        ));
    }

    public function toggleProgress(Request $request, Material $material)
    {
        $sessionKey = $this->getSessionKey($request);
        $existing = MaterialProgress::where('session_key', $sessionKey)
            ->where('material_id', $material->id)
            ->first();

        if ($existing && $existing->is_completed) {
            $existing->update(['is_completed' => false, 'completed_at' => null]);
            $message = 'Materi ditandai belum selesai.';
        } else {
            MaterialProgress::updateOrCreate(
                ['session_key' => $sessionKey, 'material_id' => $material->id],
                ['is_completed' => true, 'completed_at' => now()]
            );
            $message = 'Materi berhasil diselesaikan!';
        }

        if ($request->filled('next_url')) {
            return redirect($request->input('next_url'))->with('success', $message);
        }

        return back()->with('success', $message);
    }

    private function ensureInstructor(Request $request): void
    {
        if ($request->session()->get('lms_role', 'peserta') !== 'instruktur') {
            abort(403, 'Akses ditolak. Halaman ini khusus Instruktur / Admin.');
        }
    }

    public function switchRole(Request $request)
    {
        $role = $request->input('role') === 'instruktur' ? 'instruktur' : 'peserta';
        $request->session()->put('lms_role', $role);

        if ($role === 'peserta' && str_contains((string) url()->previous(), '/manage')) {
            return redirect()->route('lms.index')->with('success', 'Beralih ke mode Peserta Pelatihan.');
        }

        return back()->with('success', 'Beralih ke mode ' . ($role === 'instruktur' ? 'Instruktur / Admin.' : 'Peserta Pelatihan.'));
    }

    public function manage(Request $request)
    {
        $this->ensureInstructor($request);
        $courses = Course::with(['topics.materials'])->latest()->get();
        return view('lms.manage', compact('courses'));
    }

    public function storeCourse(Request $request)
    {
        $this->ensureInstructor($request);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'level' => 'required|string|max:100',
            'instructor_name' => 'required|string|max:150',
            'duration_hours' => 'required|integer|min:1|max:500',
            'description' => 'nullable|string',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(4));
        $data['is_published'] = true;

        Course::create($data);

        return back()->with('success', 'Program pelatihan baru berhasil ditambahkan.');
    }

    public function storeTopic(Request $request)
    {
        $this->ensureInstructor($request);
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
        ]);

        $maxOrder = Topic::where('course_id', $data['course_id'])->max('order') ?? 0;
        $data['order'] = $maxOrder + 1;

        Topic::create($data);

        return back()->with('success', 'Topik baru berhasil ditambahkan.');
    }

    public function storeMaterial(Request $request)
    {
        $this->ensureInstructor($request);
        $data = $request->validate([
            'topic_id' => 'required|exists:topics,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:article,video,modul',
            'duration_minutes' => 'required|integer|min:1|max:300',
            'content' => 'required|string',
        ]);

        $maxOrder = Material::where('topic_id', $data['topic_id'])->max('order') ?? 0;
        $data['order'] = $maxOrder + 1;

        Material::create($data);

        return back()->with('success', 'Materi baru berhasil ditambahkan.');
    }
}
