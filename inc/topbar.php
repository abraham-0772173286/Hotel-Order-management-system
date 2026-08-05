<?php
/**
 * inc/topbar.php  Shared topbar included on every page.
 * Requires Bootstrap 5 + Bootstrap Icons + lang.js + sidebar.js
 */
?>
<div class="topbar">
  <i class="bi bi-list" id="toggleSidebar" title="Toggle Menu"></i>

  <div class="topbar-icons">
    <i class="bi bi-bell" title="Notifications"></i>

    <!-- Language switcher -->
    <div class="dropdown">
      <span class="d-flex align-items-center gap-1" style="cursor:pointer;"
            data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-globe2"></i>
        <span id="currentLangLabel">EN</span>
        <i class="bi bi-caret-down-fill" style="font-size:10px;"></i>
      </span>
      <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size:14px;">
        <li><h6 class="dropdown-header" data-i18n="selectLang">Select Language</h6></li>
        <li><a class="dropdown-item" href="#" onclick="setLang('en');return false;">🇬🇧 English</a></li>
        <li><a class="dropdown-item" href="#" onclick="setLang('sw');return false;">🇰🇪 Kiswahili</a></li>
        <li><a class="dropdown-item" href="#" onclick="setLang('fr');return false;">🇫🇷 Français</a></li>
        <li><a class="dropdown-item" href="#" onclick="setLang('ar');return false;">🇸🇦 العربية</a></li>
      </ul>
    </div>

    <!-- Fullscreen -->
    <i class="bi bi-arrows-fullscreen" id="fsIcon" title="Toggle Fullscreen" onclick="toggleFullscreen()"></i>

    <div class="user-box">
      <i class="bi bi-person-circle" style="font-size:20px;"></i>
      <span data-i18n="cashier">Cashier</span>
      <i class="bi bi-caret-down-fill" style="font-size:10px;"></i>
    </div>
  </div>
</div>
