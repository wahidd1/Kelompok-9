<div class="dppl-admin-sidebar">
    <a href="{{ route('admin.artikel.index') }}"
       class="dppl-side-btn {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
        Kelola Artikel
    </a>
    <a href="{{ route('admin.feedback.index') }}"
       class="dppl-side-btn {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}">
        Kelola Feedback
    </a>
    <a href="{{ route('admin.kuis.index') }}"
       class="dppl-side-btn {{ request()->routeIs('admin.kuis.*') ? 'active' : '' }}">
        Kelola Kuis &amp; Jawaban
    </a>
    <a href="{{ route('admin.laporan.index') }}"
       class="dppl-side-btn {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
        Laporan
    </a>
</div>