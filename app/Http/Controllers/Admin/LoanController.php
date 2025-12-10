<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\LoanRepositoryInterface;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanController extends Controller
{
    protected $repo;
    public function __construct(LoanRepositoryInterface $repo) { $this->repo = $repo; }

    public function index() {
        $loans = $this->repo->all();
        return view('admin.loans.index', compact('loans'));
    }

    public function create() {
        return view('admin.loans.create');
    }

    public function store(Request $request) {
        $request->validate([
            'clientid' => 'required|numeric|unique:loan_details,clientid',
            'num_of_payment'=>'required|integer|min:1',
            'first_payment_date'=>'required|date',
            'loan_amount'=>'required|numeric',
            'last_payment_date'=>'nullable|date',
        ]);

        $first = Carbon::parse($request->first_payment_date);
        $last = $request->last_payment_date ? Carbon::parse($request->last_payment_date) : $first->copy()->addMonths($request->num_of_payment - 1);

        $this->repo->create([
            'clientid' => $request->clientid,
            'num_of_payment'=> $request->num_of_payment,
            'first_payment_date'=> $first->format('Y-m-d'),
            'last_payment_date'=> $last->format('Y-m-d'),
            'loan_amount'=> $request->loan_amount,
        ]);

        return redirect()->route('admin.loans')->with('success','Loan saved');
    }
}
