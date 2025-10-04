<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    /**
     * Display the main store page with product.
     */
    public function index(Request $request): View
    {
        $error = $request->get('error');

        return view('store.index', compact('error'));
    }

    /**
     * Display the success page after payment.
     */
    public function success(Request $request): View
    {
        $sessionId = $request->get('session_id');

        return view('store.success', compact('sessionId'));
    }
}
