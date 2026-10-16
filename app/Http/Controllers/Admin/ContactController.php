<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Tin nhắn từ form liên hệ: xem, đánh dấu đã đọc, xóa. · [TV4]
 */
class ContactController extends Controller
{
    public function index(Request $request): View
    {
        // Đọc bộ lọc trên URL; $filters chỉ giữ bộ lọc hợp lệ để view chọn sẵn
        $filters = [];
        $query = Contact::query();

        $keyword = $request->query('q');

        if (is_string($keyword)) {
            $filters['q'] = $keyword;
            $pattern = '%'.$keyword.'%';
            $query->whereRaw('(name LIKE ? OR email LIKE ? OR message LIKE ?)', [$pattern, $pattern, $pattern]);
        }

        $status = $request->query('status');

        if ($status === 'unread') {
            $filters['status'] = $status;
            $query->where('is_read', false);
        } elseif ($status === 'read') {
            $filters['status'] = $status;
            $query->where('is_read', true);
        }

        // Tin chưa đọc (is_read = 0) lên đầu, sau đó tới tin mới nhất
        $contacts = $query->orderBy('is_read')->latest()->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.contacts.index', ['contacts' => $contacts, 'filters' => $filters]);
    }

    public function show(Contact $contact): View
    {
        return view('admin.contacts.show', ['contact' => $contact]);
    }

    public function markRead(Contact $contact): RedirectResponse
    {
        $contact->is_read = true;
        $contact->save();

        return back()->with('success', "Đã đánh dấu đã đọc tin của {$contact->name}.");
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()->route('admin.contacts.index')->with('success', "Đã xóa tin nhắn của {$contact->name}.");
    }
}
