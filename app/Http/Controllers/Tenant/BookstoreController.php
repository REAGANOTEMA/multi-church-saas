<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Church;
use App\Models\Integration;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\PaymentManager;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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

    public function checkout(Request $request, TenantContext $context, PaymentManager $payments)
    {
        $church = $context->current() ?: auth()->user()?->church;
        abort_unless($church, 403);

        $cart = $this->currentCart($request, $context);
        $cart?->load('items.product');
        abort_unless($cart && $cart->items->count(), 404);

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:191'],
            'customer_email' => ['required', 'email', 'max:191'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'provider' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['nullable', 'string', 'max:50'],
        ]);

        foreach ($cart->items as $item) {
            $product = $item->product;
            abort_unless($product && $product->is_active, 422, 'One of the items in your cart is no longer available.');

            if (! $product->isDigital() && $product->stock !== null && $product->stock < $item->quantity) {
                throw ValidationException::withMessages([
                    'cart' => 'Insufficient stock for '.$product->title.'.',
                ]);
            }
        }

        $provider = $this->resolveProvider($church, $data['provider'] ?? null);
        $subtotal = $cart->items->sum(fn (CartItem $item) => (float) ($item->product->price ?? 0) * $item->quantity);
        $taxRate = max(0, min(1, (float) config('services.payments.order_tax_rate', 0)));
        $tax = round($subtotal * $taxRate, 2);

        $order = DB::transaction(function () use ($cart, $data, $subtotal, $tax, $provider): Order {
            $order = Order::create(array_merge($data, [
                'church_id' => $cart->church_id,
                'user_id' => auth()->id(),
                'order_no' => 'ORD-'.strtoupper(Str::random(10)),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $subtotal + $tax,
                'currency' => $cart->items->first()?->product?->currency ?? 'UGX',
                'status' => 'pending',
                'payment_status' => 'pending',
                'provider' => $provider,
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

            return $order;
        });

        $result = $payments->charge([
            'type' => 'order',
            'amount' => $order->total,
            'currency' => $order->currency,
            'provider' => $provider,
            'payment_method' => $data['payment_method'] ?? 'card',
            'donor_email' => $data['customer_email'],
            'order_id' => $order->id,
            'cart_id' => $cart->id,
        ]);

        $transaction = $result['transaction'];
        $order->update([
            'provider' => $transaction->provider,
            'reference' => $transaction->reference,
        ]);

        if ($result['status'] === 'failed') {
            $order->update(['payment_status' => 'failed', 'status' => 'cancelled']);

            return redirect()->route('bookstore.order', $order)
                ->with('status', 'Payment failed. Your order was not confirmed.');
        }

        if ($result['status'] === 'pending') {
            $order->update(['payment_status' => 'pending', 'status' => 'pending']);

            return redirect()->route('bookstore.order', $order)
                ->with('status', 'Payment is awaiting provider confirmation. Your order will update automatically once confirmed.');
        }

        return redirect()->route('bookstore.order', $order)->with('status', 'Order paid and confirmed.');
    }

    public function order(Order $order)
    {
        return view('tenant.bookstore.order', compact('order'));
    }

    protected function resolveProvider(Church $church, ?string $provider): string
    {
        $query = Integration::where('church_id', $church->id)
            ->where('category', 'payment')
            ->where('is_active', true);

        if ($provider !== null && $provider !== '') {
            $integration = (clone $query)->where('provider', $provider)->first();
            abort_unless($integration, 422, 'No active payment integration is configured for '.$provider.'.');
            abort_if($integration->test_mode && app()->environment('production') && ! config('services.payments.allow_test'), 422, 'Test-mode payment integrations are disabled in production.');

            return $integration->provider;
        }

        $integration = $query->orderBy('id')->first();
        abort_unless($integration, 422, 'No active payment integration is configured. Configure one in church settings.');
        abort_if($integration->test_mode && app()->environment('production') && ! config('services.payments.allow_test'), 422, 'Test-mode payment integrations are disabled in production.');

        return $integration->provider;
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
