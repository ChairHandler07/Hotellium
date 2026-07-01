<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.css')
</head>
<body class="font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        @include('admin.sidebar')
        <div class="flex-1 flex flex-col overflow-hidden">
            @include('admin.header')
            <main class="flex-1 overflow-y-auto p-6">
                @yield('body')
            </main>
        </div>
    </div>
    @include('admin.footer')
</body>
</html>
