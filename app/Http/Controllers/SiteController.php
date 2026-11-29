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

        return back()->with('success', 'Thanks! Nightbay will follow up as soon as triage capacity allows.');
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
            'emergency-triage' => [
                'title' => 'Emergency Triage',
                'summary' => 'Acuity scoring at the door.',
                'body' => 'Nightbay stores acuity, vitals, and oxygen notes on one triage board.',
                'image' => 'https://images.unsplash.com/photo-1628009368272-701c79ae1a8a?auto=format&fit=crop&w=1600&q=80',
            ],
            'critical-stabilization' => [
                'title' => 'Critical Stabilization',
                'summary' => 'Fluids, oxygen, and monitoring.',
                'body' => 'Stabilization jobs publish interventions and the next vitals window.',
                'image' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'overnight-icu' => [
                'title' => 'Overnight ICU',
                'summary' => 'Round cadence with family updates.',
                'body' => 'ICU jobs attach round times and callback windows.',
                'image' => 'https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=1600&q=80',
            ],
            'trauma-surgery-window' => [
                'title' => 'Trauma Surgery Window',
                'summary' => 'Urgent OR when trauma needs it.',
                'body' => 'Trauma jobs flag consent, imaging, and OR readiness.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'toxicology-path' => [
                'title' => 'Toxicology Path',
                'summary' => 'Ingestion and exposure pathways.',
                'body' => 'Tox jobs store agent notes and decontamination steps.',
                'image' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&fit=crop&w=1600&q=80',
            ],
            'primary-clinic-callback' => [
                'title' => 'Primary Clinic Callback',
                'summary' => 'Updates back to the day clinic.',
                'body' => 'Callback jobs flag when the primary clinic needs discharge notes.',
                'image' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
