<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\ImMessage;
use App\Models\Story;
use App\Models\User;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function show()
    {
        /** @var User $user */
        $user = auth()->user();

        if ($user->canAccessDashboard()) {
            return redirect()->route('admin.home');
        }

        $stories = $user->stories()->latest()->get();

        $adminMessages = ImMessage::query()
            ->with(['user:id,name', 'conversation:id,subject'])
            ->fromDashboardTeamToUser($user)
            ->latest('im_messages.created_at')
            ->get();

        return view('frontend.account', compact('user', 'stories', 'adminMessages'));
    }

    public function storeStory(Request $request)
    {
        /** @var User $user */
        $user = auth()->user();

        if ($user->canAccessDashboard()) {
            abort(403);
        }

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        Story::create([
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'type'        => 'story',
            'user_id'     => $user->id,
            'featured'    => false,
        ]);

        return redirect()
            ->route('frontend.account')
            ->with('success', trans('global.saved'));
    }

    public function storeContact(Request $request)
    {
        /** @var User $user */
        $user = auth()->user();

        if ($user->canAccessDashboard()) {
            abort(403);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Contact::create([
            'name'    => $user->name,
            'email'   => $user->email,
            'subject' => 'رسالة من حساب المستخدم',
            'message' => $validated['message'],
        ]);

        return redirect()
            ->route('frontend.account')
            ->with('success', trans('global.saved'));
    }
}
