<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\DigitalEntitlement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\PaymentGateway;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookstoreController extends Controller
{
    public function index()
    {
        return view('tenant.bookstore.index', ['products' => Product::where('is_active', true)->latest()->paginate(24)]);
    }

    public function show(Product $product)
    {
        return view('tenant.bookstore.show', compact('product'));
    }

    public function addToCart(Request $request, Product $product, TenantContext $context)
    {
        $sessionId = $request->session()->getId();
        $cart = Cart::firstOrCreate([
            'church_id' => $context->id(),
            'session_id' => $sessionId,
            'status' => 'open',
        ]);

        $item = CartItem::where('cart_id', $cart->id)->where('product_id', $product->id)->first();
        if ($item) {
            $item->increment('quantity');
        } else {
            CartItem::create([
                'church_id' => $context->id(),
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return back()->with('status', 'Added to cart.');
    }

    public function cart(Request $request, TenantContext $context)
    {
        $cart = $this->currentCart($request, $context);

        return view('tenant.bookstore.cart', ['cart' => $cart?->load('items.product')]);
    }

    public function checkout(Request $request, TenantContext $context, PaymentGateway $gateway)
    {
        $cart = $this->currentCart($request, $context);
        $cart?->load('items.product');
        abort_unless($cart && $cart->items->count(), 404);

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:191'],
            'customer_email' => ['required', 'email', 'max:191'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
        ]);

        $subtotal = $cart->items->sum(fn (CartItem $item) => (float) ($item->product->price ?? 0) * $item->quantity);
        $tax = round($subtotal * 0, 2);

        $order = DB::transaction(function () use ($cart, $data, $subtotal, $tax, $gateway): Order {
            $order = Order::create(array_merge($data, [
                'church_id' => $cart->church_id,
                'user_id' => auth()->id(),
                'order_no' => 'ORD-'.strtoupper(Str::random(10)),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $subtotal + $tax,
                'currency' => $cart->items->first()?->product?->currency ?? 'UGX',
            ]));

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'church_id' => $order->church_id,
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'title_snapshot' => $item->product->title,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                ]);
            }

            $response = $gateway->charge([
                'amount' => $order->total,
                'currency' => $order->currency,
                'provider' => 'test',
            ]);

            $successful = ($response['status'] ?? 'failed') === 'success';
            $order->update([
                'provider' => $response['provider'] ?? 'test',
                'reference' => $response['reference'] ?? null,
                'payment_status' => $successful ? 'paid' : 'failed',
                'status' => $successful ? 'confirmed' : 'cancelled',
                'paid_at' => $successful ? now() : null,
            ]);

            if ($successful) {
                foreach ($cart->items as $item) {
                    if ($item->product->isDigital()) {
                        DigitalEntitlement::create([
                            'church_id' => $order->church_id,
                            'user_id' => auth()->id(),
                            'product_id' => $item->product_id,
                            'order_id' => $order->id,
                            'access_token' => Str::random(40),
                        ]);
                    }
                }
                CartItem::where('cart_id', $cart->id)->delete();
            }

            return $order;
        });

        return redirect()->route('bookstore.order', $order)->with('status', 'Order processed.');
    }

    public function order(Order $order)
    {
        return view('tenant.bookstore.order', compact('order'));
    }

    protected function currentCart(Request $request, TenantContext $context): ?Cart
    {
        return Cart::where('church_id', $context->id())
            ->where(function ($query) use ($request): void {
                $query->where('session_id', $request->session()->getId());
                if (auth()->id()) {
                    $query->orWhere('user_id', auth()->id());
                }
            })
            ->where('status', 'open')
            ->first();
    }
}
