<footer class="footer-custom">
    <div class="footer-left">
        <span class="footer-logo">
            <i class="bi bi-asterisk"></i> E-Auction Admin
        </span>
        <span class="footer-separator">|</span>
        <span class="footer-copy">&copy; 2026 Made with <i class="bi bi-heart-fill text-danger footer-heart"></i> by
            <a href="{{ url('/') }}">2RAuctions</a>
        </span>
    </div>
    <div class="footer-right">
        <ul class="footer-links">
            <li><a href="{{ route('admin.dashboard') }}" class="footer-link">Overview</a></li>
            <li><a href="{{ route('admin.barang.index') }}" class="footer-link">Barang</a></li>
            <li><a href="{{ route('admin.pemenang.index') }}" class="footer-link">Pemenang</a></li>
            <li><a href="#" class="footer-link">Status <span class="status-dot"></span></a></li>
        </ul>
    </div>
</footer>