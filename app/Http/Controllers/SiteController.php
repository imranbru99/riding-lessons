<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Saddlegate will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'assessment-ride' => [
                'title' => 'Assessment Ride',
                'summary' => 'Placement ride to match level, goals, and suitable school horses.',
                'body' => 'Saddlegate starts with an assessment so group or private placement is honest — not optimistic marketing.',
                'image' => 'https://images.unsplash.com/photo-1511886929837-354d827aa814?auto=format&fit=crop&w=1600&q=80',
            ],
            'group-lesson' => [
                'title' => 'Group Lesson',
                'summary' => 'Small-group English lessons with shared ring time and clear progress notes.',
                'body' => 'Groups stay small so each rider gets coaching, not just circling the rail.',
                'image' => 'https://images.unsplash.com/photo-1566251037378-85b29b629f63?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-coaching' => [
                'title' => 'Private Coaching',
                'summary' => 'One-on-one lessons for seat, flatwork, or poles with tailored homework.',
                'body' => 'Private sessions store focus notes so the next ride continues the same plan.',
                'image' => 'https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1600&q=80',
            ],
            'school-horse-lease' => [
                'title' => 'School Horse Lease Add-On',
                'summary' => 'Limited lease rides on assigned school horses with care expectations.',
                'body' => 'Lease add-ons include workload caps so favorite mounts stay sound for the program.',
                'image' => 'https://images.unsplash.com/photo-1598974357801-cbca100e65d3?auto=format&fit=crop&w=1600&q=80',
            ],
            'show-coaching' => [
                'title' => 'Show Coaching',
                'summary' => 'Show-day schooling, braiding logistics notes, and entry checklist support.',
                'body' => 'Show packages coordinate schooling slots and packing lists so families are not improvising at 5am.',
                'image' => 'https://images.unsplash.com/photo-1464226184886-96c4f9d4b2f7?auto=format&fit=crop&w=1600&q=80',
            ],
            'adult-intensive' => [
                'title' => 'Adult Beginner Intensive',
                'summary' => 'Compressed lesson blocks for adults returning or starting English riding.',
                'body' => 'Intensives respect adult schedules while still building balance before canter work.',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
