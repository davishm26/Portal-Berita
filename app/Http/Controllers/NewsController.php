<?php

namespace App\Http\Controllers;

use App\Services\NewsService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    protected NewsService $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->newsService = $newsService;
    }

    public function index(Request $request)
    {
        $category = $request->get('category', 'general');

        $articles = $this->newsService->getTopHeadlines($category);

        $categories = ['general', 'technology', 'business', 'sports', 'health', 'science', 'entertainment'];

        return view('news.index', compact('articles', 'category', 'categories'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $articles = [];

        if ($query) {
            $articles = $this->newsService->searchNews($query);
        }

        return view('news.search', compact('articles', 'query'));
    }
}
