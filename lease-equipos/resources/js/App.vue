<script setup>
import { ref, computed, onMounted } from 'vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Button from 'primevue/button';
import Message from 'primevue/message';
import { FilterMatchMode } from '@primevue/core/api';

const equipos = ref([]);
const cargando = ref(true);
const validando = ref(false);
const error = ref('');
const textoPegado = ref('');
const codigosActivos = ref([]);
const noEncontrados = ref([]);

const columnas = [
    { field: 'codigo', header: 'Código' },
    { field: 'cliente', header: 'Cliente' },
    { field: 'tipo', header: 'Tipo' },
    { field: 'estado', header: 'Estado' },
    { field: 'fecha_entrega', header: 'Fecha de Entrega' },
];

const filtros = ref(Object.fromEntries(
    columnas.map(c => [c.field, { value: null, matchMode: FilterMatchMode.CONTAINS }])
));

// para normalizar los códigos pegados de Excel
function leerCodigos(texto) {
    return [...new Set(
        texto.split(/[\n\r\t,;]+/).map(c => c.trim().toUpperCase()).filter(Boolean)
    )];
}

const equiposVisibles = computed(() => {
    if (!codigosActivos.value.length) return equipos.value;
    return equipos.value.filter(e =>
        codigosActivos.value.some(c => e.codigo.toUpperCase().includes(c))
    );
});

async function cargarEquipos() {
    try {
        const res = await fetch('/api/equipos', { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        equipos.value = await res.json();
    } catch {
        error.value = 'No se pudieron cargar los equipos. Recarga la página.';
    } finally {
        cargando.value = false;
    }
}

async function filtrarPorCodigos() {
    const codigos = leerCodigos(textoPegado.value);
    error.value = '';
    noEncontrados.value = [];
    if (!codigos.length) {
        error.value = 'Pega al menos un código.';
        return;
    }
    codigosActivos.value = codigos;
    validando.value = true;
    try {
        const res = await fetch('/api/validar-equipos', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ codigos }),
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const data = await res.json();
        noEncontrados.value = data.no_encontrados;
    } catch {
        error.value = 'No se pudo validar los códigos con el servidor.';
    } finally {
        validando.value = false;
    }
}

function limpiar() {
    textoPegado.value = '';
    codigosActivos.value = [];
    noEncontrados.value = [];
    error.value = '';
}

onMounted(cargarEquipos);
</script>

<template>
    <main class="contenedor">
        <h1>Equipos en alquiler</h1>

        <section class="pegado">
            <label for="codigos">Pega códigos desde Excel (uno por línea)</label>
            <Textarea id="codigos" v-model="textoPegado" rows="5" autoResize placeholder="EQ001&#10;EQ002&#10;EQ999" />
            <div class="acciones">
                <Button label="Filtrar por códigos pegados" :loading="validando" @click="filtrarPorCodigos" />
                <Button label="Limpiar" severity="secondary" outlined @click="limpiar" />
            </div>
            <Message v-if="noEncontrados.length" severity="warn" :closable="false">
                No se encontraron {{ noEncontrados.length }} código(s): {{ noEncontrados.join(', ') }}
            </Message>
            <Message v-if="error" severity="error" :closable="false">{{ error }}</Message>
        </section>

        <DataTable
            :value="equiposVisibles"
            v-model:filters="filtros"
            filterDisplay="row"
            dataKey="id"
            :loading="cargando"
            paginator
            :rows="10"
            stripedRows
            emptyMessage="No hay equipos que coincidan."
        >
            <Column
                v-for="col in columnas"
                :key="col.field"
                :field="col.field"
                :header="col.header"
                sortable
                :showFilterMenu="false"
            >
                <template #filter="{ filterModel, filterCallback }">
                    <InputText
                        v-model="filterModel.value"
                        @input="filterCallback()"
                        :placeholder="`Buscar ${col.header.toLowerCase()}`"
                        size="small"
                    />
                </template>
            </Column>
        </DataTable>
    </main>
</template>

<style scoped>
.contenedor { max-width: 1100px; margin: 0 auto; padding: 24px 16px; }
h1 { font-size: 1.75rem; font-weight: 700; margin-bottom: 16px; }
.pegado { display: grid; gap: 10px; margin-bottom: 20px; }
.acciones { display: flex; flex-wrap: wrap; gap: 8px; }
</style>