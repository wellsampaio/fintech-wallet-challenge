<template>
  <div class="container mt-5">
    <h2>Dashboard</h2>

    <div class="card p-3 mb-4">
      <h4>Saldo: R$ {{ balance }}</h4>
    </div>

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#transferModal">
      Transferir
    </button>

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

const balance = ref(0)
const transactions = ref([])

async function loadData() {
  const data = await getDashboard()
  balance.value = data.balance
  transactions.value = data.transactions
}

onMounted(loadData)
</script>