<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\House;
use App\Models\Interest;
use App\Services\HouseService;
use App\Services\MortgageService;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    protected $houseService;

    protected $mortgageService;

    public function __construct(HouseService $houseService, MortgageService $mortgageService)
    {
        $this->houseService = $houseService;
        $this->mortgageService = $mortgageService;
    }

    //
    public function index()
    {
        $data = $this->houseService->getCategoriesAndCities(); 
        $data['articles'] = Article::with(['category', 'author'])
        ->where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->latest('published_at')
        ->take(3)
        ->get();

        return view('front.index', $data);
    }

    public function search(Request $request)
    {
        $data = $this->houseService->searchHouses($request->all());

        return view('front.search', $data);
    }

    public function category(Category $category)
    {
        $category->load(['house']);

        return view('front.category', compact('category'));
    }

    public function details(House $house)
    {
        $houseDetails = $this->houseService->getHouseDetails($house);
        $house->increment('views');

        return view('front.details', compact('houseDetails'));
    }

    public function interest(Interest $interest)
    {
        return view('customer.mortgages.request_mortagage', compact('interest'));
    }

    public function request_interest(Request $request)
    {
        $this->mortgageService->handleInterestRequest($request);

        return redirect()->route('front.request_success');
    }

    public function request_success()
    {
        $interest = $this->mortgageService->getInterestFromSession();
        if (! $interest) {
            return redirect()->route('front.index')->with('error', 'Invalid request, Please Try Again.');
        }

        return view('customer.mortagages.success_request', compact('intereset'));
    }

    public function pricing()
    {
        return view('front.pricing');
    }

    public function simulasi()
    {
        return view('front.simulation');
    }

    public function show($slug)
    {
        $house = House::where('slug', $slug)->firstOrFail();

        $house->increment('views');

        return view('front.details', compact('house'));
    }
}
