import { boot } from 'quasar/wrappers'
import PrimeVue from 'primevue/config'
import ConfirmationService from 'primevue/confirmationservice'
import ToastService from 'primevue/toastservice'
import Aura from '@primeuix/themes/aura'

import Badge from 'primevue/badge'
import Calendar from 'primevue/calendar'
import Column from 'primevue/column'
import ConfirmDialog from 'primevue/confirmdialog'
import DataTable from 'primevue/datatable'
import DatePicker from 'primevue/datepicker'
import Dialog from 'primevue/dialog'
import FileUpload from 'primevue/fileupload'
import MultiSelect from 'primevue/multiselect'
import Select from 'primevue/select'
import Tag from 'primevue/tag'
import TreeTable from 'primevue/treetable'

import 'primeicons/primeicons.css'
import 'primeflex/primeflex.css'

export default boot(({ app }) => {
  app.use(PrimeVue, {
    theme: {
      preset: Aura,
      options: {
        darkModeSelector: false
      }
    },
    ripple: true
  })

  app.use(ConfirmationService)
  app.use(ToastService)

  app.component('PBadge', Badge)
  app.component('PCalendar', Calendar)
  app.component('PColumn', Column)
  app.component('PConfirmDialog', ConfirmDialog)
  app.component('PDataTable', DataTable)
  app.component('PDatePicker', DatePicker)
  app.component('PDialog', Dialog)
  app.component('PFileUpload', FileUpload)
  app.component('PMultiSelect', MultiSelect)
  app.component('PSelect', Select)
  app.component('PTag', Tag)
  app.component('PTreeTable', TreeTable)
})
