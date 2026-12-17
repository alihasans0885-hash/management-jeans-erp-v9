<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ProductionOrder;
use App\Models\Purchase;
use App\Models\QualityInspection;
use App\Models\Sale;
use Illuminate\Support\Facades\Http;

class AiSummaryController extends Controller
{
    public function __invoke()
    {
        $key = config('services.anthropic.key');
        if (! $key) {
            return response()->json(['message' => 'AI is not set up. Add ANTHROPIC_API_KEY to the .env file.'], 503);
        }

        // Only totals are sent. No customer, supplier or employee details.
        $figures = [
            'sales_total' => (float) Sale::sum('total_amount'),
            'customer_due' => (float) Sale::sum('due_amount'),
            'purchase_total' => (float) Purchase::sum('total_amount'),
            'supplier_due' => (float) Purchase::sum('due_amount'),
            'expense_total' => (float) Expense::sum('amount'),
            'production_target_qty' => (float) ProductionOrder::sum('target_quantity'),
            'production_output_qty' => (float) ProductionOrder::sum('produced_quantity'),
            'inspected_qty' => (float) QualityInspection::sum('inspected_quantity'),
            'rejected_qty' => (float) QualityInspection::sum('rejected_quantity'),
        ];

        try {
            $response = Http::withHeaders(['x-api-key' => $key, 'anthropic-version' => '2023-06-01'])
                ->timeout(30)
                ->post('https://api.anthropic.com/v1/messages', [
                    'model' => config('services.anthropic.model'),
                    'max_tokens' => 600,
                    'system' => 'You are a business analyst for a jeans manufacturer. Reply in plain English without markdown: a short overview, key risks, and three actions. Use only the figures given. Amounts are in BDT.',
                    'messages' => [['role' => 'user', 'content' => json_encode($figures)]],
                ])->throw();
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['message' => 'The AI service did not respond. Check the API key and internet connection.'], 502);
        }

        $summary = collect($response->json('content'))->where('type', 'text')->pluck('text')->implode("\n");

        return response()->json(['summary' => $summary]);
    }
}
