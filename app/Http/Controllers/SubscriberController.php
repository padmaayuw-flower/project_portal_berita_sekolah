<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriberController extends Controller
{
    /**
     * Display a listing of subscribers (Admin)
     */
    public function index()
    {
        $subscribers = Subscriber::latest()->paginate(50);
        
        $stats = [
            'total' => Subscriber::count(),
            'active' => Subscriber::active()->count(),
            'verified' => Subscriber::verified()->count(),
        ];

        return view('admin.subscribers.index', compact('subscribers', 'stats'));
    }

    /**
     * Subscribe (Public)
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
            'name' => 'nullable|string|max:255',
        ]);

        $subscriber = Subscriber::create([
            'email' => $request->email,
            'name' => $request->name,
            'verification_token' => Str::random(32),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // TODO: Send verification email
        // Mail::to($subscriber->email)->send(new SubscriptionVerification($subscriber));

        return back()->with('success', '✅ Successfully subscribed! Thank you for joining our newsletter.');
    }

    /**
     * Verify subscription
     */
    public function verify($token)
    {
        $subscriber = Subscriber::where('verification_token', $token)->firstOrFail();
        
        if ($subscriber->isVerified()) {
            return redirect()->route('home')->with('info', 'Email already verified!');
        }

        $subscriber->markAsVerified();

        return redirect()->route('home')->with('success', '✅ Email verified successfully! You will now receive our newsletter.');
    }

    /**
     * Unsubscribe
     */
    public function unsubscribe($email)
    {
        $subscriber = Subscriber::where('email', $email)->firstOrFail();
        $subscriber->update(['is_active' => false]);

        return view('subscribers.unsubscribed');
    }

    /**
     * Toggle status (Admin)
     */
    public function toggle(Subscriber $subscriber)
    {
        $subscriber->update(['is_active' => !$subscriber->is_active]);

        return back()->with('success', 'Subscriber status updated!');
    }

    /**
     * Delete subscriber (Admin)
     */
    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('success', 'Subscriber deleted successfully!');
    }

    /**
     * Export subscribers (Admin)
     */
    public function export()
    {
        $subscribers = Subscriber::active()->verified()->get();

        $csv = "Email,Name,Subscribed At\n";
        foreach ($subscribers as $subscriber) {
            $csv .= "\"{$subscriber->email}\",\"{$subscriber->name}\",\"{$subscriber->created_at}\"\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="subscribers-' . date('Y-m-d') . '.csv"');
    }
}
