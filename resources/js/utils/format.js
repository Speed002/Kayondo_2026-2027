// Shared number/date formatting for the UI

export const ugx = (value) => 'UGX ' + Math.round(Number(value ?? 0)).toLocaleString('en-US')

export const number = (value) => Number(value ?? 0).toLocaleString('en-US')

export const date = (value) => {
    if (!value) return '-'
    const d = new Date(value)
    if (Number.isNaN(d.getTime())) return value
    return d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' })
}
