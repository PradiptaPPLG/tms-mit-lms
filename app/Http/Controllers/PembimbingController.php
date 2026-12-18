<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PembimbingController extends Controller
{
    private function ensurePembimbing(): void
    {
        if (!Auth::user()?->isPembimbing()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Pembimbing.');
        }
    }

    private function ensureOwnsCourse(Course $course): void
    {
        $this->ensurePembimbing();
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke program pelatihan ini.');
        }
    }

    public function index()
    {
        $this->ensurePembimbing();
        $courses = Course::with(['topics', 'students'])
            ->where('instructor_id', Auth::id())
            ->latest()
            ->get();

        return view('lms.pembimbing-kurikulum', compact('courses'));
    }

    public function storeCourse(Request $request)
    {
        $this->ensurePembimbing();
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'level' => 'required|string|max:100',
            'duration_hours' => 'required|integer|min:1|max:500',
            'description' => 'nullable|string',
        ]);

        Course::create([
            'instructor_id' => Auth::id(),
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::lower(Str::random(4)),
            'category' => $data['category'],
            'level' => $data['level'],
            'instructor_name' => Auth::user()->name,
            'duration_hours' => $data['duration_hours'],
            'description' => $data['description'] ?? null,
            'is_published' => true,
        ]);

        return back()->with('success', 'Program pelatihan berhasil ditambahkan. Klik program untuk menambah topik & peserta.');
    }

    public function showCourse(Course $course)
    {
        $this->ensureOwnsCourse($course);
        $course->load(['topics.submissions.user', 'students']);

        $enrolledIds = $course->students->pluck('id')->toArray();
        $availableStudents = User::where('role', 'peserta')
            ->whereNotIn('id', $enrolledIds)
            ->orderBy('name')
            ->get();

        return view('lms.pembimbing-course', compact('course', 'availableStudents'));
    }

    public function storeTopic(Request $request, Course $course)
    {
        $this->ensureOwnsCourse($course);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
        ]);

        $maxOrder = Topic::where('course_id', $course->id)->max('order') ?? 0;

        $topic = Topic::create([
            'course_id' => $course->id,
            'order' => $maxOrder + 1,
            'title' => $data['title'],
            'summary' => $data['summary'] ?? null,
            'blocks' => [],
        ]);

        return redirect()->route('pembimbing.topic.canvas', $topic->id)
            ->with('success', 'Topik baru dibuat! Silakan susun materinya di Canvas.');
    }

    public function enrollStudent(Request $request, Course $course)
    {
        $this->ensureOwnsCourse($course);
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $student = User::where('id', $data['user_id'])->where('role', 'peserta')->firstOrFail();
        $course->students()->syncWithoutDetaching([$student->id]);

        return back()->with('success', $student->name . ' berhasil ditambahkan ke program ini.');
    }

    public function removeStudent(Course $course, User $user)
    {
        $this->ensureOwnsCourse($course);
        $course->students()->detach($user->id);
        return back()->with('success', $user->name . ' dihapus dari program ini.');
    }

    public function editTopicCanvas(Topic $topic)
    {
        $this->ensureOwnsCourse($topic->course);
        $topic->load('course');
        return view('lms.builder', compact('topic'));
    }

    public function updateTopicCanvas(Request $request, Topic $topic)
    {
        $this->ensureOwnsCourse($topic->course);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'blocks_json' => 'required|string',
            'allow_task_upload' => 'nullable|boolean',
            'task_title' => 'nullable|string|max:255',
        ]);

        $blocks = json_decode($data['blocks_json'], true);
        if (!is_array($blocks)) {
            $blocks = [];
        }

        $topic->update([
            'title' => $data['title'],
            'summary' => $data['summary'] ?? null,
            'blocks' => $blocks,
            'allow_task_upload' => $request->boolean('allow_task_upload'),
            'task_title' => $data['task_title'] ?? null,
        ]);

        return redirect()->route('pembimbing.course.show', $topic->course_id)
            ->with('success', 'Topik "' . $topic->title . '" berhasil disimpan!');
    }

    public function uploadFile(Request $request)
    {
        $this->ensurePembimbing();
        $request->validate([
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,ppt,pptx,xls,xlsx,zip,txt',
        ]);

        $file = $request->file('file');
        $dir = public_path('uploads/materials');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $safeExt = $file->extension() ?: 'bin';
        $safeName = 'file_' . time() . '_' . Str::random(6) . '.' . $safeExt;
        $originalName = $file->getClientOriginalName();
        $file->move($dir, $safeName);

        return response()->json([
            'url' => '/uploads/materials/' . $safeName,
            'name' => $originalName,
        ]);
    }
}
