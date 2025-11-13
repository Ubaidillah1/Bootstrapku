console.log('JavaScript loaded successfully!');

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM fully loaded');
    
    const loadingScreen = document.querySelector('.loading-screen');
    
    if (loadingScreen) {
        console.log('Loading screen found');

        setTimeout(() => {
            console.log('Hiding loading screen');
            loadingScreen.style.opacity = '0';
            loadingScreen.style.transition = 'opacity 0.3s ease';
            
            setTimeout(() => {
                loadingScreen.style.display = 'none';
                console.log('Loading screen hidden');
                
                if (typeof animateElements === 'function') {
                    animateElements();
                }
            }, 300);
        }, 800);
    } else {
        console.log('No loading screen found');
    }
});

window.addEventListener('load', function() {
    console.log('Window fully loaded');
    const loadingScreen = document.querySelector('.loading-screen');
    if (loadingScreen && loadingScreen.style.display !== 'none') {
        console.log('Force hiding loading screen from window load');
        loadingScreen.style.opacity = '0';
        setTimeout(() => {
            loadingScreen.style.display = 'none';
        }, 300);
    }
});