import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
window.Chart = Chart;
window.createIcons = createIcons;
window.lucideIcons = icons;

// Toast notification dispatcher
window.showToast = function (message, type = 'success') {
    window.dispatchEvent(new CustomEvent('notify', {
        detail: { message, type, id: Date.now() }
    }));
};

// Global format currency
window.formatCurrency = function (amount, currency = '$') {
    return currency + parseFloat(amount || 0).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
};

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
});

// Re-render icons on Alpine mutations
document.addEventListener('alpine:initialized', () => {
    createIcons({ icons });
});

Alpine.start();
