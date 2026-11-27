document.addEventListener('DOMContentLoaded', () => {
    // 1. Filtro dinámico en tiempo real de médicos por especialidad (Manipulación del DOM)
    const filtroEspecialidad = document.getElementById('filtroEspecialidad');
    const buscadorMedico = document.getElementById('buscadorMedico');
    const tarjetasMedicos = document.querySelectorAll('.medico-item');

    function filtrarDirectorio() {
        const espVal = filtroEspecialidad ? filtroEspecialidad.value : 'all';
        const texto = buscadorMedico ? buscadorMedico.value.toLowerCase().trim() : '';
        let visibles = 0;

        tarjetasMedicos.forEach(card => {
            const cardEsp = card.getAttribute('data-especialidad');
            const cardNombre = (card.getAttribute('data-nombre') || '').toLowerCase();
            const coincideEsp = (espVal === 'all' || cardEsp === espVal);
            const coincideTexto = (texto === '' || cardNombre.includes(texto));

            if (coincideEsp && coincideTexto) {
                card.classList.remove('d-none');
                visibles++;
            } else {
                card.classList.add('d-none');
            }
        });

        const contador = document.getElementById('contadorMedicos');
        if (contador) {
            contador.textContent = `${visibles} especialista(s) disponible(s)`;
        }
    }

    if (filtroEspecialidad) filtroEspecialidad.addEventListener('change', filtrarDirectorio);
    if (buscadorMedico) buscadorMedico.addEventListener('input', filtrarDirectorio);

    // 2. Consumo asíncrono (fetch) de nuestro Web Service REST (/api/citas.php) para validar horarios ocupados
    const selectMedicoCita = document.getElementById('id_medico');
    const inputFechaCita = document.getElementById('fecha_cita');
    const alertaDisponibilidad = document.getElementById('alertaDisponibilidad');

    async function consultarDisponibilidadAPI() {
        if (!selectMedicoCita || !inputFechaCita || !alertaDisponibilidad) return;
        const idMedico = selectMedicoCita.value;
        const fecha = inputFechaCita.value;
        if (!idMedico || !fecha) return;

        alertaDisponibilidad.className = 'alert alert-info py-2 small mt-2';
        alertaDisponibilidad.textContent = 'Consultando disponibilidad en tiempo real vía Web Service...';

        try {
            const resp = await fetch(`/api/citas.php?id_medico=${encodeURIComponent(idMedico)}&fecha=${encodeURIComponent(fecha)}`);
            const data = await resp.json();
            if (data.status === 'success') {
                if (data.horas_ocupadas.length === 0) {
                    alertaDisponibilidad.className = 'alert alert-success py-2 small mt-2';
                    alertaDisponibilidad.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Todos los horarios están disponibles para esta fecha.';
                } else {
                    alertaDisponibilidad.className = 'alert alert-warning py-2 small mt-2';
                    alertaDisponibilidad.innerHTML = `<i class="bi bi-exclamation-triangle-fill me-1"></i>Horarios ya reservados ese día: <strong>${data.horas_ocupadas.join(', ')}</strong>`;
                }
            }
        } catch (err) {
            alertaDisponibilidad.classList.add('d-none');
        }
    }

    if (selectMedicoCita) selectMedicoCita.addEventListener('change', consultarDisponibilidadAPI);
    if (inputFechaCita) inputFechaCita.addEventListener('change', consultarDisponibilidadAPI);

    // 3. Consumo del Web Service Externo OpenFDA (/api/farmacia_externa.php) desde el DOM
    const btnBuscarFarmacia = document.getElementById('btnBuscarFarmacia');
    const inputMedicamento = document.getElementById('inputMedicamento');
    const contenedorFarmacia = document.getElementById('resultadoFarmacia');

    async function buscarEnVademecumExterno() {
        if (!inputMedicamento || !contenedorFarmacia) return;
        const termino = inputMedicamento.value.trim() || 'ibuprofen';
        contenedorFarmacia.innerHTML = '<div class="text-muted small"><span class="spinner-border spinner-border-sm me-2"></span>Consultando API externa OpenFDA...</div>';

        try {
            const res = await fetch(`/api/farmacia_externa.php?q=${encodeURIComponent(termino)}`);
            const json = await res.json();
            if (json.ok && json.datos) {
                let html = `<div class="small text-success mb-2"><i class="bi bi-cloud-check me-1"></i>Fuente: <strong>${json.fuente}</strong></div>`;
                json.datos.forEach(med => {
                    html += `
                        <div class="border rounded p-2 mb-2 bg-white">
                            <div class="fw-bold text-primary">${med.nombre_generico} <span class="badge bg-light text-dark border ms-1">${med.via}</span></div>
                            <div class="small text-muted">Marca: ${med.marca} | Lab: ${med.fabricante}</div>
                            <div class="small mt-1">${med.indicaciones}</div>
                        </div>`;
                });
                contenedorFarmacia.innerHTML = html;
            }
        } catch (e) {
            contenedorFarmacia.innerHTML = '<div class="alert alert-danger py-2 small">No se pudo conectar con el servicio externo.</div>';
        }
    }

    if (btnBuscarFarmacia) {
        btnBuscarFarmacia.addEventListener('click', buscarEnVademecumExterno);
    }

    // 4. Validación Bootstrap en formularios del lado cliente
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // 5. Cargar datos en Modal de Historial Médico (Panel Administrador)
    const modalHistorial = document.getElementById('modalHistorial');
    if (modalHistorial) {
        modalHistorial.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            document.getElementById('modal_id_cita').value = button.getAttribute('data-idcita');
            document.getElementById('modal_paciente_label').textContent = button.getAttribute('data-paciente');
        });
    }
});
