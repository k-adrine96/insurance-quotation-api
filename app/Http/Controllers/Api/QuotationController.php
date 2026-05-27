<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\QuotationRequest;
use App\Http\Controllers\Controller;
use App\Services\QuotationService;
use Exception;

class QuotationController extends Controller
{
    /**
     * Makes the QuotationService available via injection.
     */
    public function __construct(private QuotationService $quotationService)
    {
        //
    }

    /**
     * Checks and stores the quotation data.
     */
    public function store(QuotationRequest $request)
    {
        try {
            $quotation = $this->quotationService
                ->generateQuotation($request->validated());

            return response()->json($quotation, 200); 

        } catch (Exception $exception) {
            
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
