@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Compose Mail</h1>

    <div class="bg-white shadow rounded-lg p-4">
        <form action="{{ route('mail.send') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Receiver --}}
            <div>
                <label for="receiver_id" class="block text-sm font-medium text-gray-700 mb-1">
                    To
                </label>
                <select name="receiver_id" id="receiver_id"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('receiver_id') border-red-500 @enderror">
                    <option value="">-- Select Recipient --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('receiver_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('receiver_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Body --}}
            <div>
                <label for="body" class="block text-sm font-medium text-gray-700 mb-1">
                    Message
                </label>
                <textarea name="body" id="body" rows="8" placeholder="Write your message..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none @error('body') border-red-500 @enderror">{{ old('body') }}</textarea>
                @error('body')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- attachments --}}
            <div>
                <label for="attachments" class="block text-sm font-medium text-gray-700 mb-1">
                    Attachments
                </label>
                <input type="file" name="attachments[]" id="attachments" multiple
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('attachments') border-red-500 @enderror">
                @error('attachments')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Hidden status field --}}
            <input type="hidden" name="status" id="status" value="sent">

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                    Send
                </button>

                <button type="submit" onclick="document.getElementById('status').value = 'draft';"
                    class="px-5 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition">
                    Save Draft
                </button>

                <a href="{{ route('mail.inbox') }}" class="text-sm text-gray-500 hover:underline ml-auto">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
