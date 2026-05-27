<?php

namespace App\Services;

use App\Models\Quotation;
use Carbon\Carbon;
use Exception;

class QuotationService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Calculates and generates quotation.
     */
    public function generateQuotation(array $data): array
    {
        $ages = $this->parseAges($data['age']);

        $tripLength = $this->calculateTripLength(
            $data['start_date'],
            $data['end_date']
        );

        $total = 0;

        foreach($ages as $age) {
            $load = $this->getAgeLoad($age);

            $total += config('quotation.fixed_rate_per_day') * $load * $tripLength;
        }

        $quotation = Quotation::create([
            'age'         => $data['age'],
            'currency_id' => $data['currency_id'],
            'start_date'  => $data['start_date'],
            'end_date'    => $data['end_date'],
            'total'       => round($total, 2),
        ]);

        return [
            'total'       => number_format($quotation->total, 2, '.', ''),
            'currency_id' => $quotation->currency_id,
            'quotation_id'=> $quotation->id,
        ];
    }

    /**
     * Checks the format and parses the age(s).
     */
    private function parseAges(string $ages): array
    {
        $parsedAges = array_map('trim', explode(',',$ages));

        foreach($parsedAges as $age){
            if(!is_numeric($age)) {
                throw new Exception('Invalid age format.');
            }
        }

        return array_map('intval', $parsedAges);
    }

    /**
     * Calculates the trip length.
     */
    private function calculateTripLength(string $startDate, string $endDate): int
    {
        return Carbon::parse($startDate)
                ->diffInDays(Carbon::parse($endDate)) +1;
    }

    /**
     * Checks the age limitations and returns the loads by age(s).
     */
    private function getAgeLoad(int $age): float 
    {
        foreach(config('quotation.age_loads') as $range) {
            if($age >= $range['min'] && $age <= $range['max']) {
                return $range['load'];
            }
        }

        throw new Exception('Age must be between 18 and 70.');
    }
}
