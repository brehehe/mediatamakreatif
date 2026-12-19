<div>
    <nav id="sidebar">
        <div class="bg-header-dark">
            <div class="content-header bg-white-5">
                <a class="tracking-wide text-white fw-semibold" href="/admin">
                    <span class="smini-visible">
                        A<span class="opacity-75">P</span>
                    </span>
                    <span class="smini-hidden">
                        Admin<span class="opacity-75">Panel</span>
                    </span>
                </a>
                <div>
                    <button class="btn btn-sm btn-alt-secondary" data-toggle="class-toggle" data-target="#dark-mode-toggler" data-class="far fa" onclick="Dashmix.layout('dark_mode_toggle');">
                        <i class="far fa-moon" id="dark-mode-toggler"></i>
                    </button>
                    <button class="btn btn-sm btn-alt-secondary d-lg-none" data-toggle="layout" data-action="sidebar_close">
                        <i class="fa fa-times-circle"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="js-sidebar-scroll">
            <div class="content-side">
                <ul class="nav-main">
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin') ? 'active' : '' }}" href="/admin">
                            <i class="nav-main-link-icon fa fa-location-arrow"></i>
                            <span class="nav-main-link-name">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-main-heading">Menu</li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/solusi') ? 'active' : '' }}" href="/admin/solusi">
                            <i class="nav-main-link-icon fa fa-solid fa-scroll"></i>
                            <span class="nav-main-link-name">Solusi</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/mediatama-group') ? 'active' : '' }}" href="/admin/mediatama-group">
                            <i class="nav-main-link-icon fa fa-solid fa-building"></i>
                            <span class="nav-main-link-name">Mediatama Group</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/layanan-kami/*', 'admin/detaillayanan/*') ? 'active' : '' }}" href="/admin/layanan-kami/data">
                            <i class="nav-main-link-icon fa fa-solid fa-users"></i>
                            <span class="nav-main-link-name">Layanan Kami</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/faq') ? 'active' : '' }}" href="/admin/faq">
                            <i class="nav-main-link-icon fa fa-solid fa-question-square"></i>
                            <span class="nav-main-link-name">Faq</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/tim/*') ? 'active' : '' }}" href="/admin/tim/data">
                            <i class="nav-main-link-icon fa fa-solid fa-user"></i>
                            <span class="nav-main-link-name">Team</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/aturan-order') ? 'active' : '' }}" href="/admin/aturan-order">
                            <i class="nav-main-link-icon fa fa-solid fa-tags"></i>
                            <span class="nav-main-link-name">Aturan Order</span>
                        </a>
                    </li>
                    <li class="nav-main-heading">Portfolio</li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/kategori') ? 'active' : '' }}" href="/admin/kategori">
                            <i class="nav-main-link-icon fa fa-solid fa-list"></i>
                            <span class="nav-main-link-name">Kategori</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/portfolio/*') ? 'active' : '' }}" href="/admin/portfolio/data">
                            <i class="nav-main-link-icon fa fa-solid fa-images"></i>
                            <span class="nav-main-link-name">Portfolio</span>
                        </a>
                    </li>
                    <li class="nav-main-heading">Layanan Kami</li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/website/*') ? 'active' : '' }}" href="/admin/website/website">
                            <i class="nav-main-link-icon fa fa-solid fa-browser"></i>
                            <span class="nav-main-link-name">Website</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/grafis/*') ? 'active' : '' }}" href="/admin/grafis/grafis">
                            <i class="nav-main-link-icon fa fa-solid fa-file-edit"></i>
                            <span class="nav-main-link-name">Desain Grafis</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/animasi/*') ? 'active' : '' }}" href="/admin/animasi/animasi">
                            <i class="nav-main-link-icon fa fa-solid fa-camera-movie"></i>
                            <span class="nav-main-link-name">Animasi</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/video/*') ? 'active' : '' }}" href="/admin/video/video">
                            <i class="nav-main-link-icon fa fa-solid fa-video"></i>
                            <span class="nav-main-link-name">Video</span>
                        </a>
                    </li>
                    <li class="nav-main-heading">Pesanan</li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/pesan') ? 'active' : '' }}" href="/admin/pesan">
                            <i class="nav-main-link-icon fa fa-solid fa-store"></i>
                            <span class="nav-main-link-name">Pesanan</span>
                        </a>
                    </li>
                    <li class="nav-main-heading">Lainnya</li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/profil/*') ? 'active' : '' }}" href="/admin/profil/profil
                        ">
                            <i class="nav-main-link-icon fa fa-solid fa-image"></i>
                            <span class="nav-main-link-name">Profil</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/sosial-media') ? 'active' : '' }}" href="/admin/sosial-media
                        ">
                            <i class="nav-main-link-icon fa fa-solid fa-hashtag"></i>
                            <span class="nav-main-link-name">Sosial Media</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/komentar') ? 'active' : '' }}" href="/admin/komentar
                        ">
                            <i class="nav-main-link-icon fa fa-solid fa-comment-lines"></i>
                            <span class="nav-main-link-name">Komentar</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/konfigurasi') ? 'active' : '' }}" href="/admin/konfigurasi">
                            <i class="nav-main-link-icon fa fa-solid fa-cogs"></i>
                            <span class="nav-main-link-name">Konfigurasi</span>
                        </a>
                    </li>
                    {{--<li class="nav-main-item">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" href="#">
                            <i class="nav-main-link-icon fa fa-border-all"></i>
                            <span class="nav-main-link-name">Blocks</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link" href="be_blocks_styles.html">
                                    <span class="nav-main-link-name">Styles</span>
                                </a>
                            </li>
                        </ul>
                    </li>--}}
                </ul>
            </div>
        </div>
    </nav>
</div>
