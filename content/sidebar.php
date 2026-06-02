<?php

$menus = mysqli_query($koneksi, "SELECT * FROM menus WHERE parent_id IS NULL AND is_active =1 ORDER BY sort_order ASC"); //5,4,3,2,1
// $rowMenus = mysqli_fetch_all($menus, MYSQLI_ASSOC);


?>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <!-- LOGO -->
    <div class="app-brand demo" style="display:flex; justify-content:center; align-items:center; padding:15px 0;">

        <a href="index.html" class="app-brand-link"
            style="display:flex; justify-content:center; align-items:center; width:100%;">

            <span class="app-brand-logo demo" style="display:flex; justify-content:center; width:100%;">

                <img src="indo.png" alt="Logo DapoyMart" width="180"
                    style="border-radius:10px; display:block; margin:auto;">

            </span>

        </a>

        <!-- TOGGLE MENU -->
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">

            <i class="bx bx-chevron-left bx-sm align-middle"></i>

        </a>

    </div>

    <div class="menu-inner-shadow"></div>

    <?php
    $rowMenus = mysqli_fetch_all($menus, MYSQLI_ASSOC);
    ?>

    <ul class="menu-inner py-1">

        <?php foreach ($rowMenus as $menu): ?>

            <?php
            $menu_id = $menu['id'];

            $subMenus = mysqli_query(
                $koneksi,
                "SELECT * FROM menus
             WHERE parent_id='$menu_id'
             AND is_active = 1
             ORDER BY sort_order ASC"
            );

            $hasSubMenus = mysqli_num_rows($subMenus);
            ?>

            <li class="menu-item">

                <?php if ($hasSubMenus > 0): ?>

                    <a href="javascript:void(0);" class="menu-link menu-toggle">

                        <i class="menu-icon tf-icons bx <?= $menu['icon'] ?>"></i>

                        <div><?= $menu['name'] ?></div>

                    </a>

                    <ul class="menu-sub">

                        <?php foreach ($subMenus as $subMenu): ?>

                            <li class="menu-item">

                                <a href="?page=<?= $subMenu['url'] ?>" class="menu-link">

                                    <div><?= $subMenu['name'] ?></div>

                                </a>

                            </li>

                        <?php endforeach ?>

                    </ul>

                <?php else: ?>

                    <a href="?page=<?= $menu['url'] ?>" class="menu-link">

                        <i class="menu-icon tf-icons bx <?= $menu['icon'] ?>"></i>

                        <div><?= $menu['name'] ?></div>

                    </a>

                <?php endif ?>

            </li>

        <?php endforeach ?>

    </ul>

</aside>