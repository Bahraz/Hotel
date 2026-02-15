@props([
    'absolute' => false,
])

<footer class="z-10 bg-sky-900 h-12 text-slate-200 text-center py-4 flex items-center justify-center  {{ $absolute ? 'absolute bottom-0  left-0  w-full h-12' : '' }}">
    <p class="text-sm">
        © {{ date('Y') }} Hotel App
    </p>
</footer>
