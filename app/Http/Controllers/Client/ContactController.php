<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Trang liên hệ: tin nhắn lưu vào bảng contacts, admin xem ở /admin/contacts. · [TV2]
 */
class ContactController extends Controller
{
    public function create(): View
    {
        return view('client.contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        Contact::create($request->validated());

        return redirect()->route('contact.create')
            ->with('success', 'Cảm ơn bạn! Bloomie sẽ phản hồi trong vòng 24 giờ làm việc.');
    }
}
