<?php

namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * @var SearchService The search service instance
     */
    protected $searchService;

    /**
     * Create a new SearchController instance.
     *
     * @param SearchService $searchService The search service
     */
    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Handle search requests.
     */
    public function __invoke(Request $request)
    {
        // Check if we have any search parameters
        $query = $request->input('q');
        $category = $request->input('category');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        if (!$query && !$category && !$dateFrom && !$dateTo) {
            return redirect()->route('home');
        }

        // Use the search service to perform the search
        $searchResults = $this->searchService->searchNews($request);

        return view('search.results', $searchResults);
    }
}
