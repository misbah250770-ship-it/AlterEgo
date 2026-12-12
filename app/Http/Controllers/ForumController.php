<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Post;
use App\Models\PostVote;
use App\Models\Report;
use App\Models\Thread;
use App\Notifications\AlterEgoNotification;
use App\Services\GamificationService;
use App\Services\MarkdownService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ForumController extends Controller
{
    public function index(Request $request): View
    {
        $query = Thread::with(['user', 'course'])
            ->withCount('posts')
            ->orderByDesc('is_pinned')
            ->latest();

        if ($courseSlug = $request->input('course')) {
            if ($courseSlug === 'general') {
                $query->whereNull('course_id');
            } else {
                $query->whereHas('course', fn ($q) => $q->where('slug', $courseSlug));
            }
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $threads = $query->paginate(12)->withQueryString();
        $courses = Course::published()->orderBy('title_id')->get();

        return view('forum.index', compact('threads', 'courses'));
    }

    public function show(Request $request, Thread $thread, MarkdownService $markdown): View
    {
        $thread->increment('views_count');
        $thread->load(['user', 'course', 'posts.user']);

        $votedPostIds = [];
        if ($user = $request->user()) {
            $votedPostIds = PostVote::where('user_id', $user->id)
                ->whereIn('post_id', $thread->posts->pluck('id'))
                ->pluck('post_id')
                ->all();
        }

        return view('forum.show', compact('thread', 'votedPostIds', 'markdown'));
    }

    public function storeThread(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:200'],
            'body' => ['required', 'string', 'min:10', 'max:5000'],
            'course_id' => ['nullable', 'exists:courses,id'],
        ]);

        $thread = Thread::create([
            'user_id' => $request->user()->id,
            'course_id' => $validated['course_id'] ?? null,
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return redirect()->route('forum.show', $thread)->with('toast', __('ui.thread_created'));
    }

    public function storePost(Request $request, Thread $thread, GamificationService $gamification): RedirectResponse
    {
        abort_if($thread->is_locked, 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:4000'],
        ]);

        $post = Post::create([
            'thread_id' => $thread->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        $gamification->awardXp(
            $request->user(),
            10,
            'forum_post',
            $post->id,
            'Berkontribusi di forum diskusi',
            'Contributed to the discussion forum'
        );

        if ($thread->user_id !== $request->user()->id) {
            $thread->user->notify(new AlterEgoNotification(
                kind: 'forum',
                titleId: 'Balasan Baru di Forum',
                titleEn: 'New Forum Reply',
                messageId: "{$request->user()->name} membalas diskusi: {$thread->title}",
                messageEn: "{$request->user()->name} replied to: {$thread->title}",
                url: route('forum.show', $thread),
            ));
        }

        return back()->with('toast', __('ui.reply_posted'));
    }

    public function votePost(Request $request, Post $post): RedirectResponse
    {
        $user = $request->user();
        $existing = PostVote::where('post_id', $post->id)->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $post->decrement('upvotes_count');
        } else {
            PostVote::create([
                'post_id' => $post->id,
                'user_id' => $user->id,
                'value' => 1,
            ]);
            $post->increment('upvotes_count');
        }

        return back();
    }

    public function markBestAnswer(Request $request, Thread $thread, Post $post): RedirectResponse
    {
        Gate::authorize('markBest', $thread);
        abort_unless($post->thread_id === $thread->id, 404);

        $thread->posts()->update(['is_best_answer' => false]);
        $post->update(['is_best_answer' => true]);
        $thread->update(['best_post_id' => $post->id]);

        return back()->with('toast', __('ui.best_answer_marked'));
    }

    public function report(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reportable_type' => ['required', 'in:thread,post'],
            'reportable_id' => ['required', 'integer'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $class = $validated['reportable_type'] === 'thread' ? Thread::class : Post::class;
        $class::findOrFail($validated['reportable_id']);

        Report::create([
            'reporter_id' => $request->user()->id,
            'reportable_type' => $class,
            'reportable_id' => $validated['reportable_id'],
            'reason' => $validated['reason'],
        ]);

        return back()->with('toast', __('ui.report_submitted'));
    }

    public function destroyThread(Thread $thread): RedirectResponse
    {
        Gate::authorize('delete', $thread);
        $thread->delete();

        return redirect()->route('forum.index')->with('toast', __('ui.deleted_success'));
    }

    public function destroyPost(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return back()->with('toast', __('ui.deleted_success'));
    }
}
