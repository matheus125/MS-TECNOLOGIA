<template>
  <AreaPage
    area="Área Administrativa"
    title="Configurações"
    description="Parâmetros gerais, empresa, segurança, financeiro, suporte e email."
  >
    <q-tabs v-model="tab" align="left" class="text-primary q-mb-md">
      <q-tab name="company" icon="business" label="Empresa" />
      <q-tab name="security" icon="shield" label="Segurança" />
      <q-tab name="financial" icon="payments" label="Financeiro" />
      <q-tab name="support" icon="support_agent" label="Suporte" />
      <q-tab name="email" icon="mail" label="Email" />
      <q-tab name="hr" icon="badge" label="RH e folha" />
      <q-tab name="appearance" icon="palette" label="Aparência" />
    </q-tabs>

    <q-banner v-if="error" rounded class="bg-red-1 text-red-9 q-mb-md">
      {{ error }}
    </q-banner>

    <q-banner
      v-if="tab === 'hr'"
      rounded
      class="bg-amber-1 text-amber-10 q-mb-md"
    >
      A folha permanece administrativa até que os parâmetros sejam revisados por
      RH/contabilidade. Salvar estes campos não ativa cálculo trabalhista
      oficial.
    </q-banner>

    <q-banner
      v-if="tab === 'hr'"
      rounded
      class="bg-blue-1 text-blue-10 q-mb-md"
    >
      Status da política:
      <strong>{{ form.hr_policy_status || 'pending' }}</strong>
      <span v-if="form.hr_policy_approved_at">
        · aprovada em {{ form.hr_policy_approved_at }}</span
      >
    </q-banner>

    <q-form class="settings-panel" @submit="save">
      <div class="row q-col-gutter-md">
        <div
          v-for="field in currentFields"
          :key="field.key"
          class="col-12"
          :class="field.full ? 'col-md-12' : 'col-md-6'"
        >
          <q-toggle
            v-if="field.type === 'boolean'"
            v-model="form[field.key]"
            :label="field.label"
          />
          <q-file
            v-else-if="field.type === 'file'"
            v-model="logoFile"
            outlined
            clearable
            accept=".jpg,.jpeg,.png,.webp,.svg"
            :label="field.label"
          >
            <template #prepend><q-icon name="upload" /></template>
          </q-file>
          <q-input
            v-else
            v-model="form[field.key]"
            outlined
            :type="field.type === 'secret' ? 'password' : field.input || 'text'"
            :label="field.label"
            :mask="field.mask"
            :autogrow="field.input === 'textarea'"
          />
        </div>
      </div>

      <div class="row justify-between items-center q-mt-lg">
        <q-btn
          v-if="tab === 'hr'"
          outline
          color="primary"
          icon="verified"
          label="Aprovar política"
          :loading="approvingHr"
          @click="approveHr"
        />
        <q-btn
          v-if="tab === 'email'"
          outline
          color="primary"
          icon="send"
          label="Testar email"
          :loading="testingEmail"
          @click="sendTestEmail"
        />
        <span v-else />
        <q-btn
          unelevated
          color="primary"
          icon="save"
          label="Salvar"
          type="submit"
          :loading="saving"
        />
      </div>
    </q-form>
  </AreaPage>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useQuasar } from 'quasar'
import AreaPage from '@/components/AreaPage.vue'
import {
  approveHrPolicy,
  getCompanySettings,
  listSettings,
  testEmail,
  updateCompanySettings,
  updateSettings
} from '@/services/api.js'

const $q = useQuasar()
const tab = ref('company')
const saving = ref(false)
const testingEmail = ref(false)
const approvingHr = ref(false)
const error = ref('')
const logoFile = ref(null)
const form = reactive({})

const groups = {
  company: [
    ['company_name', 'Razão social'],
    ['trade_name', 'Nome fantasia'],
    ['document', 'CNPJ'],
    ['state_registration', 'Inscrição estadual'],
    ['municipal_registration', 'Inscrição municipal'],
    ['phone', 'Telefone'],
    ['whatsapp', 'WhatsApp'],
    ['email', 'Email', 'email'],
    ['website', 'Website'],
    ['address', 'Endereço', 'text', true],
    ['city', 'Cidade'],
    ['state', 'UF'],
    ['zip_code', 'CEP'],
    ['logo', 'Logotipo', 'file']
  ],
  security: [
    ['max_login_attempts', 'Tentativas máximas', 'number'],
    ['login_block_minutes', 'Bloqueio em minutos', 'number'],
    ['session_lifetime_minutes', 'Sessão em minutos', 'number'],
    ['password_min_length', 'Tamanho mínimo da senha', 'number'],
    ['require_strong_password', 'Exigir senha forte', 'boolean'],
    ['allow_multiple_sessions', 'Permitir múltiplas sessões', 'boolean']
  ],
  financial: [
    ['default_due_days', 'Vencimento padrão em dias', 'number'],
    ['late_fee_percentage', 'Multa por atraso (%)', 'number'],
    ['monthly_interest_percentage', 'Juros mensal (%)', 'number'],
    ['currency', 'Moeda'],
    ['invoice_prefix', 'Prefixo da fatura'],
    ['next_invoice_number', 'Próximo número', 'number']
  ],
  support: [
    ['support_email', 'Email de suporte', 'email'],
    ['support_whatsapp', 'WhatsApp de suporte'],
    ['business_hours', 'Horário de atendimento'],
    ['default_ticket_priority', 'Prioridade padrão'],
    ['ticket_auto_close_days', 'Fechamento automático em dias', 'number']
  ],
  email: [
    ['mail_host', 'Host SMTP'],
    ['mail_port', 'Porta SMTP', 'number'],
    ['mail_username', 'Usuário SMTP'],
    ['mail_password', 'Senha SMTP', 'secret'],
    ['mail_encryption', 'Criptografia'],
    ['mail_from_address', 'Email remetente', 'email'],
    ['mail_from_name', 'Nome remetente']
  ],
  hr: [
    ['hr_jurisdiction', 'Jurisdição trabalhista'],
    ['hr_accounting_regime', 'Regime contábil'],
    ['hr_weekly_hours', 'Jornada semanal (horas)', 'number'],
    ['hr_vacation_accrual_days', 'Dias de férias por período', 'number'],
    ['hr_overtime_multiplier', 'Multiplicador de hora extra', 'number'],
    ['hr_social_contributions_profile', 'Perfil de encargos'],
    ['hr_official_calculation_enabled', 'Habilitar cálculo oficial', 'boolean']
  ],
  appearance: [
    ['system_name', 'Nome do sistema'],
    ['primary_color', 'Cor principal']
  ]
}

const currentFields = computed(() =>
  groups[tab.value].map(([key, label, type = 'text', full = false]) => ({
    key,
    label,
    type,
    input: ['number', 'email'].includes(type) ? type : 'text',
    full
  }))
)

onMounted(load)

async function load() {
  try {
    const [settingsResponse, companyResponse] = await Promise.all([
      listSettings(),
      getCompanySettings()
    ])

    ;(settingsResponse.data || []).forEach(setting => {
      form[setting.key] =
        setting.type === 'boolean' ? setting.value === 'true' : setting.value
    })

    Object.assign(form, companyResponse.data || {})
  } catch (err) {
    error.value = err.message || 'Não foi possível carregar configurações.'
  }
}

async function save() {
  saving.value = true
  error.value = ''

  try {
    if (tab.value === 'company') {
      const data = new FormData()
      currentFields.value.forEach(field => {
        if (field.key !== 'logo') data.append(field.key, form[field.key] || '')
      })
      if (logoFile.value) data.append('logo', logoFile.value)
      await updateCompanySettings(data)
    } else {
      const settings = currentFields.value.map(field => ({
        key: field.key,
        value: String(form[field.key] ?? ''),
        type:
          field.type === 'number'
            ? 'integer'
            : ['boolean', 'secret'].includes(field.type)
              ? field.type
              : 'string',
        group: tab.value
      }))
      await updateSettings(settings)
    }

    $q.notify({ type: 'positive', message: 'Configurações salvas.' })
    await load()
  } catch (err) {
    error.value = err.message || 'Não foi possível salvar configurações.'
  } finally {
    saving.value = false
  }
}

async function sendTestEmail() {
  testingEmail.value = true
  try {
    await testEmail({ email: form.mail_from_address || form.email })
    $q.notify({ type: 'positive', message: 'Email de teste enviado.' })
  } catch (err) {
    $q.notify({ type: 'negative', message: err.message })
  } finally {
    testingEmail.value = false
  }
}

async function approveHr() {
  approvingHr.value = true
  error.value = ''
  try {
    const notes = window.prompt('Observações da aprovação (opcional):') || ''
    const response = await approveHrPolicy(notes)
    Object.assign(form, response.data || {})
    $q.notify({ type: 'positive', message: 'Política de RH aprovada.' })
  } catch (err) {
    error.value = err.message || 'Não foi possível aprovar a política de RH.'
  } finally {
    approvingHr.value = false
  }
}
</script>
