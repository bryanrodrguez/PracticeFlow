<?php

declare(strict_types=1);

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supervisor\ReplyInquiryRequest;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $supervisor = $request->user()->supervisor;
        abort_if($supervisor === null, 403);

        $inquiries = Inquiry::query()
            ->whereHas('student', fn ($query) => $query->where('supervisor_id', $supervisor->id))
            ->with(['student.user', 'reply'])
            ->latest('id')
            ->get();

        return view('supervisor.inquiries.index', [
            'inquiries' => $inquiries,
        ]);
    }

    public function show(Inquiry $inquiry): View
    {
        Gate::authorize('view', $inquiry);

        $inquiry->load(['student.user', 'reply']);

        return view('supervisor.inquiries.show', [
            'inquiry' => $inquiry,
        ]);
    }

    public function reply(ReplyInquiryRequest $request, Inquiry $inquiry): RedirectResponse
    {
        $inquiry->reply()->updateOrCreate(
            ['inquiry_id' => $inquiry->id],
            ['description' => $request->validated('description')],
        );

        return redirect()
            ->route('supervisor.inquiries.index')
            ->with('status', 'Respuesta enviada correctamente.');
    }
}
