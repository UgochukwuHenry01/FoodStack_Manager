<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderPlaced;

class CheckoutController extends Controller
{
    /**
     * Initialize a Paystack transaction and return authorization url
     */
    public function pay(Request $request)
    {
        if (is_string($request->input('cart'))) {
            $request->merge([
                'cart' => json_decode($request->input('cart'), true),
            ]);
        }

        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'address' => 'required|string',
            'cart' => 'required|array|min:1',
        ]);

        $cart = $request->cart;

        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] ?? 0) * ($item['qty'] ?? 1);
        }

        if ($total <= 0) {
            return response()->json(['message' => 'Invalid cart total'], 422);
        }

        $amountKobo = (int) round($total * 100);

        $paystackSecret = config('services.paystack.secret');
        $base = rtrim(config('services.paystack.transaction_url', 'https://api.paystack.co'), '/');

        try {
            $resp = Http::withToken($paystackSecret)
                ->connectTimeout(10)
                ->timeout(30)
                ->retry(2, 500)
                ->post($base . '/transaction/initialize', [
                'email' => auth()->user()->email ?? ($request->email ?? 'no-reply@example.com'),
                'amount' => $amountKobo,
                'metadata' => [
                    'user_id' => auth()->id(),
                    'cart' => $cart,
                    'name' => $request->name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                ],
                'callback_url' => route('payment.callback'),
                ]);
        } catch (\Exception $e) {
            Log::error('Paystack init failed: '.$e->getMessage());
            return response()->json(['message' => 'Payment initialization failed'], 500);
        }

        if (! $resp->successful()) {
            Log::error('Paystack init response: '.json_encode($resp->json()));
            return response()->json(['message' => 'Payment initialization failed'], 500);
        }

        $data = $resp->json();
        $authorizationUrl = $data['data']['authorization_url'] ?? null;

        if (! $authorizationUrl) {
            return response()->json(['message' => 'Paystack did not return a checkout URL.'], 502);
        }

        if (! $request->expectsJson()) {
            return redirect()->away($authorizationUrl);
        }

        return response()->json(['authorization_url' => $authorizationUrl]);
    }

    /**
     * Paystack callback/verify handler
     */
    public function handle_Callback(Request $request)
    {
        $reference = $request->query('reference');
        if (! $reference) {
            return redirect()->route('cart.index')->with('error', 'No payment reference provided.');
        }

        $paystackSecret = config('services.paystack.secret');
        $base = rtrim(config('services.paystack.transaction_url', 'https://api.paystack.co'), '/');

        try {
            $resp = Http::withToken($paystackSecret)->get($base . '/transaction/verify/' . $reference);
        } catch (\Exception $e) {
            Log::error('Paystack verify failed: '.$e->getMessage());
            return redirect()->route('cart.index')->with('error', 'Payment verification failed.');
        }

        if (! $resp->successful()) {
            Log::error('Paystack verify response: '.json_encode($resp->json()));
            return redirect()->route('cart.index')->with('error', 'Payment verification failed.');
        }

        $res = $resp->json();

        if (isset($res['status']) && $res['status'] && isset($res['data']['status']) && $res['data']['status'] == 'success') {
            $meta = $res['data']['metadata'] ?? [];
            $cart = $meta['cart'] ?? [];
            $userId = $meta['user_id'] ?? auth()->id();

            if (! $userId) {
                return redirect()->route('cart.index')->with('error', 'Payment was verified, but the account could not be identified.');
            }

            // create orders from cart items (map to Product records first)
            $createdOrders = [];
            foreach ($cart as $item) {
                $name = $item['name'] ?? 'Item';
                $price = $item['price'] ?? 0;
                $qty = $item['qty'] ?? 1;
                $image = $item['image'] ?? null;

                // find or create a Product record to satisfy FK constraint
                $product = Product::firstOrCreate(
                    ['name' => $name, 'price' => $price, 'category' => 'food'],
                    [
                        'user_id' => $userId,
                        'description' => 'Imported from Delicious Bites',
                        'image' => $image,
                    ]
                );

                $order = Order::create([
                    'user_id' => $userId,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'total_price' => $price * $qty,
                    'status' => 'paid',
                ]);

                $order->reference = $res['data']['reference'];
                $order->save();

                $createdOrders[] = $order;
            }

            // notify admins of new orders
            $admins = User::where('is_admin', true)->get();
            if ($admins->isNotEmpty()) {
                foreach ($createdOrders as $o) {
                    Notification::send($admins, new OrderPlaced($o));
                }
            }

            // Remove the paid items so the cart reflects the completed order.
            Cart::where('user_id', $userId)->delete();

            return redirect()->route('store', ['payment' => 'success'])
                ->with('success', 'Payment successful! Your order is being processed.');
        }

        return redirect()->route('cart.index')->with('error', 'Payment not successful.');
    }
}

