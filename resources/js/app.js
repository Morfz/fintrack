import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

// Expose globally for inline Blade scripts
window.Alpine = Alpine;
window.Chart = Chart;

Alpine.start();
