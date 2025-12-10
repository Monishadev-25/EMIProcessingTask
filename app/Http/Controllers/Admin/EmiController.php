<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EmiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class EmiController extends Controller
{
    protected $emiService;
    public function __construct(EmiService $emiService) { $this->emiService = $emiService; }

    // show Process Data button and existing emi_details table
    public function index()
    {
        $emiTableExists = \Schema::hasTable('emi_details');
        $rows = [];
        $columns = [];
        if ($emiTableExists) {
            $rows = DB::select('SELECT * FROM `emi_details` ORDER BY clientid');
            if (count($rows) > 0) {
                $columns = array_keys((array)$rows[0]);
            }
        }
        return view('admin.emi.index', compact('rows','columns','emiTableExists'));
    }

    // perform the processing
    public function process(Request $request)
    {
        try {
            $result = $this->emiService->process();
            return redirect()->route('admin.emi.index')->with('success', "Processed: {$result['rowsInserted']} rows; created columns: ".implode(', ', $result['columns']));
        } catch (\Exception $e) {
            return redirect()->route('admin.emi.index')->with('error', $e->getMessage());
        }
    }
}
