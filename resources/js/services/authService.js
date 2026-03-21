export async function login(data) {
  const response = await fetch('/api/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      email: data.email,
      password: data.password
    })
  })

  const result = await response.json()

  if (!response.ok) {
    throw new Error(result.error || 'Credenciais inválidas')
  }

  localStorage.setItem('token', result.token)

  return result
}

export function logout() {
  localStorage.removeItem('token')
  window.location.href = '/login'
}

export function isAuthenticated() {
  return !!localStorage.getItem('token')
}