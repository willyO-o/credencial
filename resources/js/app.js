import './bootstrap';

import './principal';

// import  '../../public/admin/js/persona/indexPersona';
// import  '../../public/admin/js/inscripcion/indexInscripcion';


import '../css/app.css';

window.baseUrl = window.location.origin;
window.crfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
