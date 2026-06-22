@extends('layouts.app')





@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Trashed Mails</h1>

    <div class="bg-white shadow rounded-lg p-4">
        @if ($mails->isEmpty())
            <p class="text-gray-500">No trashed mails found.</p>
        @else
            <ul class="space-y-4">
                @foreach ($mails as $mail)
                    <li class="border-b py-2">
                        <a href="{{ route('mail.show', $mail->id) }}" class="text-blue-600 hover:underline">
                            {{ $mail->subject }}
                        </a>
                        <span class="text-gray-500 text-sm">to {{ $mail->receiver->name }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection


