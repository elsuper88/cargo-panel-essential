<style>
/* Fix para modales anidados en Filament v4 */

/* Modal hijo - posicionamiento correcto */
.fi-modal-window .fi-modal-window {
    z-index: 10000 !important;
    position: fixed !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    margin: 0 !important;
}

/* Backdrop del modal hijo */
.fi-modal-window .fi-modal-backdrop {
    z-index: 9998 !important;
}

/* Contenido del modal hijo */
.fi-modal-window .fi-modal-content {
    max-height: 80vh !important;
    overflow-y: auto !important;
    display: flex !important;
    flex-direction: column !important;
}

/* Footer del modal hijo - posicionamiento correcto */
.fi-modal-window .fi-modal-footer {
    position: relative !important;
    bottom: auto !important;
    margin-top: auto !important;
    background: inherit !important;
    border-top: 1px solid rgb(229 231 235) !important;
    padding: 1rem !important;
    flex-shrink: 0 !important;
}

/* Fix para modo oscuro - border adaptativo */
.dark .fi-modal-window .fi-modal-footer {
    border-top: 1px solid rgb(55 65 81) !important;
}

/* Asegurar que el modal hijo tenga estructura correcta */
.fi-modal-window .fi-modal-window .fi-modal-content {
    display: flex !important;
    flex-direction: column !important;
    min-height: 0 !important;
}
</style>

@livewire('custom-data-table')

