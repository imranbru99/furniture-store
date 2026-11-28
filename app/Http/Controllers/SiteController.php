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

        return back()->with('success', 'Thanks! Timberlane will follow up within one business day.');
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
            'sofa-sectional' => [
                'title' => 'Sofa / Sectional',
                'summary' => 'Floor models and special-order sofas with fabric notes.',
                'body' => 'Timberlane saves fabric and configuration so delivery matches what you sat on.',
                'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1600&q=80',
            ],
            'dining-set' => [
                'title' => 'Dining Set',
                'summary' => 'Tables and seating sized for real Charlotte dining rooms.',
                'body' => 'We measure with you and note chair counts on the order ticket.',
                'image' => 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1600&q=80',
            ],
            'bedroom-suite' => [
                'title' => 'Bedroom Suite',
                'summary' => 'Beds, dressers, and nightstands as matched or mixed sets.',
                'body' => 'Suite tickets track finish codes across pieces for warehouse picking.',
                'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80',
            ],
            'design-consult' => [
                'title' => 'Design Consult',
                'summary' => 'Showroom or in-home layout and finish guidance.',
                'body' => 'Consult notes become the order brief — not a forgotten chat.',
                'image' => 'https://images.unsplash.com/photo-1567538096630-e0c55ce624b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'white-glove-delivery' => [
                'title' => 'White-Glove Delivery',
                'summary' => 'Scheduled delivery with placement and packaging removal.',
                'body' => 'Delivery windows are booked against crew capacity in the ERP.',
                'image' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=80',
            ],
            'special-order-fabric' => [
                'title' => 'Special-Order Fabric',
                'summary' => 'Custom fabrics and finishes with deposit tracking.',
                'body' => 'Lead times and deposits stay visible until the piece arrives.',
                'image' => 'https://images.unsplash.com/photo-1631679706909-1844bbd07221?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
