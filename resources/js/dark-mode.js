    // Function to set the mode class on the HTML element
    function setTheme(mode) {
        if (mode === 'dark' || (mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
        }
    }

    // Function to toggle the mode
    window.toggleDarkMode = function() {
        const currentTheme = localStorage.getItem('color-theme');
        const newTheme = (currentTheme === 'dark' || currentTheme === 'system') ? 'light' : 'dark';
        setTheme(newTheme);
    }

    // Check saved preference on load
    const savedTheme = localStorage.getItem('color-theme');

    if (savedTheme) {
        setTheme(savedTheme);
    } else {
        // Default to 'system' preference if none is saved (can be changed to 'dark' or 'light')
        setTheme('system');
    }
