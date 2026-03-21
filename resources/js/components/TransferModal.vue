<template>
  <div class="modal fade" id="transferModal" tabindex="-1">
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
import { reactive, ref } from 'vue'
import { transfer } from '../services/walletService'
import Swal from 'sweetalert2'
import { Modal } from 'bootstrap'

const emit = defineEmits(['success'])

const form = reactive({
  email: '',
  amount: ''
})

const loading = ref(false)

function waitForModalClose(modalEl) {
  return new Promise((resolve) => {
    modalEl.addEventListener('hidden.bs.modal', resolve, { once: true })
  })
}

function cleanupBackdrop() {
  document.querySelectorAll('.modal-backdrop').forEach(el => el.remove())
  document.body.classList.remove('modal-open')
  document.body.style.removeProperty('overflow')
  document.body.style.removeProperty('padding-right')
}

async function submit() {
  loading.value = true

  try {
    await transfer(form)

    const modalEl = document.getElementById('transferModal')
    const modal = Modal.getOrCreateInstance(modalEl)

    modal.hide()
    await waitForModalClose(modalEl)
    cleanupBackdrop()

    await Swal.fire({
      icon: 'success',
      title: 'Sucesso!',
      text: 'Transferência realizada com sucesso',
      confirmButtonColor: '#198754'
    })

    cleanupBackdrop()

    form.email = ''
    form.amount = ''
    emit('success')

  } catch (err) {
    const modalEl = document.getElementById('transferModal')
    Modal.getOrCreateInstance(modalEl).hide()
    await waitForModalClose(modalEl)
    cleanupBackdrop()

    await Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: err.message || 'Erro ao transferir'
    })

    cleanupBackdrop()

  } finally {
    loading.value = false
  }
}
</script>