// Admin panel entry. Alpine is started here, after the chart helpers are defined:
// importing app.js instead would let the bundler run Alpine.start() before charts.js.
import './bootstrap';
import './charts';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();
