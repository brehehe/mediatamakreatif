<div>
    <header id="topnav" class="sticky defaultscroll">
        <div class="container">
            <a class="logo" href="/">
                <img src="{{ asset('assets/images/logo-dark.png') }}" height="24" class="logo-light-mode" alt="">
                <img src="{{ asset('assets/images/logo-light.png') }}" height="24" class="logo-dark-mode" alt="">
            </a>
            <div class="menu-extras">
                <div class="menu-item">
                    <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                        <div class="lines">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </a>
                </div>
            </div>
            <div id="navigation">
                <ul class="navigation-menu">
                    <li><a href="/" class="sub-menu-item">Beranda</a></li>
                    <li class="has-submenu parent-menu-item">
                        <a href="javascript:void(0)">Layanan Kami</a><span class="menu-arrow"></span>
                        <ul class="submenu">
                            <li><a href="/layanan/jasa-website" class="sub-menu-item">Jasa Website</a></li>
                            <li><a href="/layanan/desain-grafis" class="sub-menu-item">Desain Grafis</a></li>
                            <li><a href="/layanan/animasi" class="sub-menu-item">Animasi</a></li>
                            <li><a href="/layanan/video" class="sub-menu-item">Video</a></li>
                        </ul>
                    </li>
                    <li><a href="/portofolio" class="sub-menu-item">Portofolio</a></li>
                    <li><a href="/kontak" class="sub-menu-item">Kontak</a></li>
                    <li class="has-submenu parent-menu-item">
                        <a href="javascript:void(0)">Tentang Kami</a><span class="menu-arrow"></span>
                        <ul class="submenu">
                            <li><a href="/profil" class="sub-menu-item">Profil</a></li>
                            <li><a href="/tim" class="sub-menu-item">Tim Perusahaan</a></li>
                            <li><a href="/mediatama-group" class="sub-menu-item">Mediatama Group</a></li>
                        </ul>
                    </li>
                    <li class="has-submenu parent-menu-item">
                        <a href="javascript:void(0)">Lainnya</a><span class="menu-arrow"></span>
                        <ul class="submenu">
                            <li><a href="/aturan-order" class="sub-menu-item">Aturan Order</a></li>
                            <li><a href="/faq" class="sub-menu-item">FAQ</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </header>
</div>
