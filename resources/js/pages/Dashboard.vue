<template>
  

  <div class="container mt-5">
    <button class="btn btn-danger mb-3 ms-2" @click="handleLogout">
    Sair
  </button>
    <h2>Dashboard</h2>

    <div class="card p-3 mb-4">
      <h4>Saldo: R$ {{ balance }}</h4>
    </div>

    <button class="btn btn-success mb-3" @click="openTransfer">
      Transferir
    </button>

    <button 
      class="btn btn-secondary mb-3 ms-2"
      @click="openHistory">
      Histórico
    </button>
    <TransactionHistoryModal />

    <div class="card p-3">
      <h5>Últimas transações</h5>

      <ul class="list-group mt-2">
        <li v-for="t in transactions" :key="t.id" class="list-group-item d-flex justify-content-between">
            <span>Para: {{ t.receiver.name }}</span>
            <span class="text-danger fw-bold">- R$ {{ t.amount }}</span>
        </li>
      </ul>
    </div>

    <TransferModal @success="loadData" />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getDashboard } from '../services/walletService'
import TransferModal from '../components/TransferModal.vue'
import TransactionHistoryModal from '../components/TransactionHistoryModal.vue'
import { Modal } from 'bootstrap'
import { logout } from '../services/authService'

async function handleLogout() {
  await logout()
}

const transferModalRef = ref(null)

function openTransfer() {
  const el = document.getElementById('transferModal')
  Modal.getOrCreateInstance(el).show()
}


const balance = ref(0)
const transactions = ref([])

const historyModal = ref(null)

async function loadData() {
  const data = await getDashboard()
  balance.value = data.balance
  transactions.value = data.transactions
}

function openHistory() {
  if (!historyModal.value) {
    const el = document.getElementById('historyModal')
    historyModal.value = new Modal(el)
  }

  historyModal.value.show()
}

onMounted(loadData)
</script>