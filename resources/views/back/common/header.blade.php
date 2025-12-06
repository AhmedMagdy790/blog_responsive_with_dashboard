<header class="header">
    <div class="container">

        <div class="header-left">
            <div class="user-info">
                <div class="icon">
                    <img src="https://dummyimage.com/100x100/dddddd" alt="">
                </div>

                <div class="dropdown">
                    <button class="user-name btn-toggler">Admin</button>

                    <div class="dropdown-list">
                        <div class="dropdwon-item">
                            <a class="dropdwon-link" href="{{route('admin.profile_view')}}">Profile</a>
                        </div>
                            <div class="dropdwon-item">
                            <a class="dropdwon-link" href="#">Setting</a>
                        </div>
                            <div class="dropdwon-item">
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button class="dropdwon-link" type="submit">logout</button>
                                </form>
                        </div>
                    </div>
                </div>

                <div class="dark-mode">
                    <button id="toggler-dark-mod">dark</button>
                </div>

            </div>

            <div class="user-notification">
                <div class="dropdown no-arrow">
                    <button type="button" class="dropdown-btn icon"><i class='bx  bx-bell'></i> </button>
                    <div class="dropdown-list">
                        <div class="dropdwon-item">
                            <div class="notifc-info">
                                <div class="img">
                                    <img src="https://dummyimage.com/100x100/dddddd" alt="">
                                </div>
                                <div class="notifc-detils">
                                    <h3>lorem</h3>
                                    <p>Lorem ipsum dolor sit amet.</p>
                                </div>
                            </div>
                                <div class="notifc-info">
                                <div class="img">
                                    <img src="https://dummyimage.com/100x100/dddddd" alt="">
                                </div>
                                <div class="notifc-detils">
                                    <h3>lorem</h3>
                                    <p>Lorem ipsum dolor sit amet.</p>
                                </div>
                            </div>
                                <div class="notifc-info">
                                <div class="img">
                                    <img src="https://dummyimage.com/100x100/dddddd" alt="">
                                </div>
                                <div class="notifc-detils">
                                    <h3>lorem</h3>
                                    <p>Lorem ipsum dolor sit amet.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-setting">
                <a href=""><i class='bx  bx-cog'></i>  </a>
            </div>

        </div>

        <button id="menu-burger-sidbar" type="button" class="menu-burger">
            <span class="line"></span>
            <span class="line"></span>
            <span class="line"></span>
        </button>

    </div>
</header>