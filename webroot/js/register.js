"use strict";
(() => {
    'use strict';
    const selectRol = document.getElementById('select-rol-register');
    const avisoLlave = document.getElementById('aviso-llave');
    if (!selectRol || !avisoLlave)
        return;
    const rolesConLlave = ['medico', 'recepcionista'];
    const toggleAviso = () => {
        const selectedOption = selectRol.options[selectRol.selectedIndex];
        const texto = (selectedOption?.text || '').trim().toLowerCase();
        const requiere = rolesConLlave.some(rol => texto.includes(rol));
        if (requiere) {
            avisoLlave.style.display = 'block';
        }
        else {
            avisoLlave.style.display = 'none';
        }
    };
    selectRol.addEventListener('change', toggleAviso);
    toggleAviso(); // Ejecutar al cargar
})();
