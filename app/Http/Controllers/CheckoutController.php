<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\BasketService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly BasketService $basket,
        private readonly OrderService $orders,
    ) {}

    /**
     * Display the guest checkout page.
     */
    public function index(): View|RedirectResponse
    {
        $summary = $this->basket->summary();

        if ($summary['items']->isEmpty()) {
            return redirect()
                ->route('basket.index')
                ->with('error', 'Your basket is empty. Add products before checking out.');
        }

        $checkoutToken = Str::random(40);
        session(['checkout_token' => $checkoutToken]);

        return view('checkout.index', [
            'summary' => $summary,
            'checkoutToken' => $checkoutToken,
        ]);
    }

    /**
     * Validate and place a Cash-on-Delivery guest order.
     */
    public function store(CheckoutRequest $request): RedirectResponse
    {
        $expectedToken = (string) session('checkout_token', '');
        $submittedToken = (string) $request->validated('checkout_token');

        if ($expectedToken === '' || ! hash_equals($expectedToken, $submittedToken)) {
            $lastReference = session('last_order_reference');

            if ($lastReference && $this->basket->isEmpty()) {
                return redirect()->route('checkout.confirmation', $lastReference);
            }

            return redirect()
                ->route('checkout.index')
                ->with('error', 'Your checkout session expired. Please review your order and submit again.');
        }

        // Consume token immediately to prevent duplicate submissions.
        session()->forget('checkout_token');

        try {
            $order = $this->orders->placeOrder($request->validated(), $this->basket);
        } catch (ValidationException $exception) {
            session(['checkout_token' => Str::random(40)]);

            throw $exception;
        }

        session(['last_order_reference' => $order->order_reference]);

        return redirect()->route('checkout.confirmation', $order);
    }

    /**
     * Display the order confirmation page for the session's recently placed order.
     */
    public function confirmation(Order $order): View
    {
        if (session('last_order_reference') !== $order->order_reference) {
            abort(404);
        }

        $order->loadMissing('items');

        return view('checkout.confirmation', [
            'order' => $order,
        ]);
    }
}
