// Init Lucide Icons
lucide.createIcons();

// Mobile Sidebar Logic
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("sidebarOverlay");
const toggleBtn = document.getElementById("mobileToggle");

function toggleSidebar() {
  sidebar.classList.toggle("show");
  overlay.classList.toggle("show");
}

toggleBtn.addEventListener("click", toggleSidebar);
if (overlay) overlay.addEventListener("click", toggleSidebar);

// Theme Toggle Logic
const themeToggleBtn = document.getElementById('themeToggle');

function updateThemeIcon(theme) {
    if (!themeToggleBtn) return;
    const newIconName = theme === 'dark' ? 'sun' : 'moon';
    themeToggleBtn.innerHTML = `<i data-lucide="${newIconName}" id="themeIcon" style="width: 18px; height: 18px;"></i>`;
    lucide.createIcons();
}

if (themeToggleBtn) {
    const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
    updateThemeIcon(currentTheme);

    themeToggleBtn.addEventListener('click', () => {
        const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon(newTheme);
    });
}
