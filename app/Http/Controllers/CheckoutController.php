<?php
namespace App\Http\Controllers;
use App\Models\{Order, Payment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class CheckoutController extends Controller {
    private function sign(string $msg): string { return base64_encode(hash_hmac('sha256', $msg, config('services.esewa.secret'), true)); }

    public function show() {
        $items = auth()->user()->cartItems()->with('product')->get();
        abort_if($items->isEmpty(), 404);
        return view('checkout', compact('items'));
    }
    public function place(Request $r) {
        $d = $r->validate(['phone' => 'required', 'address' => 'required', 'payment_method' => 'required|in:esewa,cod']);
        $user = auth()->user(); $items = $user->cartItems()->with('product')->get();
        abort_if($items->isEmpty(), 404);
        $order = DB::transaction(function () use ($user, $items, $d) {
            $o = Order::create(['user_id' => $user->id, 'total' => $items->sum(fn($i) => $i->quantity * $i->product->price), 'payment_method' => $d['payment_method'],
                'phone' => $d['phone'], 'address' => $d['address'], 'transaction_uuid' => uniqid('HS')]);
            foreach ($items as $i) $o->items()->create(['product_id' => $i->product_id, 'quantity' => $i->quantity, 'price' => $i->product->price]);
            $user->update(['phone' => $d['phone'], 'address' => $d['address']]);
            return $o;
        });
        if ($d['payment_method'] === 'cod') { $this->finalize($order, 'cod', null, 'pending'); return redirect('/profile')->with('ok', 'Order placed!'); }
        $total = number_format($order->total, 2, '.', ''); $code = config('services.esewa.code');
        return view('esewa', ['url' => config('services.esewa.url'), 'f' => [
            'amount' => $total, 'tax_amount' => '0', 'total_amount' => $total, 'transaction_uuid' => $order->transaction_uuid, 'product_code' => $code,
            'product_service_charge' => '0', 'product_delivery_charge' => '0', 'success_url' => route('esewa.success'), 'failure_url' => route('esewa.failure'),
            'signed_field_names' => 'total_amount,transaction_uuid,product_code',
            'signature' => $this->sign("total_amount=$total,transaction_uuid={$order->transaction_uuid},product_code=$code")]]);
    }
    public function esewaSuccess(Request $r) {
        $data = json_decode(base64_decode((string) $r->data), true);
        abort_unless($data, 400);
        $msg = collect(explode(',', $data['signed_field_names']))->map(fn($k) => "$k={$data[$k]}")->implode(',');
        $order = Order::where('transaction_uuid', $data['transaction_uuid'])->firstOrFail();
        if (hash_equals($this->sign($msg), $data['signature']) && $data['status'] === 'COMPLETE' && $order->payment_status === 'unpaid') {
            $this->finalize($order, 'esewa', $data['transaction_code'] ?? null, 'paid');
            return redirect('/profile')->with('ok', 'Payment successful!');
        }
        return redirect('/cart')->with('ok', 'Payment could not be verified.');
    }
    public function esewaFailure() { return redirect('/cart')->with('ok', 'Payment cancelled or failed.'); }

    private function finalize(Order $o, string $method, ?string $code, string $payStatus): void {
        DB::transaction(function () use ($o, $method, $code, $payStatus) {
            $o->update(['payment_status' => $payStatus === 'paid' ? 'paid' : 'unpaid', 'status' => 'processing']);
            Payment::create(['order_id' => $o->id, 'method' => $method, 'amount' => $o->total, 'transaction_code' => $code, 'status' => $payStatus]);
            foreach ($o->items as $i) $i->product->decrement('stock', $i->quantity);
            $o->user->cartItems()->delete();
        });
    }
}
