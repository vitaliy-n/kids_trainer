<template>
  <div>
    <h1 class="text-h4 mb-4">
      <v-icon class="mr-2">mdi-account-child</v-icon>
      {{ $t('children.title') }}
    </h1>

    <v-row v-if="childStore.hasChildren">
      <v-col v-for="child in childStore.children" :key="child.id" cols="12" sm="6" md="4">
        <v-card :color="child.is_active ? 'primary' : undefined" :variant="child.is_active ? 'tonal' : 'outlined'">
          <v-card-item>
            <v-card-title class="d-flex align-center">
              <v-avatar size="40" class="mr-3" :color="avatarColor(child)">
                <span class="text-h6">{{ child.avatar || child.name?.[0]?.toUpperCase() || '?' }}</span>
              </v-avatar>
              {{ child.name }}
              <v-chip v-if="child.is_active" size="x-small" color="primary" class="ml-2">{{ $t('children.active') }}</v-chip>
            </v-card-title>
            <v-card-subtitle>{{ $t(`ageGroups.${child.age_group}`) }}</v-card-subtitle>
          </v-card-item>
          <v-card-text v-if="child.notes">
            <p class="text-body-2">{{ child.notes }}</p>
          </v-card-text>
          <v-card-actions>
            <v-btn v-if="!child.is_active" variant="text" color="primary" @click="activate(child.id)">
              {{ $t('children.setActive') }}
            </v-btn>
            <v-btn variant="text" prepend-icon="mdi-pencil" @click="editChild(child)">
              {{ $t('common.edit') }}
            </v-btn>
            <v-btn variant="text" color="error" prepend-icon="mdi-delete" @click="confirmDelete(child)">
              {{ $t('common.delete') }}
            </v-btn>
          </v-card-actions>
        </v-card>
      </v-col>
    </v-row>

    <v-alert v-else type="info" variant="tonal" class="mb-4">
      {{ $t('children.noChildren') }}
    </v-alert>

    <v-btn
      v-if="childStore.childrenCount < 5"
      color="primary"
      prepend-icon="mdi-plus"
      @click="showDialog = true"
      class="mt-2"
    >
      {{ $t('children.addChild') }}
    </v-btn>
    <v-alert v-else type="warning" variant="tonal" density="compact" class="mt-2">
      {{ $t('children.maxReached') }}
    </v-alert>

    <v-dialog v-model="showDialog" max-width="500">
      <v-card>
        <v-card-item>
          <v-card-title>{{ editing ? $t('children.editChild') : $t('children.addChild') }}</v-card-title>
        </v-card-item>
        <v-card-text>
          <v-form @submit.prevent="saveChild">
            <v-text-field
              v-model="form.name"
              :label="$t('child.name')"
              prepend-inner-icon="mdi-account"
              :rules="[v => !!v || 'Required']"
              required
            />
            <v-text-field
              v-model="form.birth_date"
              :label="$t('child.birthDate')"
              type="date"
              prepend-inner-icon="mdi-calendar"
              :rules="[v => !!v || 'Required']"
              required
            />
            <v-text-field
              v-model="form.avatar"
              :label="$t('children.avatarEmoji')"
              prepend-inner-icon="mdi-emoticon"
              :hint="$t('children.avatarHint')"
              persistent-hint
              maxlength="2"
            />
            <v-textarea
              v-model="form.notes"
              :label="$t('children.notes')"
              prepend-inner-icon="mdi-note-text"
              rows="2"
            />
            <v-btn type="submit" color="primary" block size="large" :loading="childStore.loading" class="mt-4">
              {{ editing ? $t('common.save') : $t('common.create') }}
            </v-btn>
          </v-form>
        </v-card-text>
      </v-card>
    </v-dialog>

    <v-dialog v-model="deleteDialog" max-width="400">
      <v-card>
        <v-card-item>
          <v-card-title>{{ $t('children.deleteConfirm') }}</v-card-title>
        </v-card-item>
        <v-card-text>{{ $t('children.deleteConfirmText', { name: deleteTarget?.name }) }}</v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn variant="text" @click="deleteDialog = false">{{ $t('common.cancel') }}</v-btn>
          <v-btn color="error" variant="flat" @click="deleteChild">{{ $t('common.delete') }}</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue'
import { useChildStore } from '@/stores/child'

const childStore = useChildStore()

const showDialog = ref(false)
const editing = ref(false)
const editingId = ref(null)
const deleteDialog = ref(false)
const deleteTarget = ref(null)

const form = reactive({
  name: '',
  birth_date: '',
  avatar: '',
  notes: ''
})

onMounted(async () => {
  await childStore.fetchChildren()
})

function editChild(child) {
  editing.value = true
  editingId.value = child.id
  form.name = child.name
  form.birth_date = child.birth_date
  form.avatar = child.avatar || ''
  form.notes = child.notes || ''
  showDialog.value = true
}

async function saveChild() {
  if (editing.value) {
    await childStore.updateChild(editingId.value, { ...form })
  } else {
    await childStore.createChild({ ...form })
  }
  resetForm()
}

function resetForm() {
  editing.value = false
  editingId.value = null
  form.name = ''
  form.birth_date = ''
  form.avatar = ''
  form.notes = ''
  showDialog.value = false
}

function confirmDelete(child) {
  deleteTarget.value = child
  deleteDialog.value = true
}

async function deleteChild() {
  await childStore.deleteChild(deleteTarget.value.id)
  deleteDialog.value = false
  deleteTarget.value = null
}

async function activate(id) {
  await childStore.activateChild(id)
}

function avatarColor(child) {
  const colors = ['primary', 'secondary', 'accent', 'success', 'warning', 'info', 'error']
  const idx = (child.id || 0) % colors.length
  return colors[idx]
}
</script>
