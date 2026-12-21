import '../css/app.css'
import Alpine from 'alpinejs'

Alpine.data('siteNav', () => ({
  open: false,
  toggle() {
    this.open = !this.open
  },
  close() {
    this.open = false
  },
  escape() {
    if (!this.open) return
    this.close()
    this.$refs.toggle.focus()
  },
}))

window.Alpine = Alpine
Alpine.start()
