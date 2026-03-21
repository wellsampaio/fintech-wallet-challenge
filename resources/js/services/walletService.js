import { authFetch } from './api'
export async function getDashboard() {
  return await authFetch('/dashboard')
}

/**
 * @param {Object} data
 * @param {string} data.email
 * @param {number} data.amount
 */
export async function transfer(data) {
  return await authFetch('/transfer', {
    method: 'POST',
    body: JSON.stringify({
      email: data.email,
      amount: Number(data.amount)
    })
  })
}

export async function getTransactions(params = '') {
  return await authFetch(`/transactions${params}`)
}