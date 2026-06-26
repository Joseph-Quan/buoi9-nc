<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #1B2A4A;"> 
    <div class="container"> 
  
        {{-- Logo / Brand --}} 
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"> 
            📝 Phú Xuân Blog 
        </a> 
  
        {{-- Nút hamburger cho mobile --}} 
        <button class="navbar-toggler" type="button" 
                data-bs-toggle="collapse" data-bs-target="#navbarNav">             <span class="navbar-toggler-icon"></span>         </button> 
  
        {{-- Menu items --}} 
        <div class="collapse navbar-collapse" id="navbarNav"> 
            <ul class="navbar-nav ms-auto"> 
                <li class="nav-item"> 
                    <a class="nav-link" href="{{ route('home') }}">Trang chủ</a> 
                </li> 
                <li class="nav-item"> 
                    <a class="nav-link" href="{{ route('about') }}">Giới thiệu</a> 
                </li> 
                <li class="nav-item"> 
                    <a class="nav-link" href="{{ route('posts.index') }}">Bài viết</a>                 </li> 
                @auth
                    <li class="nav-item"> 
                        <a class="nav-link" href="{{ route('posts.create') }}">Viết bài</a> 
                    </li> 
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="{{ route('posts.trashed') }}">🗑️ Thùng rác</a>
                    </li>
                @endauth
                <li class="nav-item"> 
                    <a class="nav-link" href="{{ route('articles.index') }}">Blog</a> 
                </li> 
                <li class="nav-item"> 
                    <a class="nav-link" href="{{ route('shop.products') }}">Cửa hàng</a> 
                </li> 
                <li class="nav-item"> 
                    <a class="nav-link" href="{{ route('contact') }}">Liên hệ</a> 
                </li> 
                @guest
                    <li class="nav-item border-start ms-lg-2 ps-lg-2">
                        <a class="nav-link text-success fw-semibold" href="{{ route('login') }}">Đăng nhập</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-info fw-semibold" href="{{ route('register') }}">Đăng ký</a>
                    </li>
                @else
                    <li class="nav-item dropdown border-start ms-lg-2 ps-lg-2">
                        <a class="nav-link dropdown-toggle text-info" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            👤 {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">Hồ sơ</a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Đăng xuất</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul> 
        </div> 
  
    </div> 
</nav>  
