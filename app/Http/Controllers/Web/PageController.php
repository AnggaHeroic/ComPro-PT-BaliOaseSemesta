<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ContactPageRequest;
use App\Services\ActivityService;
use App\Services\PageContentService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private ActivityService $activityService, private PageContentService $pageContentService) {}

    public function home(): View
    {
        return view('web.home', ['activities' => $this->activityService->cards(), 'content' => $this->pageContentService->resolve('home')]);
    }

    public function about(): View
    {
        return view('web.about', ['content' => $this->pageContentService->resolve('about')]);
    }

    public function contact(ContactPageRequest $request): View
    {
        return view('web.contact', ['subject' => $request->validated('perihal') ?? '', 'content' => $this->pageContentService->resolve('contact')]);
    }
}
