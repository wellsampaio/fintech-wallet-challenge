<template>
  <div class="modal fade" id="historyModal" tabindex="-1" ref="modalRef">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">

        <div class="modal-header">
          <h5>Histórico de Transações</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="row mb-3">
            <div class="col">
              <select v-model="filters.type" class="form-control">
                <option value="">Todos</option>
                <option value="debit">Débito</option>
                <option value="credit">Crédito</option>
              </select>
            </div>

            <div class="col">
              <input type="date" v-model="filters.start_date" class="form-control" />
            </div>

            <div class="col">
              <input type="date" v-model="filters.end_date" class="form-control" />
            </div>

            <div class="col">
              <button class="btn btn-primary w-100" @click="loadData(1)">
                Filtrar
              </button>
            </div>
          </div>

          <div ref="table"></div>

          <div class="d-flex justify-content-between align-items-center mt-2">
            <button
              class="btn btn-sm btn-outline-secondary"
              :disabled="currentPage === 1"
              @click="loadData(currentPage - 1)"
            >
              « Anterior
            </button>

            <span>Página {{ currentPage }} de {{ lastPage }}</span>

            <button
              class="btn btn-sm btn-outline-secondary"
              :disabled="currentPage === lastPage"
              @click="loadData(currentPage + 1)"
            >
              Próxima »
            </button>
          </div>

        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue'
import { TabulatorFull as Tabulator } from 'tabulator-tables'
import axios from 'axios'

const table = ref(null)
const modalRef = ref(null)

let tabulator = null

const filters = ref({
  type: '',
  start_date: '',
  end_date: ''
})

const currentPage = ref(1)
const lastPage = ref(1)

async function loadData(page = 1) {
  const params = {
    page,
    ...Object.fromEntries(
      Object.entries(filters.value).filter(([_, v]) => v !== '')
    )
  }

  console.log('params:', params)

  const response = await axios.get('/api/transactions', {
    params,
    headers: {
      Authorization: `Bearer ${localStorage.getItem('token')}`
    }
  })

  currentPage.value = response.data.current_page
  lastPage.value = response.data.last_page

  tabulator.setData(response.data.data)
}

onMounted(async () => {
  await nextTick()

  if (!modalRef.value) return

  modalRef.value.addEventListener('shown.bs.modal', () => {
    if (!table.value) return

    if (!tabulator) {
      tabulator = new Tabulator(table.value, {
        layout: "fitColumns",
        height: "300px",
        data: [],
        columns: [
          {
            title: "Data",
            field: "created_at",
            formatter: cell => new Date(cell.getValue()).toLocaleString('pt-BR')
          },
          {
            title: "Tipo",
            field: "type",
            formatter: cell => cell.getValue() === 'debit'
              ? '<span class="text-danger fw-bold">Débito</span>'
              : '<span class="text-success fw-bold">Crédito</span>'
          },
          {
            title: "Valor",
            field: "amount",
            formatter: cell => `R$ ${Number(cell.getValue()).toFixed(2)}`
          },
          {
            title: "Usuário",
            formatter: cell => {
              const data = cell.getData()
              return data.type === 'debit'
                ? data.receiver?.name || '-'
                : data.sender?.name || '-'
            }
          }
        ]
      })
    }

    loadData(1)
  })
})
</script>