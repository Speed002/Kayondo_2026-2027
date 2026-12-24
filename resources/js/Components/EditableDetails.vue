<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { PencilSquareIcon, CheckIcon, XMarkIcon } from '@heroicons/vue/24/outline'
import { ugx, date } from '@/utils/format'

/**
 * A card of labelled values where each value can be edited in place.
 * fields: [{ key, label, type: 'text'|'number'|'date'|'money', span?: 2 }]
 * updateRoute: (field) => url for PATCH
 */
const props = defineProps({
    title: String,
    icon: [Object, Function],
    record: Object,
    fields: Array,
    updateRoute: Function,
    editable: { type: Boolean, default: true },
})

const form = useForm(Object.fromEntries(props.fields.map((f) => [f.key, props.record?.[f.key] ?? ''])))
const editing = ref(null)

const start = (key) => {
    form.clearErrors()
    form[key] = props.record?.[key] ?? ''
    editing.value = key
}
const cancel = () => (editing.value = null)
const save = (key) => {
    form.patch(props.updateRoute(key), {
        preserveScroll: true,
        onSuccess: () => (editing.value = null),
    })
}

const display = (field) => {
    const v = props.record?.[field.key]
    if (v === null || v === undefined || v === '') return '—'
    if (field.type === 'money') return ugx(v)
    if (field.type === 'date') return date(v)
    return v
}
const inputType = (t) => (t === 'money' ? 'number' : t || 'text')
</script>

<template>
    <section class="card overflow-hidden">
        <div class="card-header">
            <h3 class="card-title flex items-center gap-2">
                <component :is="icon" v-if="icon" class="h-5 w-5 text-sky-400" />
                {{ title }}
            </h3>
            <slot name="actions" />
        </div>
        <dl class="grid grid-cols-1 gap-px bg-white/5 sm:grid-cols-2">
            <div
                v-for="field in fields"
                :key="field.key"
                :class="['group bg-light-blue px-5 py-3.5', field.span === 2 && 'sm:col-span-2']"
            >
                <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ field.label }}</dt>
                <dd class="mt-1">
                    <div v-if="editing !== field.key" class="flex items-start gap-2">
                        <span :class="['flex-1 break-words text-sm', field.type === 'money' ? 'font-semibold text-emerald-300' : 'text-gray-100']">
                            {{ display(field) }}
                        </span>
                        <button v-if="editable" type="button" class="edit-button rounded p-1 text-gray-500 hover:bg-white/5 hover:text-sky-300" :title="`Edit ${field.label}`" @click="start(field.key)">
                            <PencilSquareIcon class="h-4 w-4" />
                        </button>
                    </div>
                    <form v-else class="flex items-center gap-2" @submit.prevent="save(field.key)">
                        <input v-model="form[field.key]" :type="inputType(field.type)" class="field-input" autofocus />
                        <button type="submit" :disabled="form.processing" class="rounded-lg bg-emerald-600 p-1.5 text-white hover:bg-emerald-500" title="Save"><CheckIcon class="h-4 w-4" /></button>
                        <button type="button" class="rounded-lg bg-white/5 p-1.5 text-gray-300 hover:bg-white/10" title="Cancel" @click="cancel"><XMarkIcon class="h-4 w-4" /></button>
                    </form>
                    <p v-if="editing === field.key && form.errors[field.key]" class="form-error">{{ form.errors[field.key] }}</p>
                </dd>
            </div>
        </dl>
    </section>
</template>
