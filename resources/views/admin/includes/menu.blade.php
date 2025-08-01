<li class="nav-item-header"><div class="text-uppercase font-size-xs line-height-xs">Layout</div> <i class="icon-menu" title="Layout options"></i></li>
<li class="nav-item nav-item-submenu">
    <a href="#" class="nav-link"><i class="icon-stack2"></i> <span>Səhifə bölmələri</span></a>

    <ul class="nav nav-group-sub" data-submenu-title="Page layouts">
        <li class="nav-item ">
            <a href="{{route('admin.menu.index')}}" class="nav-link">
                <span>Menu </span></a>
        </li>
   
        <li class="nav-item ">
            <a href="{{route('admin.blog.index')}}" class="nav-link">
                <span>Bloqlar </span></a>
        </li>
     

  
        <li class="nav-item ">
            <a href="{{route('admin.slider.index')}}" class="nav-link">
                <span>Proyekt slider </span></a>
        </li>
        <li class="nav-item ">
            <a href="{{route('admin.scroll.index')}}" class="nav-link">
                <span>Scroll slider </span></a>
        </li>
      

        <!--<li class="nav-item ">-->
        <!--    <a href="{{route('admin.monthfilter.index')}}" class="nav-link">-->
        <!--        <span>Tikinti haqqinda</span></a>-->
        <!--</li>-->
        
        <li class="nav-item ">
            <a href="{{route('admin.month-filter-image.index')}}" class="nav-link">
                <span>Tikinti haqqında Slider</span></a>
        </li>
         <li class="nav-item ">
            <a href="{{route('admin.monthfilter.index')}}" class="nav-link">
                <span>Aylar</span></a>
        </li>
        
        <li class="nav-item ">
            <a href="{{route('admin.news.index')}}" class="nav-link">
                <span>Xeberler </span></a>
        </li>
      
        <!--<li class="nav-item ">-->
        <!--    <a href="{{route('admin.page.index')}}" class="nav-link">-->
        <!--        <span>Sehife </span></a>-->
        <!--</li>-->
        <!--<li class="nav-item ">-->
        <!--    <a href="{{route('admin.scroll.index')}}" class="nav-link">-->
        <!--        <span>Scroll slider </span></a>-->
        <!--</li>-->
        <!--<li class="nav-item ">-->
        <!--    <a href="{{route('admin.setting.index')}}" class="nav-link">-->
        <!--        <span>Setting </span></a>-->
        <!--</li>-->
        <li class="nav-item ">
            <a href="{{route('admin.static.index')}}" class="nav-link">
                <span>Static sözlər</span></a>
        </li>


    </ul>
</li>

<li class="nav-item nav-item-submenu">
    <a href="#" class="nav-link"><i class="icon-cabinet"></i> <span>West Proyektlər</span></a>

    <ul class="nav nav-group-sub" data-submenu-title="Page layouts">
        <li class="nav-item nav-item-submenu">
            <a href="#" class="nav-link"><i class="icon-cabinet"></i> <span>West </span></a>

            <ul class="nav nav-group-sub" data-submenu-title="Page layouts">
                <li class="nav-item">
                    <a href="{{route('admin.company.index')}}" class="nav-link">
                        <span>West Proyektlər </span></a>
                </li>
                <li class="nav-item">
                    <a href="{{route('admin.adv.index')}}" class="nav-link">
                        <span>Proyekt layihə haqqında section</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{route('admin.option.index')}}" class="nav-link">
                        <span>Proyekt taglar</span></a>
                </li>
                <li class="nav-item">
                    <a href="{{route('admin.company-image.index')}}" class="nav-link">
                        <span>Proyektin 1-ci silderı</span></a>
                </li>
            </ul>
        </li>



        <li class="nav-item">
            <a href="{{route('admin.project.index')}}" class="nav-link">
                <span>Binalar </span></a>
        </li>
        <li class="nav-item">
            <a href="{{route('admin.block.index')}}" class="nav-link">
                <span>Bloklar </span></a>
        </li>
        <li class="nav-item">
            <a href="{{route('admin.house.index',$projectId=0)}}" class="nav-link">
                <span>Mənzil və obyektlər filter </span></a>
        </li>
        <!--<li class="nav-item">-->
        <!--    <a href="{{route('admin.image.index')}}" class="nav-link">-->
        <!--        <span>Masterplan Image </span></a>-->
        <!--</li>-->
<hr>
        <li class="nav-item nav-item-submenu">
            <a href="#" class="nav-link"><i class="icon-new"></i> <span>Üstünlüklər</span></a>

            <ul class="nav nav-group-sub" data-submenu-title="Page layouts">
                <li class="nav-item">
                    <a href="{{route('admin.benefits-type.index')}}" class="nav-link">
                        <span>Üstünlük tip </span></a>
                </li>
                <li class="nav-item">
                    <a href="{{route('admin.benefit.index')}}" class="nav-link">
                        <span>Proyekt Üstünlükləri</span></a>
                </li>
            </ul>
        </li>
        <li class="nav-item nav-item-submenu">
            <a href="#" class="nav-link"><i class="icon-magazine"></i> <span>Xəritə </span></a>

            <ul class="nav nav-group-sub" data-submenu-title="Page layouts">
                <li class="nav-item">
                    <a href="{{route('admin.infrastructures-type.index')}}" class="nav-link">
                        <span>Xəritə tip </span></a>
                </li>
                <li class="nav-item">
                    <a href="{{route('admin.infrastructure.index')}}" class="nav-link">
                        <span>Proyekt Xəritə</span></a>
                </li>
            </ul>
        </li>
    </ul>
</li>
<li class="nav-item ">
    <a href="{{route('admin.contact.index')}}" class="nav-link"><i class="icon-phone-hang-up"></i> <span>Kontakt</span></a>
</li>
<!--<li class="nav-item ">-->
<!--    <a href="{{route('admin.setting.index')}}" class="nav-link"><i class="icon-terminal"></i> <span>Setting</span></a>-->
<!--</li>-->
<li class="nav-item ">
    <a href="{{route('clear-cache')}}" class="nav-link"><i class="icon-clear-formatting"></i> <span>Clear cache</span></a>
</li
<li class="nav-item ">
    <a href="{{route('admin.logout')}}" class="nav-link"><i class="fa fa-sign-out"></i> <span>Logout</span></a>
</li>
