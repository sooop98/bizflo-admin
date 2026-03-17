<?php
$requestUri = $_SERVER['REQUEST_URI'];
?>

<!-- ########## START: LEFT PANEL ########## -->
<div class="br-logo"><a href="/"><span>[</span>Bizflo<span>]</span></a></div>
<div class="br-sideleft overflow-y-auto">
    <label class="sidebar-label pd-x-15 mg-t-20">Navigation</label>
    <div class="br-sideleft-menu">
        <a href="#" class="br-menu-link show-sub">
            <div class="br-menu-item">
                <i class="fa fa-th-list"></i>
                <span class="menu-item-label">사용자 관리</span>
                <i class="menu-item-arrow fa fa-angle-down"></i>
            </div>
        </a><!-- menu-item -->
        <ul class="br-menu-sub nav flex-coulumn">
            <li class="nav-item">
                <a href="<?= site_url('user/waiting_list') ?>"
                    class="nav-link <?= strpos($requestUri, '/user/waiting_list') !== false ? 'active' : '' ?>">
                    승인 대기 사용자 목록
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= site_url('user/user_list') ?>"
                    class="nav-link <?= strpos($requestUri, 'user/user_list') !== false ? 'active' : '' ?>">
                    사용자 목록
                </a>
            </li>
        </ul>
    </div><!-- br-sideleft-menu -->
    <br>
</div><!-- br-sideleft -->
<!-- ########## END: LEFT PANEL ########## -->