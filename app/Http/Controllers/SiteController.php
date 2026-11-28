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

        return back()->with('success', 'Thanks! Vowlight will follow up within one business day.');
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
            'full-day-wedding' => [
                'title' => 'Full-Day Wedding',
                'summary' => 'Getting ready through reception with a published timeline map.',
                'body' => 'Vowlight builds coverage around your ceremony and venue windows so nothing feels rushed.',
                'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80',
            ],
            'engagement-session' => [
                'title' => 'Engagement Session',
                'summary' => 'Guided location sessions before the wedding weekend.',
                'body' => 'Engagements include location notes and outfit guidance on the booking card.',
                'image' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1600&q=80',
            ],
            'second-shooter-team' => [
                'title' => 'Second Shooter Team',
                'summary' => 'Dual coverage for large guest lists and multi-room venues.',
                'body' => 'Second shooters are scheduled against the same timeline as the lead.',
                'image' => 'https://images.unsplash.com/photo-1606216794074-735e91aa2c92?auto=format&fit=crop&w=1600&q=80',
            ],
            'heirloom-album' => [
                'title' => 'Heirloom Album',
                'summary' => 'Designed albums with revision rounds and print proofs.',
                'body' => 'Album design lives on the wedding job so gallery and book stay aligned.',
                'image' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=1600&q=80',
            ],
            'elopement-package' => [
                'title' => 'Elopement Package',
                'summary' => 'Intimate coverage for courthouse and beach ceremonies.',
                'body' => 'Elopements include a lean shot list and same-week sneak peeks when contracted.',
                'image' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=1600&q=80',
            ],
            'print-collection' => [
                'title' => 'Print Collection',
                'summary' => 'Curated prints and framed sets from wedding selects.',
                'body' => 'Print packs track paper stock inventory against the couple record.',
                'image' => 'https://images.unsplash.com/photo-1511285560929-80b456fd12aa?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
