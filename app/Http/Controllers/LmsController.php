<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Topic;
use App\Models\TopicSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LmsController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.peserta');
        }
        if ($user->isPembimbing()) {
            return redirect()->route('pembimbing.kurikulum');
        }

        $category = $request->get('category', 'all');
        $search = trim((string) $request->get('q', ''));

        $coursesQuery = $user->enrolledCourses()->with(['topics', 'instructor'])->where('is_published', true);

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

        $courses = $coursesQuery->latest('courses.created_at')->get();
        $categories = $user->enrolledCourses()->distinct()->pluck('category');

        $totalTopicsAll = $courses->sum(fn ($c) => $c->topics->count());

        return view('lms.index', compact('courses', 'categories', 'category', 'search', 'totalTopicsAll'));
    }

    public function showCourse(string $slug)
    {
        $user = Auth::user();
        $course = Course::with(['topics', 'instructor'])->where('slug', $slug)->firstOrFail();

        if ($user->isPeserta() && !$course->students()->where('users.id', $user->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada program pelatihan ini.');
        }

        $firstTopic = $course->topics->first();

        return view('lms.course', compact('course', 'firstTopic'));
    }

    public function showTopic(string $slug, Topic $topic)
    {
        $user = Auth::user();
        $course = Course::with(['topics'])->where('slug', $slug)->firstOrFail();

        if ($topic->course_id !== $course->id) {
            abort(404);
        }

        if ($user->isPeserta() && !$course->students()->where('users.id', $user->id)->exists()) {
            abort(403, 'Anda belum terdaftar pada program pelatihan ini.');
        }

        $topics = $course->topics->values();
        $currentIdx = $topics->search(fn ($t) => $t->id === $topic->id);
        $prevTopic = ($currentIdx !== false && $currentIdx > 0) ? $topics[$currentIdx - 1] : null;
        $nextTopic = ($currentIdx !== false && $currentIdx < $topics->count() - 1) ? $topics[$currentIdx + 1] : null;

        $mySubmissions = TopicSubmission::where('topic_id', $topic->id)
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('lms.topic', compact('course', 'topic', 'prevTopic', 'nextTopic', 'mySubmissions'));
    }

    public function submitTopicTask(Request $request, string $slug, Topic $topic)
    {
        $user = Auth::user();
        $course = Course::where('slug', $slug)->firstOrFail();

        if ($topic->course_id !== $course->id || !$topic->allow_task_upload) {
            abort(403, 'Upload tugas tidak diaktifkan pada topik ini.');
        }

        if ($user->isPeserta() && !$course->students()->where('users.id', $user->id)->exists()) {
            abort(403);
        }

        $data = $request->validate([
            'task_file' => 'required|file|max:10240',
            'notes' => 'nullable|string|max:1000',
        ]);

        $file = $request->file('task_file');
        $dir = public_path('uploads/submissions');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $safeName = 'sub_' . $user->id . '_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
        $originalName = $file->getClientOriginalName();
        $file->move($dir, $safeName);

        TopicSubmission::create([
            'topic_id' => $topic->id,
            'user_id' => $user->id,
            'file_path' => '/uploads/submissions/' . $safeName,
            'file_name' => $originalName,
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('success', 'Tugas berhasil dikumpulkan!');
    }
}
