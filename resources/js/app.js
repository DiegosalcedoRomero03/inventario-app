import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * jQuery + DataTables
 */
import $ from 'jquery';
window.$ = $;
window.jQuery = $;

import DataTable from 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.css';

// Exponer DataTable para usarlo en Blade
window.DataTable = DataTable;

Alpine.start();
