/**
 * Register — Prometheus by Power
 * Lógica para mostrar aviso de llave según el rol seleccionado.
 */
(() => {
    'use strict';

    const selectRol = document.getElementById('select-rol-register') as HTMLSelectElement | null;
    const avisoLlave = document.getElementById('aviso-llave') as HTMLDivElement | null;

    if (!selectRol || !avisoLlave) return;

    // Roles que requieren llave
    const rolesConLlave = ['medico', 'recepcionista'];

    const toggleAviso = (): void => {
        const selectedOption = selectRol.options[selectRol.selectedIndex];
        const texto = (selectedOption?.text || '').trim().toLowerCase();
        
        // Verificamos si el texto del rol seleccionado está en la lista
        const requiere = rolesConLlave.some(rol => texto.includes(rol));

        if (requiere) {
            avisoLlave.style.display = 'block';
        } else {
            avisoLlave.style.display = 'none';
        }
    };

    selectRol.addEventListener('change', toggleAviso);
    
    // Ejecutar al cargar la página por si hay un rol preseleccionado
    toggleAviso();
})();