<template lang="html">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>@yield('title', 'Error') | {{ config('app.name', 'TailAdmin') }}</title>
        <link rel="icon" href="{{ asset('favicon.ico') }}">
        <link href="{{ asset('style.css') }}" rel="stylesheet">
    </head>

    <body x-data="{ darkMode: false }" x-init="darkMode = JSON.parse(localStorage.getItem('darkMode'))"
        :class="{ 'dark bg-gray-900': darkMode === true }">
        @yield('content')
        <script defer src="{{ asset('bundle.js') }}"></script>
    </body>
</template>
<script setup>

</script>
<style scoped></style>
