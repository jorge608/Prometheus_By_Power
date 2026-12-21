/**
 * Register — Prometheus by Power
 * Lógica para mostrar aviso de llave según el rol seleccionado
 * y validar la coincidencia de contraseñas en el cliente.
 */
(() => {
    'use strict';

    // --- Aviso de llave según rol ---
    const selectRol = document.getElementById('select-rol-register') as HTMLSelectElement | null;
    const avisoLlave = document.getElementById('aviso-llave') as HTMLDivElement | null;

    if (selectRol && avisoLlave) {
        // Roles que requieren llave
        const rolesConLlave = ['medico', 'recepcionista', 'enfermeria'];

        const toggleAviso = (): void => {
            const selectedOption = selectRol.options[selectRol.selectedIndex];
            const texto = (selectedOption?.text || '').trim().toLowerCase();

            // Verificamos si el texto del rol seleccionado está en la lista
            const requiere = rolesConLlave.some(rol => texto.includes(rol));

            avisoLlave.style.display = requiere ? 'block' : 'none';
        };

        selectRol.addEventListener('change', toggleAviso);
        toggleAviso();
    }

    // --- Validación de coincidencia de contraseñas ---
    const formRegister = document.getElementById('form-register') as HTMLFormElement | null;
    const inputPassword = document.getElementById('password') as HTMLInputElement | null;
    const inputConfirm  = document.getElementById('confirm-password') as HTMLInputElement | null;

    if (formRegister && inputPassword && inputConfirm) {
        formRegister.addEventListener('submit', (event) => {
            if (inputPassword.value !== inputConfirm.value) {
                event.preventDefault();
                inputConfirm.setCustomValidity('Las contraseñas no coinciden.');
                inputConfirm.reportValidity();
            } else {
                inputConfirm.setCustomValidity('');
            }
        });

        // Limpiar el mensaje cuando el usuario vuelva a escribir
        inputConfirm.addEventListener('input', () => {
            if (inputPassword.value === inputConfirm.value) {
                inputConfirm.setCustomValidity('');
            }
        });

        // También limpiar si cambia el campo original
        inputPassword.addEventListener('input', () => {
            if (inputPassword.value === inputConfirm.value) {
                inputConfirm.setCustomValidity('');
            }
        });
    }
})();