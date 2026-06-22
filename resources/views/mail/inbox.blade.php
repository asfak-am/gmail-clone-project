@extends('layouts.app')

@section('content')
    <h2>Inbox</h2>
    <p>Welcome to your inbox!</p>

    {{-- mail compose button --}}
    <a href="{{ route('mail.compose') }}" class="btn btn-primary">Compose Mail</a>

    {{-- mail list --}}
    <ul class="mt-4">
        @foreach ($mails as $mail)
            <li class="border-b py-2">
                <a href="{{ route('mail.show', $mail->id) }}" class="text-blue-600 hover:underline">
                    {{ $mail->subject }}
                </a>
                <span class="text-gray-500 text-sm">from {{ $mail->sender }}</span>
            </li>
        @endforeach
    </ul>
@endsection
