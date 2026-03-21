<template>
  <div class="modal fade" id="transferModal" tabindex="-1" ref="modalRef">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Transferir</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input
            v-model="form.email"
            class="form-control mb-2"
            placeholder="Email do destinatário"
          />
          <input
            v-model="form.amount"
            type="number"
            class="form-control"
            placeholder="Valor"
          />
        </div>

        <div class="modal-footer">
          <button class="btn btn-primary w-100" @click="submit" :disabled="loading">
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            {{ loading ? 'Enviando...' : 'Transferir' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue'
import { transfer } from '../services/walletService'
import Swal from 'sweetalert2'
import { Modal } from 'bootstrap'

const emit = defineEmits(['success'])
const modalRef = ref(null)
let modalInstance = null

const form = reactive({
  email: '',
  amount: ''
})

const loading = ref(false)

onMounted(() => {
  modalInstance = new Modal(modalRef.value, {
    backdrop: 'static', // evita fechar clicando fora durante o processo
    keyboard: false
  })

  // garante limpeza completa quando o modal fechar
  modalRef.value.addEventListener('hidden.bs.modal', () => {
    document.body.classList.remove('modal-open')
    document.body.style.removeProperty('overflow')
    document.body.style.removeProperty('padding-right')
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove())
  })
})

async function submit() {
  loading.value = true

  try {
    await transfer(form)

    // fecha o modal e aguarda o evento hidden
    await new Promise((resolve) => {
      modalRef.value.addEventListener('hidden.bs.modal', resolve, { once: true })
      modalInstance.hide()
    })

    form.email = ''
    form.amount = ''
    emit('success')

    await Swal.fire({
      icon: 'success',
      title: 'Sucesso!',
      text: 'Transferência realizada com sucesso',
      confirmButtonColor: '#198754'
    })

  } catch (err) {
    await new Promise((resolve) => {
      modalRef.value.addEventListener('hidden.bs.modal', resolve, { once: true })
      modalInstance.hide()
    })

    await Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: err.message || 'Erro ao transferir'
    })

  } finally {
    loading.value = false
  }
}
</script>