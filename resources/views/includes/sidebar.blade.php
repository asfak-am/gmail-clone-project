<!-- Sidebar -->
<aside class="w-64 min-h-screen bg-white border-r border-gray-200 p-4">

    <!-- Menu -->

    <!-- Dashboard -->
    <a href="/inbox"
       class="flex items-center justify-between px-3 py-2 rounded-lg text-gray-600
       hover:bg-gray-100 hover:text-blue-600
       {{ request()->is('inbox') ? 'bg-blue-50 text-blue-600 font-medium' : '' }}">

        <div class="flex items-center gap-3">
            <span>Inbox</span>
        </div>


        <!-- badge -->
        <span class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full">
            10
        </span>

    </a>

    <a href="/sent"
       class="flex items-center justify-between px-3 py-2 rounded-lg text-gray-600
       hover:bg-gray-100 hover:text-blue-600">

        <div class="flex items-center gap-3">
            <span>Sent</span>
        </div>

        <!-- badge -->
        <span class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full">
            10
        </span>
    </a>

    <!-- My Tasks -->
    <a href="/drafts"
       class="flex items-center justify-between px-3 py-2 rounded-lg text-gray-600
       hover:bg-gray-100 hover:text-blue-600">

        <div class="flex items-center gap-3">
            <span>Drafts</span>
        </div>

        <span class="text-xs bg-gray-200 text-gray-600 px-2 py-0.5 rounded-full">
            3
        </span>
    </a>

    <!-- Analytics -->
    <a href="/trashes"
       class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600
       hover:bg-gray-100 hover:text-blue-600
       {{ request()->is('trashes') ? 'bg-blue-50 text-blue-600 font-medium' : '' }}">
        <span>Trashes</span>
    </a>

</aside>
