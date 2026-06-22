<?php

namespace App\Http\Controllers;

use App\Models\Mail;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class MailController extends Controller
{
    public function inbox()
    {
        $mails = Mail::where('receiver_id', Auth::id())->get();
        return view('mail.inbox', compact('mails'));
    }

    public function sent()
    {
        $mails = Mail::where('sender_id', Auth::id())->get();
        return view('mail.sent', compact('mails'));
    }

    public function show(Mail $mail)
    {
        // Ensure the user has permission to view the mail
        if ($mail->receiver_id !== Auth::id() && $mail->sender_id !== Auth::id()) {
            abort(403);
        }

        return view('mail.show', compact('mail'));
    }

    public function compose()
    {
        $users = User::all();
        return view('mail.compose', compact('users'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $mail = Mail::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'subject' => $request->subject,
            'body' => $request->body,
        ]);

        // Handle attachments if any
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments');
                $mail->attachments()->create([
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientMimeType(),
                ]);
            }
        }

        return redirect()->route('mail.sent')->with('success', 'Mail sent successfully!');
    }

    public function trashes()
    {
        $mails = Mail::where('receiver_id', Auth::id())->where('status', 'trash')->get();
        return view('mail.trashes', compact('mails'));
    }

    public function trash(Mail $mail)
    {
        // Ensure the user has permission to trash the mail
        if ($mail->receiver_id !== Auth::id() && $mail->sender_id !== Auth::id()) {
            abort(403);
        }

        $mail->update(['status' => 'trash']);
        return redirect()->back()->with('success', 'Mail moved to trash.');
    }

    public function drafts()
    {
        $mails = Mail::where('sender_id', Auth::id())->where('status', 'draft')->get();
        return view('mail.drafts', compact('mails'));
    }

    public function destroy(Mail $mail)
    {
        // Ensure the user has permission to delete the mail
        if ($mail->receiver_id !== Auth::id() && $mail->sender_id !== Auth::id()) {
            abort(403);
        }

        $mail->delete($mail->id);
        return redirect()->back()->with('success', 'Mail deleted successfully.');
    }
}
