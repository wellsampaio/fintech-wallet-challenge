<template>
  <div class="container mt-5" style="max-width: 400px;">
    <h2 class="mb-4">Login</h2>

    <form @submit.prevent="handleLogin">
      <div class="mb-3">
        <label>Email</label>
        <input v-model="form.email" type="email" class="form-control" required />
      </div>

      <div class="mb-3">
        <label>Senha</label>
        <input v-model="form.password" type="password" class="form-control" required />
      </div>

      <button class="btn btn-primary w-100">Entrar</button>
    </form>

    <div v-if="error" class="alert alert-danger mt-3">
      {{ error }}
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { login } from '../services/authService'
import { useRouter } from 'vue-router'

const router = useRouter()

const form = reactive({
  email: '',
  password: ''
})

const error = ref(null)

async function handleLogin() {
  error.value = null

  try {
    const response = await login(form)

    // salva token
    localStorage.setItem('token', response.token)

    router.push('/')
  } catch (err) {
    error.value = err.message
  }
}
</script>