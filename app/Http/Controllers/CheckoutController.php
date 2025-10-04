<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Magpie\Laravel\Facades\Magpie;
use Magpie\Exceptions\MagpieException;
use Magpie\Exceptions\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Create a Magpie checkout session and redirect to payment.
     */
    public function create(Request $request): RedirectResponse
    {
        try {
            // Create checkout session data using Laravel Facade
            $sessionData = [
                'currency' => 'PHP',
                'mode' => 'payment',
                'payment_method_types' => ['card', 'qrph', 'bpi', 'maya'],
                'line_items' => [
                    [
                        'amount' => 100, // PHP 1.00 in centavos
                        'name' => 'Digital Art by Picsum',
                        'description' => 'A beautiful piece of digital art from Picsum.',
                        'quantity' => 1,
                        'image' => 'https://picsum.photos/300/300?random=' . time()
                    ]
                ],
                'success_url' => route('store.success', [], true),
                'cancel_url' => route('store.index', [], true),
                'metadata' => [
                    'product_name' => 'Digital Art by Picsum',
                    'artist' => 'Picsum',
                    'order_id' => 'ORDER_' . time()
                ]
            ];

            // Create the checkout session using Laravel Facade
            $session = Magpie::checkout()->sessions()->create($sessionData);

            // Check if session was created successfully
            if (isset($session['payment_url'])) {
                // Redirect to Magpie checkout page
                return redirect($session['payment_url']);
            } else {
                // Session creation failed
                logger('Magpie session creation failed', ['session' => $session]);
                return redirect()->route('store.index', ['error' => 'session']);
            }

        } catch (ValidationException $e) {
            // Validation error - log detailed error information
            logger('Magpie Validation Error', [
                'message' => $e->getMessage(),
                'errors' => $e->errors
            ]);
            return redirect()->route('store.index', ['error' => 'session']);
        } catch (MagpieException $e) {
            // Magpie API error
            logger('Magpie API Error', ['message' => $e->getMessage()]);
            return redirect()->route('store.index', ['error' => 'session']);
        } catch (\Exception $e) {
            // General error
            logger('Checkout Error', ['message' => $e->getMessage()]);
            return redirect()->route('store.index', ['error' => 'session']);
        }
    }
}
