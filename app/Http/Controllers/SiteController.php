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

        return back()->with('success', 'Thanks! Riverbloom will follow up within one business day.');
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
            'new-client-consult' => [
                'title' => 'New Client Consult',
                'summary' => 'History-first consult to confirm fit, timing, and care model.',
                'body' => 'Riverbloom reviews medical history and preferences so enrollment decisions are clear before prenatal visits begin.',
                'image' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80',
            ],
            'prenatal-care' => [
                'title' => 'Prenatal Care Visits',
                'summary' => 'Scheduled prenatal visits with labs coordination and education.',
                'body' => 'Visit cadence and education notes live on the care plan so questions are answered before late pregnancy.',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80',
            ],
            'birth-attendance' => [
                'title' => 'Birth Attendance',
                'summary' => 'Midwifery attendance for enrolled clients with on-call coverage.',
                'body' => 'Birth kits, call logs, and transfer notes stay on the job record for continuity.',
                'image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80',
            ],
            'postpartum-checkup' => [
                'title' => 'Postpartum Checkups',
                'summary' => 'Postpartum visits for parent and newborn wellness follow-up.',
                'body' => 'Checkups document recovery markers and feeding support referrals without losing the prenatal story.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80',
            ],
            'well-person-visit' => [
                'title' => 'Well-Person Follow-Up',
                'summary' => 'Interval well-person visits for established clients between pregnancies.',
                'body' => 'Follow-ups keep preventive care on the calendar without restarting intake from scratch.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'collaborative-care-plan' => [
                'title' => 'Collaborative Care Plan',
                'summary' => 'Shared plans when specialists or hospital partners join the care team.',
                'body' => 'Collaboration notes spell who leads which decisions so families are not stuck between offices.',
                'image' => 'https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
