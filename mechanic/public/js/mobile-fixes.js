// Correções específicas para dispositivos móveis
document.addEventListener('DOMContentLoaded', function() {
    // Corrigir altura da viewport em dispositivos móveis
    function setVH() {
        let vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    }
    
    setVH();
    window.addEventListener('resize', setVH);
    window.addEventListener('orientationchange', setVH);
    
    // Prevenir zoom em inputs em iOS
    if (/iPad|iPhone|iPod/.test(navigator.userAgent)) {
        const inputs = document.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            if (input.style.fontSize === '' || parseFloat(input.style.fontSize) < 16) {
                input.style.fontSize = '16px';
            }
        });
    }
    
    // Corrigir problemas de scroll horizontal
    function preventHorizontalScroll() {
        const body = document.body;
        const html = document.documentElement;
        
        body.style.overflowX = 'hidden';
        html.style.overflowX = 'hidden';
        body.style.width = '100%';
        html.style.width = '100%';
    }
    
    preventHorizontalScroll();
    window.addEventListener('resize', preventHorizontalScroll);
    
    // Adicionar classe para dispositivos móveis
    if (window.innerWidth <= 768) {
        document.body.classList.add('mobile-device');
    }
    
    window.addEventListener('resize', function() {
        if (window.innerWidth <= 768) {
            document.body.classList.add('mobile-device');
        } else {
            document.body.classList.remove('mobile-device');
        }
    });
});

// Função para detectar tipo de dispositivo
function getDeviceType() {
    const width = window.innerWidth;
    if (width <= 480) return 'mobile-small';
    if (width <= 768) return 'mobile';
    if (width <= 1024) return 'tablet';
    return 'desktop';
}

// Aplicar correções específicas por tipo de dispositivo
function applyDeviceSpecificFixes() {
    const deviceType = getDeviceType();
    document.body.className = document.body.className.replace(/device-\w+/g, '');
    document.body.classList.add(`device-${deviceType}`);
}

window.addEventListener('load', applyDeviceSpecificFixes);
window.addEventListener('resize', applyDeviceSpecificFixes);