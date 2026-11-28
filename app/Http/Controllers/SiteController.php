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

        return back()->with('success', 'Thanks! Arcbound will follow up within one business day — sooner for outages.');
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
            'electrical-service-call' => [
                'title' => 'Electrical Service Call',
                'summary' => 'Diagnostics for breakers, outlets, and lighting faults with written findings.',
                'body' => 'Arcbound troubleshoots dead circuits and nuisance trips, documents root cause, and quotes a fix before opening walls.',
                'image' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1600&q=80',
            ],
            'panel-upgrade' => [
                'title' => 'Panel Upgrade',
                'summary' => 'Service upgrades and panel replacements with load calculations and permit support.',
                'body' => 'We size the panel for current and planned loads, coordinate utility disconnects, and leave a labeled schedule you can read.',
                'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1600&q=80',
            ],
            'rewire-remodel' => [
                'title' => 'Rewire / Remodel Wiring',
                'summary' => 'Rough-in and finish wiring for kitchens, additions, and gut renovations.',
                'body' => 'Remodel wiring includes device schedules and inspection checkpoints so drywall and paint crews are not waiting on mystery boxes.',
                'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80',
            ],
            'lighting-install' => [
                'title' => 'Lighting Install',
                'summary' => 'Recessed, exterior, and fixture upgrades with dimmer and control planning.',
                'body' => 'Lighting packages match fixture counts to circuit capacity and control type so rooms feel intentional — not overlit.',
                'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80',
            ],
            'ev-charger-circuit' => [
                'title' => 'EV Charger Circuit',
                'summary' => 'Dedicated circuits and disconnects for Level 2 chargers after a load review.',
                'body' => 'We confirm panel capacity, run the circuit, and leave the install ready for your charger brand’s final hookup.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'generator-transfer' => [
                'title' => 'Generator Transfer Switch',
                'summary' => 'Automatic or manual transfer switch installs coordinated with generator vendors.',
                'body' => 'Transfer work includes clear labeling and test procedures so standby power is not a weekend surprise.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
