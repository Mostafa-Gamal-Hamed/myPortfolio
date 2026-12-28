<footer class="footer">
    <div class="wrap footer-inner">
        <a class="brand" href="{{ route('home') }}">© {{ date('Y') }} {{ $profile->name }}</a>
        <div class="footer-links">@include('inc.social')</div>
    </div>
</footer>
</body>
</html>