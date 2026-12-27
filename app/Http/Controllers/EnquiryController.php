<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnquiryRequest;
use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class EnquiryController extends Controller
{
    public function quote(Request $request): View
    {
        return view('quote', ['selected' => $request->query('product')]);
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function store(EnquiryRequest $request): RedirectResponse
    {
        // A hidden field people never see. Bots fill it in; they get the normal answer and nothing is saved.
        if ($request->filled('website')) {
            return redirect()->route('enquiry.thanks');
        }

        $data = $request->validated();
        $enquiry = Enquiry::create([
            ...$data,
            'product_name' => isset($data['product_id']) ? Product::find($data['product_id'])->name : null,
        ]);

        // After the page is sent: the enquiry is already saved, so a mail problem must not show the visitor an error.
        if ($to = setting('site.quote_email')) {
            defer(function () use ($to, $enquiry) {
                try {
                    Mail::to($to)->send(new EnquiryReceived($enquiry));
                } catch (Throwable $e) {
                    report($e);
                }
            });
        }

        return redirect()->route('enquiry.thanks');
    }

    public function thanks(): View
    {
        return view('thanks');
    }
}
