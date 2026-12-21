"use strict";
const BURBUJAS = [
    {
        titulo: '1. Revisa tu DNI',
        puntos: [
            'En el DNI convencional de mayores y DNIe aparece al reverso; en el de menores, al anverso.',
            'El registro es facultativo: no todos los DNI lo traen impreso.',
            'Si no figura y deseas añadirlo, debes hacer un trámite presencial (inscripción, renovación o rectificación) con un documento de sustento emitido por un profesional o centro médico autorizado por el MINSA.',
        ],
        nota: 'No aplica para duplicados ni gestiones web.',
    },
    {
        titulo: '2. Portales de establecimientos o bancos de sangre',
        puntos: [
            'Si te atendiste o donaste en un centro específico, revisa sus canales oficiales.',
            'Ejemplo: consulta los resultados del Banco de Sangre del INEN en gob.pe si eres paciente o donante de esa institución.',
        ],
    },
    {
        titulo: '3. Historial clínico y análisis previos',
        puntos: [
            'Revisa informes de controles prenatales, preoperatorios, chequeos o carnés de donación de sangre.',
        ],
    },
    {
        titulo: '4. Laboratorio clínico o centro de salud',
        puntos: [
            'Si no tienes un registro confiable, solicita una prueba de grupo sanguíneo y factor Rh (no suele requerir ayuno).',
            'Puedes revisar la guía de tipificación sanguínea de SYNLAB Perú o acudir a tu posta/hospital con tu DNI.',
        ],
    },
];
let indiceBurbuja = 0;
let burbujaActual = null;
let temporizador = null;
function crearBurbuja(info, contenedor) {
    const b = document.createElement('div');
    b.className = 'gs-bubble';
    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'gs-close';
    close.innerHTML = '&times;';
    close.addEventListener('click', () => {
        b.remove();
        burbujaActual = null;
    });
    const h = document.createElement('h6');
    h.textContent = info.titulo;
    const ul = document.createElement('ul');
    info.puntos.forEach((p) => {
        const li = document.createElement('li');
        li.textContent = p;
        ul.appendChild(li);
    });
    b.appendChild(close);
    b.appendChild(h);
    b.appendChild(ul);
    if (info.nota) {
        const nota = document.createElement('div');
        nota.style.marginTop = '6px';
        nota.style.color = '#6c757d';
        nota.textContent = info.nota;
        b.appendChild(nota);
    }
    const rect = contenedor.getBoundingClientRect();
    b.style.top = `${rect.bottom + window.scrollY + 10}px`;
    b.style.left = `${rect.left + window.scrollX}px`;
    document.body.appendChild(b);
    return b;
}
function mostrarSiguienteBurbuja(contenedor) {
    if (burbujaActual) {
        burbujaActual.remove();
        burbujaActual = null;
    }
    const info = BURBUJAS[indiceBurbuja % BURBUJAS.length];
    burbujaActual = crearBurbuja(info, contenedor);
    indiceBurbuja++;
    if (temporizador) {
        window.clearTimeout(temporizador);
    }
    temporizador = window.setTimeout(() => {
        if (burbujaActual) {
            burbujaActual.remove();
            burbujaActual = null;
        }
    }, 9000);
}
document.addEventListener('DOMContentLoaded', () => {
    const card = document.getElementById('grupoSanguineoCard');
    const btn = document.getElementById('btnAyudaGrupo');
    const select = document.getElementById('grupoSanguineoSelect');
    if (!card || !btn)
        return;
    btn.addEventListener('click', () => {
        mostrarSiguienteBurbuja(card);
    });
    // Mostrar automáticamente la primera burbuja al enfocar el select
    select?.addEventListener('focus', () => {
        if (!burbujaActual) {
            indiceBurbuja = 0;
            mostrarSiguienteBurbuja(card);
        }
    });
    // Cerrar al hacer clic fuera
    document.addEventListener('click', (e) => {
        if (!burbujaActual)
            return;
        const target = e.target;
        if (!burbujaActual.contains(target) && !card.contains(target)) {
            burbujaActual.remove();
            burbujaActual = null;
        }
    });
    // Cerrar con Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && burbujaActual) {
            burbujaActual.remove();
            burbujaActual = null;
        }
    });
});
