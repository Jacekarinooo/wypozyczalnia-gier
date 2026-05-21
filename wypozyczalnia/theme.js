document.addEventListener("DOMContentLoaded", function() {
    const switcherDiv = document.createElement("div");
    switcherDiv.id = "theme-switcher";

    const buttons = [
        { id: 'light', icon: '☀️', title: 'Jasny Motyw' },
        { id: 'dark', icon: '🌙', title: 'Ciemny Motyw' },
        { id: 'contrast', icon: '👁️', title: 'Wysoki Kontrast (Jasny)' },
        { id: 'contrast-dark', icon: '🕶️', title: 'Wysoki Kontrast (Ciemny)' }
    ];

    buttons.forEach(btn => {
        const button = document.createElement("button");
        button.className = "theme-btn";
        button.title = btn.title;
        button.innerHTML = btn.icon;
        button.onclick = () => setTheme(btn.id);
        
        if (getSavedTheme() === btn.id) {
            button.classList.add("active");
        }
        
        switcherDiv.appendChild(button);
    });

    document.body.appendChild(switcherDiv);
    applyTheme(getSavedTheme());
});

function setTheme(themeName) {
    localStorage.setItem('theme', themeName);
    applyTheme(themeName);
    
    document.querySelectorAll('.theme-btn').forEach(btn => {
        btn.classList.remove('active');

        if (btn.onclick.toString().includes(themeName)) {
            btn.classList.add('active');
        }
    });
}

function getSavedTheme() {
    return localStorage.getItem('theme') || 'light';
}

function applyTheme(themeName) {
    const body = document.body;
    body.classList.remove('dark-mode', 'high-contrast', 'dark-high-contrast');

    if (themeName === 'dark') {
        body.classList.add('dark-mode');
    } else if (themeName === 'contrast') {
        body.classList.add('high-contrast');
    } else if (themeName === 'contrast-dark') {
        body.classList.add('dark-high-contrast');
    }
}