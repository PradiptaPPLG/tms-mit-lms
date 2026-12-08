<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LmsController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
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

        $completedIds = MaterialProgress::where('user_id', $userId)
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

    public function showCourse(string $slug)
    {
        $userId = Auth::id();
        $course = Course::with(['topics.materials'])->where('slug', $slug)->firstOrFail();

        $completedIds = MaterialProgress::where('user_id', $userId)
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

    public function showMaterial(string $slug, Material $material)
    {
        $userId = Auth::id();
        $course = Course::with(['topics.materials'])->where('slug', $slug)->firstOrFail();

        if ($material->topic->course_id !== $course->id) {
            abort(404);
        }

        $completedIds = MaterialProgress::where('user_id', $userId)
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
        $userId = Auth::id();
        $existing = MaterialProgress::where('user_id', $userId)
            ->where('material_id', $material->id)
            ->first();

        if ($existing && $existing->is_completed) {
            $existing->update(['is_completed' => false, 'completed_at' => null]);
            $message = 'Materi ditandai belum selesai.';
        } else {
            MaterialProgress::updateOrCreate(
                ['user_id' => $userId, 'material_id' => $material->id],
                ['session_key' => 'user_' . $userId, 'is_completed' => true, 'completed_at' => now()]
            );
            $message = 'Materi berhasil diselesaikan!';
        }

        if ($request->filled('next_url')) {
            return redirect($request->input('next_url'))->with('success', $message);
        }

        return back()->with('success', $message);
    }

    private function ensureAdmin(): void
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin / Instruktur.');
        }
    }

    public function manage()
    {
        $this->ensureAdmin();
        $courses = Course::with(['topics.materials'])->latest()->get();
        return view('lms.manage', compact('courses'));
    }

    public function builder()
    {
        $this->ensureAdmin();
        $courses = Course::with(['topics'])->latest()->get();
        $editingMaterial = null;
        return view('lms.builder', compact('courses', 'editingMaterial'));
    }

    public function editBuilderMaterial(Material $material)
    {
        $this->ensureAdmin();
        $courses = Course::with(['topics'])->latest()->get();
        $editingMaterial = $material;
        return view('lms.builder', compact('courses', 'editingMaterial'));
    }

    public function updateBuilderMaterial(Request $request, Material $material)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'topic_id' => 'required|exists:topics,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:article,video,modul',
            'duration_minutes' => 'required|integer|min:1|max:300',
            'blocks_json' => 'required|string',
        ]);

        $blocks = json_decode($data['blocks_json'], true);
        if (!is_array($blocks) || count($blocks) === 0) {
            return back()->withInput()->withErrors(['blocks_json' => 'Tambahkan minimal 1 blok konten ke dalam canvas sebelum menyimpan.']);
        }

        $material->update([
            'topic_id' => $data['topic_id'],
            'title' => $data['title'],
            'type' => $data['type'],
            'duration_minutes' => $data['duration_minutes'],
            'blocks' => $blocks,
        ]);

        $topic = Topic::with('course')->findOrFail($data['topic_id']);

        return redirect()->route('lms.material', [$topic->course->slug, $material->id])
            ->with('success', 'Perubahan materi dari Canvas Builder berhasil disimpan!');
    }

    public function uploadBuilderImage(Request $request)
    {
        $this->ensureAdmin();
        $request->validate([
            'image' => 'required|image|max:5120', // max 5MB
        ]);

        $file = $request->file('image');
        $dir = public_path('uploads/materials');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'mat_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return response()->json([
            'url' => '/uploads/materials/' . $filename,
        ]);
    }

    public function storeBuilderMaterial(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'topic_id' => 'required|exists:topics,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:article,video,modul',
            'duration_minutes' => 'required|integer|min:1|max:300',
            'blocks_json' => 'required|string',
        ]);

        $blocks = json_decode($data['blocks_json'], true);
        if (!is_array($blocks) || count($blocks) === 0) {
            return back()->withInput()->withErrors(['blocks_json' => 'Tambahkan minimal 1 blok konten ke dalam canvas sebelum menyimpan.']);
        }

        $maxOrder = Material::where('topic_id', $data['topic_id'])->max('order') ?? 0;

        $material = Material::create([
            'topic_id' => $data['topic_id'],
            'order' => $maxOrder + 1,
            'title' => $data['title'],
            'type' => $data['type'],
            'duration_minutes' => $data['duration_minutes'],
            'content' => '<p>Materi disusun menggunakan Canvas Builder.</p>',
            'blocks' => $blocks,
        ]);

        $topic = Topic::with('course')->findOrFail($data['topic_id']);

        return redirect()->route('lms.material', [$topic->course->slug, $material->id])
            ->with('success', 'Materi dari Canvas Builder berhasil disimpan!');
    }

    public function storeCourse(Request $request)
    {
        $this->ensureAdmin();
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
        $this->ensureAdmin();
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
        $this->ensureAdmin();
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
