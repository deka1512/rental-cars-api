<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;use App\Domain\Finance\Services\PaymentService;use App\Models\{Payment,Reservation};use Illuminate\Http\Request;
class PaymentController extends Controller{
 public function index(Request $r){$q=Payment::with('reservation.customer')->when($r->filled('status'),fn($q)=>$q->where('status',$r->status))->when($r->filled('reservation_id'),fn($q)=>$q->where('reservation_id',$r->reservation_id));return response()->json($q->latest()->paginate(min((int)$r->input('per_page',15),100)));}
 public function store(Request $r,Reservation $reservation,PaymentService $service){$d=$r->validate(['amount'=>'required|numeric|min:0.01','currency_code'=>'required|in:USD,CDF','payment_method'=>'required|in:cash,mobile_money,bank_transfer,card,other','transaction_reference'=>'nullable|string|max:150','notes'=>'nullable|string']);$payment=$service->record($reservation,(string)$d['amount'],$d['currency_code'],$d['payment_method'],$r->user()->id,$d['transaction_reference']??null);return response()->json(['data'=>$payment],201);}
}