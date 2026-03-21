export async function authFetch(url, options = {}) {
  const token = localStorage.getItem('token')

  const response = await fetch(`/api${url}`, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      Authorization: `Bearer ${token}`,
      ...options.headers
    }
  })

  if (response.status === 401) {
    localStorage.removeItem('token')
    window.location.href = '/login'
    return
  }

  const data = await response.json()

  if (!response.ok) {
    if (data.errors) {
      const firstError = Object.values(data.errors)[0][0]
      throw new Error(firstError)
    }

    throw new Error(data.error || data.message || 'Erro na requisição')
  }

  return data
}